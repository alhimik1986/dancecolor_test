<?php

declare(strict_types=1);

namespace app\tests\Unit\Cart\Dto;

use app\Services\Cart\Dto\CartDto;
use Codeception\Test\Unit;

final class CartDtoTest extends Unit
{
    public function testValidPayloadIsConvertedToCartWithoutErrors(): void
    {
        $dto = new CartDto();

        $cart = $dto->convert($this->validPayload());

        self::assertNotNull($cart);
        self::assertFalse($dto->hasErrors());
        self::assertCount(1, $cart->products);
        self::assertSame('Товар', $cart->products[0]->name);
        self::assertSame(300, $cart->delivery->price);
        self::assertTrue($cart->delivery->is_express_delivery);
        self::assertSame('', $cart->promoCode);
    }

    public function testMissingProductsProduceErrorAndEmptyCart(): void
    {
        $dto = new CartDto();

        $payload = $this->validPayload();
        unset($payload['products']);
        $cart = $dto->convert($payload);

        self::assertNotNull($cart);
        self::assertTrue($dto->hasErrors());
        self::assertArrayHasKey('products', $dto->errors);
        self::assertSame([], $cart->products);
    }

    public function testInvalidProductIsSkippedAndItsErrorsArePropagated(): void
    {
        $dto = new CartDto();

        $payload = $this->validPayload();
        $payload['products'][] = [
            'total_price' => 500,
            'category_id' => 2,
            'id' => 6,
            'seller_id' => 8,
        ];
        $cart = $dto->convert($payload);

        self::assertNotNull($cart);
        self::assertTrue($dto->hasErrors());
        self::assertArrayHasKey('products', $dto->errors);
        self::assertSame('Товар', $cart->products[0]->name);
    }

    public function testMissingPromoCodeKeyProducesDedicatedError(): void
    {
        $dto = new CartDto();

        $payload = $this->validPayload();
        unset($payload['promo_code']);
        $cart = $dto->convert($payload);

        self::assertNotNull($cart);
        self::assertTrue($dto->hasErrors());
        self::assertSame(['Не указано поле promo_code'], $dto->errors['promo_code']);
    }

    private function validPayload(): array
    {
        return [
            'products' => [
                [
                    'total_price' => 1000,
                    'name' => 'Товар',
                    'category_id' => 1,
                    'id' => 5,
                    'seller_id' => 7,
                ],
            ],
            'delivery' => [
                'price' => 300,
                'is_express_delivery' => true,
            ],
            'promo_code' => '',
        ];
    }
}
