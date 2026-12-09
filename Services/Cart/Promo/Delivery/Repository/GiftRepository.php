<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\Delivery\Repository;

use app\Services\Cart\Entity\Gift;

class GiftRepository implements GiftRepositoryInterface
{
    // todo: заглушка, получать подарок нужно из базы данных
    // todo: здесь пока заглушка
    public function get(): array
    {
        return [
            new Gift(
                id: 1,
                title: 'Подарок №1',
            )
        ];
    }
}
