<?php

declare(strict_types=1);

namespace app\tests\Unit\Cart\Promo\Code;

use app\Services\Cart\Entity\Product;
use app\Services\Cart\Promo\Code\Entity\PromoCode;
use app\Services\Cart\Promo\Code\PromoCodeApplier;
use Codeception\Test\Unit;
use DateTime;

final class PromoCodeApplierTest extends Unit
{
    private PromoCodeApplier $applier;

    protected function setUp(): void
    {
        parent::setUp();
        $this->applier = new PromoCodeApplier();
    }

    public function testNullPromoDoesNothing(): void
    {
        $product = $this->makeProduct(1000);

        $this->applier->apply([$product], null, 'SALE', 1000);

        self::assertSame(1000, $product->discount_price);
    }

    public function testPromoIsNotAppliedWhenCodesDiffer(): void
    {
        $product = $this->makeProduct(1000);
        $promo = $this->makePromo(code: 'OTHER', discount: 0.5, minOrderValue: 100);

        $this->applier->apply([$product], $promo, 'SALE', 1000);

        self::assertSame(1000, $product->discount_price);
    }

    public function testPromoIsNotAppliedWhenCartHasNoCode(): void
    {
        $product = $this->makeProduct(1000);
        $promo = $this->makePromo(code: 'SALE', discount: 0.5, minOrderValue: 100);

        $this->applier->apply([$product], $promo, null, 1000);

        self::assertSame(1000, $product->discount_price);
    }

    public function testPromoIsNotAppliedWhenOrderSumBelowMinimum(): void
    {
        $product = $this->makeProduct(999);
        $promo = $this->makePromo(code: 'SALE', discount: 0.5, minOrderValue: 1000);

        $this->applier->apply([$product], $promo, 'SALE', 999);

        self::assertSame(999, $product->discount_price);
    }

    public function testPromoIsAppliedWhenOrderSumEqualsMinimum(): void
    {
        $product = $this->makeProduct(1000);
        $promo = $this->makePromo(code: 'SALE', discount: 0.5, minOrderValue: 1000);

        $this->applier->apply([$product], $promo, 'SALE', 1000);

        self::assertSame(500, $product->discount_price);
    }

    public function testPromoIsAppliedToAllProducts(): void
    {
        $first = $this->makeProduct(1000);
        $second = $this->makeProduct(200);
        $promo = $this->makePromo(code: 'SALE', discount: 0.5, minOrderValue: 100);

        $this->applier->apply([$first, $second], $promo, 'SALE', 1200);

        self::assertSame(500, $first->discount_price);
        self::assertSame(100, $second->discount_price);
    }

    public function testExpiredPromoStillAppliesWhenPassedDirectlyToApplier(): void
    {
        $product = $this->makeProduct(1000);
        $promo = new PromoCode(
            id: 1,
            discount: 0.5,
            validFrom: new DateTime('now - 2 days'),
            validUntil: new DateTime('now - 1 day'),
            minOrderValue: 100,
            code: 'SALE',
        );

        $this->applier->apply([$product], $promo, 'SALE', 1000);

        self::assertSame(500, $product->discount_price);
    }

    public function testDiscountGreaterThanOneProducesNegativePrice(): void
    {
        $product = $this->makeProduct(1000);
        $promo = $this->makePromo(code: 'SALE', discount: 1.5, minOrderValue: 100);

        $this->applier->apply([$product], $promo, 'SALE', 1000);

        self::assertSame(-500, $product->discount_price);
    }

    private function makeProduct(int $totalPrice): Product
    {
        return new Product(total_price: $totalPrice, name: 'Товар', category_id: 1, id: 1, seller_id: 1);
    }

    private function makePromo(string $code, float $discount, int $minOrderValue): PromoCode
    {
        return new PromoCode(
            id: 1,
            discount: $discount,
            validFrom: new DateTime('now - 1 day'),
            validUntil: new DateTime('now + 1 day'),
            minOrderValue: $minOrderValue,
            code: $code,
        );
    }
}
