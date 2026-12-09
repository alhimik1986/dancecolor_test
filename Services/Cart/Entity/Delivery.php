<?php

declare(strict_types=1);

namespace app\Services\Cart\Entity;

class Delivery
{
    public int $discount_price;

    public function __construct(
        public int $price,
        public bool $is_express_delivery,
    ) {
        $this->discount_price = $this->price;
    }
}
