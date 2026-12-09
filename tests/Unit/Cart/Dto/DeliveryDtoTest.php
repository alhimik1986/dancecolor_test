<?php

declare(strict_types=1);

namespace app\tests\Unit\Cart\Dto;

use app\Services\Cart\Dto\DeliveryDto;
use Codeception\Test\Unit;

final class DeliveryDtoTest extends Unit
{
    public function testValidDataIsConvertedToDeliveryEntity(): void
    {
        $dto = new DeliveryDto();

        $delivery = $dto->convert([
            'price' => 300,
            'is_express_delivery' => true,
        ]);

        self::assertNotNull($delivery);
        self::assertFalse($dto->hasErrors());
        self::assertSame(300, $delivery->price);
        self::assertTrue($delivery->is_express_delivery);
        self::assertSame(300, $delivery->discount_price);
    }

    public function testMissingPriceProducesErrorAndNullEntity(): void
    {
        $dto = new DeliveryDto();

        $dto->convert([
            'is_express_delivery' => false,
        ]);

        self::assertTrue($dto->hasErrors());
        self::assertArrayHasKey('price', $dto->errors);
    }

    public function testMissingExpressFlagProducesErrorAndNullEntity(): void
    {
        $dto = new DeliveryDto();

        $dto->convert([
            'price' => 300,
        ]);

        self::assertTrue($dto->hasErrors());
        self::assertArrayHasKey('is_express_delivery', $dto->errors);
    }
}
