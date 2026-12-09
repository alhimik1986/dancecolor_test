<?php

declare(strict_types=1);

namespace app\Services\Cart\Dto;

use app\Services\Cart\Entity\Cart;
use app\Services\Cart\Entity\Delivery;
use app\Services\Cart\Entity\Product;
use yii\base\Model;

class CartDto extends Model
{
    public array $products;
    public array $delivery;
    public string $promo_code;

    public function rules(): array
    {
        return [
            ['products', 'safe'],
            ['products', 'required'],

            ['delivery', 'safe'],
            ['delivery', 'required'],

            ['promo_code', 'string'],
        ];
    }

    public function convert(?array $data): ?Cart
    {
        $this->setAttributes($data);
        $this->validate();

        // Защищаю промокод от несрабатывания, если его неправильно назовут или переименуют
        if (!array_key_exists('promo_code', $data)) {
            $this->addError('promo_code', 'Не указано поле promo_code');
        }

        return new Cart(
            products: $this->getProducts($this->products ?? []),
            delivery: $this->getDelivery($this->delivery),
            promoCode: $this->promo_code,
        );
    }

    /** @return Product[] */
    private function getProducts(array $productsData): array
    {
        $result = [];
        foreach($productsData as $productData) {
            $productDto = new ProductDto();
            $productEntity = $productDto->convert($productData);
            if (!$productDto->hasErrors()) {
                foreach($productDto->errors as $errors) {
                    foreach($errors as $property => $error) {
                        $this->addError('products', $error);
                    }
                }
            }
            $result[] = $productEntity;
        }
        return $result;
    }

    private function getDelivery(?array $deliveryData): ?Delivery
    {
        $deliveryDto = new DeliveryDto();
        $result = $deliveryDto->convert($deliveryData);
        if (!$deliveryDto->hasErrors()) {
            foreach($deliveryDto->errors as $errors) {
                foreach($errors as $property => $error) {
                    $this->addError('delivery', $error);
                }
            }
        }
        return $result;
    }
}
