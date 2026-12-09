<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\Category\Repository;

use app\Services\Cart\Promo\Category\Entity\PromoCategory;
use DateTime;

class PromoCategoryRepository implements PromoCategoryRepositoryInterface
{
    // todo: заглушка, получать промоакции нужно из базы данных, отфильтровав их по сроку действия
    // todo: список категорий, включающих в себя id категорий и подкатегорий, сделать одним одномерным
    // todo: здесь пока заглушка

    public function get(): array
    {
        return [
            new PromoCategory(
                id: 1,
                discount: 0.1,
                validFrom: new DateTime('now - 1 day'),
                validUntil: new DateTime('now + 1 day'),
                categoryIds: [1, 2, 3],
                isHidden: false,
            ),
        ];
    }
}
