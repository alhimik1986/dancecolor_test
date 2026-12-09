<?php

declare(strict_types=1);

namespace app\Services\Cart\Entity;

/**
 * todo: уточнить, есть ли у товара количество; целое оно или дробное; через него считать totalPrice.
 * todo: уточнить, как делить платёж между разными юр. лицами; могут ли они продавать один и тот же товар и как между ними делить платёж в это случае.
 */
class Product
{
    public int $discountPrice;

    public function __construct(
        public int $totalPrice,
        public string $name,
        public int $categoryId,
        public int $id,
        public int $seller_id,
    ) {
        $this->discountPrice = $totalPrice;
    }
}
