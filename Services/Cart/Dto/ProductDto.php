<?php

declare(strict_types=1);

namespace app\Services\Cart\Dto;

use app\Services\Cart\Entity\Product;
use yii\base\Model;

class ProductDto extends Model
{
    public int $total_price;
    public string $name;
    public int $category_id;
    public int $id;
    public int $seller_id;

    public function rules(): array
    {
        return [
            ['total_price', 'required'],
            ['total_price', 'integer'],

            ['name', 'required'],
            ['name', 'string'],

            ['category_id', 'required'],
            ['category_id', 'integer'],

            ['id', 'required'],
            ['id', 'integer'],

            ['seller_id', 'required'],
            ['seller_id', 'integer'],
        ];
    }

    public function convert(array $data): ?Product
    {
        $this->setAttributes($data);
        if (! $this->validate()) {
            return null;
        }

        return new Product(
            totalPrice: $this->total_price,
            name: $this->name,
            categoryId: $this->category_id,
            id: $this->id,
            sellerId: $this->seller_id,
        );
    }
}
