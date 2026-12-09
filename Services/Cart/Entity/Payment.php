<?php

declare(strict_types=1);

namespace app\Services\Cart\Entity;

class Payment
{
    public function __construct(
        /** @var Product[] */
        public array $products,
        public int $seller_id,
        public int $sum,
    ) {
    }
}
