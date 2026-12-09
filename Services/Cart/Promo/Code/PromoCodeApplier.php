<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\Code;

use app\Services\Cart\Entity\Product;
use app\Services\Cart\Promo\Code\Entity\PromoCode;

readonly class PromoCodeApplier
{
    /** @param Product[]   $products */
    public function apply(array $products, ?PromoCode $promo, ?string $promoCode, int $orderSum): void
    {
        foreach ($products as $product) {
            if ($promo !== null && $promo->code === $promoCode && $orderSum >= $promo->minOrderValue) {
                $product->discount_price = (int) ($product->discount_price * (1 - $promo->discount));
            }
        }
    }
}
