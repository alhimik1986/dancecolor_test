<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\RegisteredCustomer\Repository;

use app\Services\Cart\Promo\RegisteredCustomer\Entity\PromoRegisteredCustomer;

interface PromoRegisteredCustomerRepositoryInterface
{
    public function get(): ?PromoRegisteredCustomer;
}
