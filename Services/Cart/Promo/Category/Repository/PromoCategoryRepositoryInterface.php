<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\Category\Repository;

use app\Services\Cart\Promo\Category\Entity\PromoCategory;

interface PromoCategoryRepositoryInterface
{
    /**
     * @return PromoCategory[]
     */
    public function get(): array;
}
