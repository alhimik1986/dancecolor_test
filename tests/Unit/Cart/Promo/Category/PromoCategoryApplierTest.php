<?php

declare(strict_types=1);

namespace app\tests\Unit\Cart\Promo\Category;

use app\Services\Cart\Entity\Product;
use app\Services\Cart\Promo\Category\Entity\PromoCategory;
use app\Services\Cart\Promo\Category\PromoCategoryApplier;
use Codeception\Test\Unit;
use DateTime;

final class PromoCategoryApplierTest extends Unit
{
    private PromoCategoryApplier $applier;

    protected function setUp(): void
    {
        parent::setUp();
        $this->applier = new PromoCategoryApplier();
    }

    public function testNoPromosLeavesPricesUntouched(): void
    {
        $product = $this->makeProduct(totalPrice: 1000, categoryId: 1);

        $this->applier->apply([$product], []);

        self::assertSame(1000, $product->discount_price);
    }

    public function testHiddenPromoIsIgnored(): void
    {
        $product = $this->makeProduct(totalPrice: 1000, categoryId: 1);

        $this->applier->apply([$product], [
            $this->makePromo(discount: 0.5, categoryIds: [1], isHidden: true),
        ]);

        self::assertSame(1000, $product->discount_price);
    }

    public function testPromoForOtherCategoryDoesNotApply(): void
    {
        $product = $this->makeProduct(totalPrice: 1000, categoryId: 1);

        $this->applier->apply([$product], [
            $this->makePromo(discount: 0.5, categoryIds: [2, 3]),
        ]);

        self::assertSame(1000, $product->discount_price);
    }

    public function testMatchingPromoDiscountsProduct(): void
    {
        $product = $this->makeProduct(totalPrice: 1000, categoryId: 2);

        $this->applier->apply([$product], [
            $this->makePromo(discount: 0.1, categoryIds: [1, 2]),
        ]);

        self::assertSame(900, $product->discount_price);
    }

    public function testOnlyMatchingProductsAreDiscounted(): void
    {
        $matching = $this->makeProduct(totalPrice: 1000, categoryId: 1);
        $other = $this->makeProduct(totalPrice: 500, categoryId: 99);

        $this->applier->apply([$matching, $other], [
            $this->makePromo(discount: 0.1, categoryIds: [1]),
        ]);

        self::assertSame(900, $matching->discount_price);
        self::assertSame(500, $other->discount_price);
    }

    public function testMaxDiscountWinsWhenSeveralPromosMatch(): void
    {
        $product = $this->makeProduct(totalPrice: 100, categoryId: 1);

        $this->applier->apply([$product], [
            $this->makePromo(discount: 0.2, categoryIds: [1]),
            $this->makePromo(discount: 0.3, categoryIds: [1]),
            $this->makePromo(discount: 0.1, categoryIds: [1]),
        ]);

        self::assertSame(70, $product->discount_price);
    }

    public function testFullDiscountReducesPriceToZero(): void
    {
        $product = $this->makeProduct(totalPrice: 1000, categoryId: 1);

        $this->applier->apply([$product], [
            $this->makePromo(discount: 1.0, categoryIds: [1]),
        ]);

        self::assertSame(0, $product->discount_price);
    }

    public function testDiscountGreaterThanOneProducesNegativePrice(): void
    {
        $product = $this->makeProduct(totalPrice: 1000, categoryId: 1);

        $this->applier->apply([$product], [
            $this->makePromo(discount: 1.5, categoryIds: [1]),
        ]);

        self::assertSame(-500, $product->discount_price);
    }

    public function testNegativeDiscountIncreasesPrice(): void
    {
        $product = $this->makeProduct(totalPrice: 1000, categoryId: 1);

        $this->applier->apply([$product], [
            $this->makePromo(discount: -0.5, categoryIds: [1]),
        ]);

        self::assertSame(1500, $product->discount_price);
    }

    public function testStringCategoryIdMatchesLooselyAgainstIntProductCategory(): void
    {
        $product = $this->makeProduct(totalPrice: 1000, categoryId: 3);

        $this->applier->apply([$product], [
            $this->makePromo(discount: 0.5, categoryIds: ['3']),
        ]);

        self::assertSame(500, $product->discount_price);
    }

    public function testApplyingSamePromoTwiceCompoundsDiscounts(): void
    {
        $product = $this->makeProduct(totalPrice: 1000, categoryId: 1);
        $promo = $this->makePromo(discount: 0.1, categoryIds: [1]);

        $this->applier->apply([$product], [$promo]);
        $this->applier->apply([$product], [$promo]);

        self::assertSame(810, $product->discount_price);
    }

    private function makeProduct(int $totalPrice, int $categoryId): Product
    {
        return new Product(total_price: $totalPrice, name: 'Товар', category_id: $categoryId, id: 1, seller_id: 1);
    }

    private function makePromo(float $discount, array $categoryIds, bool $isHidden = false): PromoCategory
    {
        return new PromoCategory(
            id: 1,
            discount: $discount,
            validFrom: new DateTime('now - 1 day'),
            validUntil: new DateTime('now + 1 day'),
            categoryIds: $categoryIds,
            isHidden: $isHidden,
        );
    }
}
