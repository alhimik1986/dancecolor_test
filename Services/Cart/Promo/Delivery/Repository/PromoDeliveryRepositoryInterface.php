<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\Delivery\Repository;

use app\Services\Cart\Promo\Delivery\Entity\PromoDelivery;

interface PromoDeliveryRepositoryInterface
{
    public function get(): ?PromoDelivery;
}
