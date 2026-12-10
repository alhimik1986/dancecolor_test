<?php

declare(strict_types=1);

namespace app\Services\Cart\Entity;

class CartResult
{
    public function __construct(
        public Cart $cart,
        /** @var Payment[] */
        public array $payments,
        /** @var Gift[] */
        public array $gifts,
        /** @var string[][] | null */
        public ?array $errors,
    ) {
    }
}
