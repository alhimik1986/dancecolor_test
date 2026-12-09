<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\RegisteredCustomer;

use app\Services\Cart\Entity\Product;
use app\Services\Cart\Promo\RegisteredCustomer\Entity\PromoRegisteredCustomer;

readonly class PromoRegisteredCustomerApplier
{
    /**  @param Product[] $products */
    public function apply(array $products, ?PromoRegisteredCustomer $promo, bool $isUserRegistered): void
    {
        foreach ($products as $product) {
            if ($promo !== null && $isUserRegistered) {
                $product->discount_price = (int) ($product->discount_price * (1 - $promo->discount));
            }
        }
    }
}
