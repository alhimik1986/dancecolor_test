<?php

declare(strict_types=1);

namespace app\Services\Cart\Entity;

/**
 * todo: уточнить, есть ли у товара количество; целое оно или дробное; через него считать totalPrice.
 * todo: уточнить, как делить платёж между разными юр. лицами; могут ли они продавать один и тот же товар и как между ними делить платёж в это случае.
 */
class Product
{
    public int $discount_price;

    public function __construct(
        public int $total_price,
        public string $name,
        public int $category_id,
        public int $id,
        public int $seller_id,
    ) {
        $this->discount_price = $total_price;
    }
}
