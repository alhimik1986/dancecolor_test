<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\Delivery\Repository;

use app\Services\Cart\Entity\Gift;

interface GiftRepositoryInterface
{
    /** @return Gift[] */
    public function get(): array;
}
