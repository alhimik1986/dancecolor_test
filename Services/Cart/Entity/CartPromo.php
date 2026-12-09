<?php

namespace app\Services\Cart\Entity;

use app\Services\Cart\Promo\Category\Entity\PromoCategory;
use app\Services\Cart\Promo\Code\Entity\PromoCode;
use app\Services\Cart\Promo\Delivery\Entity\PromoDelivery;
use app\Services\Cart\Promo\RegisteredCustomer\Entity\PromoRegisteredCustomer;

class CartPromo
{
    public function __construct(
        /** @var PromoCategory[] */
        public array $promo_categories,
        public ?PromoCode $promo_code,
        public ?PromoDelivery $promo_delivery,
        public ?PromoRegisteredCustomer $promo_registered_customer,
    ) {
    }
}
