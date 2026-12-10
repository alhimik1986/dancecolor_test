<?php

declare(strict_types=1);

namespace app\Services\Cart;

use app\Services\Cart\Dto\CartDto;
use app\Services\Cart\Entity\CartResult;
use app\Services\Cart\Payment\CartPaymentCalculator;
use app\Services\Cart\Promo\PromoApplier;

readonly class CartCalculator
{
    public function __construct(
        private PromoApplier $promoApplier,
        private CartPaymentCalculator $cartPaymentCalculator,
    ) {
    }

    public function calculate(?array $data, bool $isUserRegistered): CartResult
    {
        $cartDto = new CartDto($data);
        $cart = $cartDto->convert($data);

        $payments = [];
        $gifts = [];
        if (!$cartDto->hasErrors()) {
            $gifts = $this->promoApplier->apply($cart, $isUserRegistered);
            $payments = $this->cartPaymentCalculator->calculate($cart->products);
        }

        return new CartResult(cart: $cart, payments: $payments, gifts: $gifts, errors: $cartDto->hasErrors() ? $cartDto->errors : null);
    }
}
