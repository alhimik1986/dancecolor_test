<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\Code\Repository;

use app\Services\Cart\Promo\Code\Entity\PromoCode;
use DateTime;

class PromoCodeRepository implements PromoCodeRepositoryInterface
{
    // todo: заглушка, получать промоакцию нужно из базы данных, отфильтровав их по сроку действия и по кодовому слову
    // todo: здесь пока заглушка

    public function get(?string $code): ?PromoCode
    {
        return new PromoCode(
            id: 1,
            discount: 0.1,
            validFrom: new DateTime('now - 1 day'),
            validUntil: new DateTime('now + 1 day'),
            minOrderValue: 100,
            code: 'TEST',
        );
    }
}
