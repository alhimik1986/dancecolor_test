<?php

declare(strict_types=1);

namespace app\Services\Cart\Dto;

use app\Services\Cart\Entity\Delivery;
use yii\base\Model;

class DeliveryDto extends Model
{
    public ?string $price = null;
    public ?string $is_express_delivery = null;

    public function rules(): array
    {
        return [
            ['price', 'required'],
            ['price', 'integer'],

            ['is_express_delivery', 'boolean'],
        ];
    }

    public function convert(?array $data): Delivery
    {
        $this->setAttributes($data);
        $this->validate();

        // Защищаю поле от несрабатывания, если его неправильно назовут или переименуют
        if (!array_key_exists('is_express_delivery', $data ?? [])) {
            $this->addError('is_express_delivery', 'Не указано поле is_express_delivery');
        }

        return new Delivery(
            price: (int)$this->price,
            is_express_delivery: (bool)$this->is_express_delivery,
        );
    }
}
