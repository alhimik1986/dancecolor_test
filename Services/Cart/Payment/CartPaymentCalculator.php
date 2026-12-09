<?php

declare(strict_types=1);

namespace app\Services\Cart\Payment;

use app\Services\Cart\Entity\Payment;
use app\Services\Cart\Entity\Product;

class CartPaymentCalculator
{
    /**
     * @param Product[] $cartProducts
     * @return Payment[]
     */
    public function calculate(array $cartProducts): array
    {
        /** @var Product[][] $groupedProducts */
        $groupedProducts = [];
        foreach ($cartProducts as $product) {
            $groupedProducts[$product->seller_id][] = $product;
        }

        $payments = [];
        foreach ($groupedProducts as $sellerId => $products) {
            $sum = 0;
            foreach ($products as $product) {
                $sum += $product->discount_price;
            }
            $payments[] = new Payment(products: $products, seller_id: $sellerId, sum: $sum);
        }
        return $payments;
    }
}
