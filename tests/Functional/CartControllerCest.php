<?php

declare(strict_types=1);

namespace app\tests\Functional;

use app\tests\Support\FunctionalTester;

final class CartControllerCest
{
    private const ROUTE = '/index.php?r=cart/index';

    /** @return array<string, string> */
    private function validPayload(): array
    {
        return [
            'cart[products][0][id]' => '1',
            'cart[products][0][seller_id]' => '1',
            'cart[products][0][category_id]' => '1',
            'cart[products][0][name]' => 'A',
            'cart[products][0][total_price]' => '200',
            'cart[delivery][price]' => '50',
            'cart[delivery][is_express_delivery]' => '1',
            'cart[promo_code]' => 'TEST',
        ];
    }

    /** @return array<string, mixed> */
    private function postCart(FunctionalTester $I, array $payload): array
    {
        $I->sendAjaxPostRequest(self::ROUTE, $payload);
        $I->seeResponseCodeIs(200);

        return json_decode($I->grabPageSource(), true, 512, JSON_THROW_ON_ERROR)['result'];
    }

    public function guestGetsCategoryAndCodePromos(FunctionalTester $I): void
    {
        $result = $this->postCart($I, $this->validPayload());

        // category promo (0.1) + code promo TEST (0.1), no registered-customer promo for guests
        $I->assertSame(162, $result['cart']['products'][0]['discount_price']);
        $I->assertSame(0, $result['cart']['delivery']['discount_price']);
        $I->assertNull($result['errors']);

        $I->assertCount(1, $result['payments']);
        $I->assertSame(1, $result['payments'][0]['seller_id']);
        $I->assertSame(162, $result['payments'][0]['sum']);
    }

    public function registeredUserGetsAllPromos(FunctionalTester $I): void
    {
        $I->amLoggedInAs(100);

        $result = $this->postCart($I, $this->validPayload());

        // category promo (0.1) + code promo TEST (0.1) + registered-customer promo (0.1)
        $I->assertSame(145, $result['cart']['products'][0]['discount_price']);
        $I->assertSame(0, $result['cart']['delivery']['discount_price']);
        $I->assertNull($result['errors']);

        $I->assertCount(1, $result['payments']);
        $I->assertSame(145, $result['payments'][0]['sum']);
    }

    public function invalidPayloadReturnsErrorsAndSkipsPromos(FunctionalTester $I): void
    {
        $payload = [
            'cart[products][0][id]' => '1',
            'cart[products][0][seller_id]' => '1',
            'cart[products][0][category_id]' => '1',
            'cart[products][0][name]' => 'A',
            'cart[products][0][total_price]' => '200',
            'cart[delivery][price]' => '50',
            // invalid for the boolean validator and no promo_code key at all
            'cart[delivery][is_express_delivery]' => 'false',
        ];

        $result = $this->postCart($I, $payload);

        $I->assertNotEmpty($result['errors']['promo_code']);
        $I->assertNotEmpty($result['errors']['delivery']);

        // promos are not applied and payments are not calculated on validation errors
        $I->assertSame(200, $result['cart']['products'][0]['discount_price']);
        $I->assertSame(50, $result['cart']['delivery']['discount_price']);
        $I->assertSame([], $result['payments']);
    }

    public function missingProductsReturnsErrors(FunctionalTester $I): void
    {
        $payload = [
            'cart[delivery][price]' => '50',
            'cart[delivery][is_express_delivery]' => '0',
            'cart[promo_code]' => '',
        ];

        $result = $this->postCart($I, $payload);

        $I->assertNotEmpty($result['errors']['products']);
        $I->assertSame([], $result['payments']);
    }
}
