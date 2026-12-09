<?php

declare(strict_types=1);

namespace app\Services\Cart\Entity;

class Delivery
{
    public int $discountPrice;

    public function __construct(
        public int $price,
        public bool $isExpressDelivery,
    ) {
        $this->discountPrice = $this->price;
    }
}
