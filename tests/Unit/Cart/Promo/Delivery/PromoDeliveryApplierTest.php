<?php

declare(strict_types=1);

namespace app\tests\Unit\Cart\Promo\Delivery;

use app\Services\Cart\Entity\Delivery;
use app\Services\Cart\Entity\Gift;
use app\Services\Cart\Promo\Delivery\Entity\PromoDelivery;
use app\Services\Cart\Promo\Delivery\PromoDeliveryApplier;
use app\Services\Cart\Promo\Delivery\Repository\GiftRepositoryInterface;
use Codeception\Test\Unit;

final class PromoDeliveryApplierTest extends Unit
{
    private PromoDeliveryApplier $applier;

    protected function setUp(): void
    {
        parent::setUp();
        $this->applier = new PromoDeliveryApplier($this->makeGiftRepository());
    }

    public function testNullPromoLeavesDeliveryUntouchedAndReturnsNoGifts(): void
    {
        $delivery = new Delivery(price: 300, is_express_delivery: true);

        $gifts = $this->applier->apply($delivery, null, 10000);

        self::assertSame(300, $delivery->discount_price);
        self::assertSame([], $gifts);
    }

    public function testDeliveryIsNotFreeWhenOrderSumBelowMinimum(): void
    {
        $delivery = new Delivery(price: 300, is_express_delivery: false);
        $promo = new PromoDelivery(id: 1, minOrderValue: 1000);

        $gifts = $this->applier->apply($delivery, $promo, 999);

        self::assertSame(300, $delivery->discount_price);
        self::assertSame([], $gifts);
    }

    public function testDeliveryIsFreeWhenOrderSumEqualsMinimum(): void
    {
        $delivery = new Delivery(price: 300, is_express_delivery: false);
        $promo = new PromoDelivery(id: 1, minOrderValue: 1000);

        $gifts = $this->applier->apply($delivery, $promo, 1000);

        self::assertSame(0, $delivery->discount_price);
        self::assertNotSame([], $gifts);
    }

    public function testDeliveryIsFreeAndGiftsReturnedWhenOrderSumAboveMinimum(): void
    {
        $delivery = new Delivery(price: 300, is_express_delivery: true);
        $promo = new PromoDelivery(id: 1, minOrderValue: 100);

        $gifts = $this->applier->apply($delivery, $promo, 5000);

        self::assertSame(0, $delivery->discount_price);
        self::assertCount(1, $gifts);
        self::assertInstanceOf(Gift::class, $gifts[0]);
        self::assertSame(10, $gifts[0]->id);
        self::assertSame('Подарок', $gifts[0]->title);
    }

    private function makeGiftRepository(): GiftRepositoryInterface
    {
        return new class implements GiftRepositoryInterface {
            public function get(): array
            {
                return [new Gift(id: 10, title: 'Подарок')];
            }
        };
    }
}
