<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\Delivery\Entity;

class PromoDelivery
{
    public function __construct(
        public int $id,
        public int $minOrderValue,
    ) {
    }
}
