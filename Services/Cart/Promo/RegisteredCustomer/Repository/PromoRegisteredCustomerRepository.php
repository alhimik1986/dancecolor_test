<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\RegisteredCustomer\Repository;

use app\Services\Cart\Promo\RegisteredCustomer\Entity\PromoRegisteredCustomer;

class PromoRegisteredCustomerRepository implements PromoRegisteredCustomerRepositoryInterface
{
    // todo: заглушка, получать промоакцию нужно из базы данных
    // todo: здесь пока заглушка
    public function get(): ?PromoRegisteredCustomer
    {
        return new PromoRegisteredCustomer(
            id: 1,
            discount: 0.1,
        );
    }
}
