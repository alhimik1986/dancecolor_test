<?php

declare(strict_types=1);

namespace app\Services\Cart\Dto;

use app\Services\Cart\Entity\Delivery;
use yii\base\Model;

class DeliveryDto extends Model
{
    public int $price;
    public bool $is_express_delivery;

    public function rules(): array
    {
        return [
            ['discount_price', 'required'],
            ['discount_price', 'integer'],

            ['is_express_delivery', 'required'],
            ['is_express_delivery', 'integer'],
        ];
    }

    public function convert(array $data): ?Delivery
    {
        $this->setAttributes($data);
        $this->validate();

        return new Delivery(
            price: $this->price,
            isExpressDelivery: $this->is_express_delivery,
        );
    }
}
