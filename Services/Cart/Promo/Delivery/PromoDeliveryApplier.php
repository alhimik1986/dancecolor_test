<?php

namespace app\Services\Cart\Promo\Delivery;

use app\Services\Cart\Entity\Delivery;
use app\Services\Cart\Entity\Gift;
use app\Services\Cart\Promo\Delivery\Entity\PromoDelivery;
use app\Services\Cart\Promo\Delivery\Repository\GiftRepositoryInterface;

// todo: уточнить, как будет называться эта акция: это акция доставки или акция подарка
readonly class PromoDeliveryApplier
{
    public function __construct(private GiftRepositoryInterface $gift)
    {
    }

    /** @return Gift[] */
    public function apply(Delivery $delivery, ?PromoDelivery $promo, int $orderSum): array
    {
        if ($promo && $orderSum >= $promo->minOrderValue) {
            $delivery->discount_price = 0;
            return $this->gift->get();
        }
        return [];
    }
}
