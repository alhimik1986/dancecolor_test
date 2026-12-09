<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\Category\Entity;

use DateTime;

/**
 * todo: Уточнить, откуда брать дерево категорий для получения списка категорий, к которым будет применяться акция
 * todo: Уточнить, в каком виде хранится скидка: в процентах или в абсолютных значениях
 */
class PromoCategory
{
    public function __construct(
        public int $id,
        public float $discount,
        public DateTime $validFrom,
        public DateTime $validUntil,
        /** @var int[] */
        public array $categoryIds,
        public bool $isHidden,
    ) {
    }
}
