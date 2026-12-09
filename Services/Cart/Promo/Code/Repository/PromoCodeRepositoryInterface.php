<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\Code\Repository;

use app\Services\Cart\Promo\Code\Entity\PromoCode;

interface PromoCodeRepositoryInterface
{
    public function get(?string $code): ?PromoCode;
}
