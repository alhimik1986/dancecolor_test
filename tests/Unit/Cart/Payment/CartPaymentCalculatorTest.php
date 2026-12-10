<?php

declare(strict_types=1);

namespace app\tests\Unit\Cart\Payment;

use app\Services\Cart\Entity\Product;
use app\Services\Cart\Payment\CartPaymentCalculator;
use Codeception\Test\Unit;

final class CartPaymentCalculatorTest extends Unit
{
    private CartPaymentCalculator $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new CartPaymentCalculator();
    }

    public function testEmptyCartProducesNoPayments(): void
    {
        self::assertSame([], $this->calculator->calculate([]));
    }

    public function testSingleProductCreatesOnePaymentForItsSeller(): void
    {
        $product                 = $this->makeProduct(totalPrice: 1000, sellerId: 7);
        $product->discount_price = 900;

        $payments = $this->calculator->calculate([$product]);

        self::assertCount(1, $payments);
        self::assertSame(7, $payments[0]->seller_id);
        self::assertSame(900, $payments[0]->sum);
        self::assertSame([$product], $payments[0]->products);
    }

    public function testProductsOfOneSellerAreGroupedIntoSinglePayment(): void
    {
        $first                  = $this->makeProduct(totalPrice: 1000, sellerId: 7);
        $first->discount_price  = 900;
        $second                 = $this->makeProduct(totalPrice: 500, sellerId: 7);
        $second->discount_price = 450;

        $payments = $this->calculator->calculate([$first, $second]);

        self::assertCount(1, $payments);
        self::assertSame(7, $payments[0]->seller_id);
        self::assertSame(1350, $payments[0]->sum);
        self::assertSame([$first, $second], $payments[0]->products);
    }

    public function testProductsOfDifferentSellersCreateSeparatePayments(): void
    {
        $first                  = $this->makeProduct(totalPrice: 1000, sellerId: 7);
        $first->discount_price  = 900;
        $second                 = $this->makeProduct(totalPrice: 500, sellerId: 8);
        $second->discount_price = 450;

        $payments = $this->calculator->calculate([$first, $second]);

        self::assertCount(2, $payments);

        $bySeller = [];
        foreach ($payments as $payment) {
            $bySeller[$payment->seller_id] = $payment;
        }

        self::assertSame(900, $bySeller[7]->sum);
        self::assertSame([$first], $bySeller[7]->products);
        self::assertSame(450, $bySeller[8]->sum);
        self::assertSame([$second], $bySeller[8]->products);
    }

    public function testNegativeDiscountPriceFlowsIntoPaymentSum(): void
    {
        $product                 = $this->makeProduct(totalPrice: 1000, sellerId: 7);
        $product->discount_price = -500;

        $payments = $this->calculator->calculate([$product]);

        self::assertCount(1, $payments);
        self::assertSame(-500, $payments[0]->sum);
    }

    private function makeProduct(int $totalPrice, int $sellerId): Product
    {
        return new Product(total_price: $totalPrice, name: 'Товар', category_id: 1, id: 1, seller_id: $sellerId);
    }
}
