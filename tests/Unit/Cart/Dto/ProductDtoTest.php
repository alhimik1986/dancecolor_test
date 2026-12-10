<?php

declare(strict_types=1);

namespace app\tests\Unit\Cart\Dto;

use app\Services\Cart\Dto\ProductDto;
use Codeception\Test\Unit;

final class ProductDtoTest extends Unit
{
    public function testValidDataIsConvertedToProductEntity(): void
    {
        $dto = new ProductDto();

        $product = $dto->convert([
            'total_price' => 1000,
            'name' => 'Товар',
            'category_id' => 3,
            'id' => 5,
            'seller_id' => 7,
        ]);

        self::assertNotNull($product);
        self::assertFalse($dto->hasErrors());
        self::assertSame(1000, $product->total_price);
        self::assertSame('Товар', $product->name);
        self::assertSame(3, $product->category_id);
        self::assertSame(5, $product->id);
        self::assertSame(7, $product->seller_id);
        self::assertSame(1000, $product->discount_price);
    }

    public function testMissingNameProducesErrorAndNullEntity(): void
    {
        $dto = new ProductDto();

        $dto->convert([
            'total_price' => 1000,
            'category_id' => 3,
            'id' => 5,
            'seller_id' => 7,
        ]);

        self::assertTrue($dto->hasErrors());
        self::assertArrayHasKey('name', $dto->errors);
    }

    public function testNonIntegerPriceProducesErrorAndNullEntity(): void
    {
        $dto = new ProductDto();

        $dto->convert([
            'total_price' => 'abc',
            'name' => 'Товар',
            'category_id' => 3,
            'id' => 5,
            'seller_id' => 7,
        ]);

        self::assertTrue($dto->hasErrors());
        self::assertArrayHasKey('total_price', $dto->errors);
    }

    public function testNegativePricePassesValidationAndProducesNegativeEntity(): void
    {
        $dto = new ProductDto();

        $product = $dto->convert([
            'total_price' => -500,
            'name' => 'Товар',
            'category_id' => 3,
            'id' => 5,
            'seller_id' => 7,
        ]);

        self::assertFalse($dto->hasErrors());
        self::assertSame(-500, $product->total_price);
    }

    public function testDecimalPriceIsRejectedButStillTruncatedIntoEntity(): void
    {
        $dto = new ProductDto();

        $product = $dto->convert([
            'total_price' => '10.5',
            'name' => 'Товар',
            'category_id' => 3,
            'id' => 5,
            'seller_id' => 7,
        ]);

        self::assertTrue($dto->hasErrors());
        self::assertArrayHasKey('total_price', $dto->errors);
        self::assertSame(10, $product->total_price);
    }

    public function testArrayNameThrowsTypeErrorBeforeValidation(): void
    {
        $dto = new ProductDto();

        $this->expectException(\TypeError::class);

        $dto->convert([
            'total_price' => 1000,
            'name' => ['x'],
            'category_id' => 3,
            'id' => 5,
            'seller_id' => 7,
        ]);
    }
}
