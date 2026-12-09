<?php

declare(strict_types=1);

namespace app\Services\Cart\Entity;

class CartResult
{
    public function __construct(
        public Cart $cart,
        /** @var Payment[] */
        public array $payment,
        /** @var string[][] | null */
        public ?array $errors,
    ) {
    }
}
