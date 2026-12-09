<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\Delivery\Repository;

use app\Services\Cart\Promo\Delivery\Entity\PromoDelivery;

class PromoDeliveryRepository implements PromoDeliveryRepositoryInterface
{
    // todo: заглушка, получать промоакцию нужно из базы данных
    // todo: здесь пока заглушка

    public function get(): ?PromoDelivery
    {
        return new PromoDelivery(
            id: 1,
            minOrderValue: 100,
        );
    }
}
