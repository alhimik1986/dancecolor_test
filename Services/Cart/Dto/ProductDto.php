<?php

declare(strict_types=1);

namespace app\Services\Cart\Dto;

use app\Services\Cart\Entity\Product;
use yii\base\Model;

class ProductDto extends Model
{
    public ?string $total_price = null;
    public ?string $name = null;
    public ?string $category_id = null;
    public ?string $id = null;
    public ?string $seller_id = null;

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

    public function convert(array $data): Product
    {
        $this->setAttributes($data);
        $this->validate();

        return new Product(
            total_price: (int)$this->total_price,
            name: (string)$this->name,
            category_id: (int)$this->category_id,
            id: (int)$this->id,
            seller_id: (int)$this->seller_id,
        );
    }
}
