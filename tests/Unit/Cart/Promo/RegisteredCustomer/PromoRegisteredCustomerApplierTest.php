<?php

declare(strict_types=1);

namespace app\tests\Unit\Cart\Promo\RegisteredCustomer;

use app\Services\Cart\Entity\Product;
use app\Services\Cart\Promo\RegisteredCustomer\Entity\PromoRegisteredCustomer;
use app\Services\Cart\Promo\RegisteredCustomer\PromoRegisteredCustomerApplier;
use Codeception\Test\Unit;

final class PromoRegisteredCustomerApplierTest extends Unit
{
    private PromoRegisteredCustomerApplier $applier;

    protected function setUp(): void
    {
        parent::setUp();
        $this->applier = new PromoRegisteredCustomerApplier();
    }

    public function testNullPromoDoesNothingForRegisteredUser(): void
    {
        $product = $this->makeProduct(1000);

        $this->applier->apply([$product], null, true);

        self::assertSame(1000, $product->discount_price);
    }

    public function testPromoIsNotAppliedForGuests(): void
    {
        $product = $this->makeProduct(1000);
        $promo = new PromoRegisteredCustomer(id: 1, discount: 0.5);

        $this->applier->apply([$product], $promo, false);

        self::assertSame(1000, $product->discount_price);
    }

    public function testPromoIsAppliedToAllProductsForRegisteredUser(): void
    {
        $first = $this->makeProduct(1000);
        $second = $this->makeProduct(200);
        $promo = new PromoRegisteredCustomer(id: 1, discount: 0.5);

        $this->applier->apply([$first, $second], $promo, true);

        self::assertSame(500, $first->discount_price);
        self::assertSame(100, $second->discount_price);
    }

    private function makeProduct(int $totalPrice): Product
    {
        return new Product(total_price: $totalPrice, name: 'Товар', category_id: 1, id: 1, seller_id: 1);
    }
}
