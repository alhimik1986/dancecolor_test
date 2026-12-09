<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\RegisteredCustomer\Entity;

class PromoRegisteredCustomer
{
    public function __construct(
        public int $id,
        public float $discount,
    ) {
    }
}
