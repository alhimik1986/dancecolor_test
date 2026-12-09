<?php

declare(strict_types=1);

namespace app\Services\Cart\Entity;

class Cart
{
    public function __construct(
        /** @var Product[] */
        public array $products,
        public Delivery $delivery,
        public ?string $promoCode,
    ) {
    }
}
