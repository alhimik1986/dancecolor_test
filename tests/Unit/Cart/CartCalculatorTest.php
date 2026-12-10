<?php

declare(strict_types=1);

namespace app\tests\Unit\Cart;

use app\Services\Cart\CartCalculator;
use app\Services\Cart\Entity\Gift;
use app\Services\Cart\Payment\CartPaymentCalculator;
use app\Services\Cart\Promo\Category\Entity\PromoCategory;
use app\Services\Cart\Promo\Category\PromoCategoryApplier;
use app\Services\Cart\Promo\Category\Repository\PromoCategoryRepositoryInterface;
use app\Services\Cart\Promo\Code\Entity\PromoCode;
use app\Services\Cart\Promo\Code\PromoCodeApplier;
use app\Services\Cart\Promo\Code\Repository\PromoCodeRepositoryInterface;
use app\Services\Cart\Promo\Delivery\Entity\PromoDelivery;
use app\Services\Cart\Promo\Delivery\PromoDeliveryApplier;
use app\Services\Cart\Promo\Delivery\Repository\GiftRepositoryInterface;
use app\Services\Cart\Promo\Delivery\Repository\PromoDeliveryRepositoryInterface;
use app\Services\Cart\Promo\PromoApplier;
use app\Services\Cart\Promo\RegisteredCustomer\Entity\PromoRegisteredCustomer;
use app\Services\Cart\Promo\RegisteredCustomer\PromoRegisteredCustomerApplier;
use app\Services\Cart\Promo\RegisteredCustomer\Repository\PromoRegisteredCustomerRepositoryInterface;
use Codeception\Test\Unit;
use DateTime;

final class CartCalculatorTest extends Unit
{
    public function testFullCalculationForRegisteredUserWithAllPromos(): void
    {
        $calculator = $this->makeCalculator(
            categoryPromos: [$this->makeCategoryPromo(discount: 0.1, categoryIds: [1])],
            codePromo: $this->makeCodePromo(code: 'SALE', discount: 0.1, minOrderValue: 100),
            deliveryPromo: new PromoDelivery(id: 1, minOrderValue: 100),
            registeredPromo: new PromoRegisteredCustomer(id: 1, discount: 0.1),
        );

        $result = $calculator->calculate($this->validPayload(promoCode: 'SALE'), true);

        self::assertNull($result->errors);
        self::assertSame(729, $result->cart->products[0]->discount_price);
        self::assertSame(405, $result->cart->products[1]->discount_price);
        self::assertSame(0, $result->cart->delivery->discount_price);

        self::assertCount(2, $result->payments);
        $bySeller = [];
        foreach ($result->payments as $payment) {
            $bySeller[$payment->seller_id] = $payment;
        }
        self::assertSame(729, $bySeller[1]->sum);
        self::assertSame(405, $bySeller[2]->sum);
    }

    public function testCalculationForGuestWithoutCodePromo(): void
    {
        $calculator = $this->makeCalculator(
            categoryPromos: [$this->makeCategoryPromo(discount: 0.1, categoryIds: [1])],
            codePromo: null,
            deliveryPromo: new PromoDelivery(id: 1, minOrderValue: 100),
            registeredPromo: new PromoRegisteredCustomer(id: 1, discount: 0.5),
        );

        $result = $calculator->calculate($this->validPayload(promoCode: ''), false);

        self::assertNull($result->errors);
        self::assertSame(900, $result->cart->products[0]->discount_price);
        self::assertSame(500, $result->cart->products[1]->discount_price);
        self::assertSame(0, $result->cart->delivery->discount_price);

        self::assertCount(2, $result->payments);
        $bySeller = [];
        foreach ($result->payments as $payment) {
            $bySeller[$payment->seller_id] = $payment;
        }
        self::assertSame(900, $bySeller[1]->sum);
        self::assertSame(500, $bySeller[2]->sum);
    }

    public function testInvalidProductIsSkippedAndReportedInErrors(): void
    {
        $calculator = $this->makeCalculator();

        $payload = [
            'products' => [
                ['total_price' => 1000, 'name' => 'Товар', 'category_id' => 1, 'id' => 5, 'seller_id' => 7],
                ['total_price' => 500, 'category_id' => 2, 'id' => 6, 'seller_id' => 8],
            ],
            'delivery' => ['price' => 300, 'is_express_delivery' => false],
            'promo_code' => '',
        ];

        $resultErr = $calculator->calculate($payload, true);

        self::assertNotNull($resultErr->errors);
        self::assertArrayHasKey('products', $resultErr->errors);
        self::assertSame('Товар', $resultErr->cart->products[0]->name);

        $payload['products'][1]['name'] = 'Товар 2';
        $result = $calculator->calculate($payload, true);
        self::assertCount(2, $result->payments);
        self::assertSame(7, $result->payments[0]->seller_id);
        self::assertSame(1000, $result->payments[0]->sum);
    }

    public function testNullPayloadReturnsErrorsWithoutException(): void
    {
        $calculator = $this->makeCalculator();

        $result = $calculator->calculate(null, true);

        self::assertNotNull($result->errors);
        self::assertArrayHasKey('products', $result->errors);
        self::assertArrayHasKey('delivery', $result->errors);
        self::assertArrayHasKey('promo_code', $result->errors);
        self::assertSame([], $result->payments);
    }

    public function testDeliveryPromoGiftsAreFetchedButDiscardedByOrchestrator(): void
    {
        $giftRepository = new class implements GiftRepositoryInterface {
            public int $calls = 0;

            public function get(): array
            {
                ++$this->calls;

                return [new Gift(id: 1, title: 'Подарок')];
            }
        };

        $calculator = $this->makeCalculator(
            deliveryPromo: new PromoDelivery(id: 1, minOrderValue: 100),
            giftRepository: $giftRepository,
        );

        $result = $calculator->calculate($this->validPayload(promoCode: ''), false);

        self::assertNull($result->errors);
        self::assertSame(1, $giftRepository->calls);
        self::assertFalse(property_exists($result->cart, 'gifts'));
    }

    private function makeCalculator(
        array $categoryPromos = [],
        ?PromoCode $codePromo = null,
        ?PromoDelivery $deliveryPromo = null,
        ?PromoRegisteredCustomer $registeredPromo = null,
        ?GiftRepositoryInterface $giftRepository = null,
    ): CartCalculator {
        return new CartCalculator(
            promoApplier: new PromoApplier(
                promoCategoryApplier: new PromoCategoryApplier(),
                promoCodeApplier: new PromoCodeApplier(),
                promoDeliveryApplier: new PromoDeliveryApplier($giftRepository ?? new class implements GiftRepositoryInterface {
                    public function get(): array
                    {
                        return [new Gift(id: 1, title: 'Подарок')];
                    }
                }),
                promoRegisteredCustomerApplier: new PromoRegisteredCustomerApplier(),
                promoCategoryRepository: $this->makeCategoryRepository($categoryPromos),
                promoCodeRepository: $this->makeCodeRepository($codePromo),
                promoDeliveryRepository: $this->makeDeliveryRepository($deliveryPromo),
                promoRegisteredCustomerRepository: $this->makeRegisteredRepository($registeredPromo),
            ),
            cartPaymentCalculator: new CartPaymentCalculator(),
        );
    }

    private function makeCategoryRepository(array $promos): PromoCategoryRepositoryInterface
    {
        return new class($promos) implements PromoCategoryRepositoryInterface {
            public function __construct(private readonly array $promos)
            {
            }

            public function get(): array
            {
                return $this->promos;
            }
        };
    }

    private function makeCodeRepository(?PromoCode $promo): PromoCodeRepositoryInterface
    {
        return new class($promo) implements PromoCodeRepositoryInterface {
            public function __construct(private readonly ?PromoCode $promo)
            {
            }

            public function get(?string $code): ?PromoCode
            {
                return $this->promo;
            }
        };
    }

    private function makeDeliveryRepository(?PromoDelivery $promo): PromoDeliveryRepositoryInterface
    {
        return new class($promo) implements PromoDeliveryRepositoryInterface {
            public function __construct(public ?PromoDelivery $promo)
            {
            }

            public function get(): ?PromoDelivery
            {
                return $this->promo;
            }
        };
    }

    private function makeRegisteredRepository(?PromoRegisteredCustomer $promo): PromoRegisteredCustomerRepositoryInterface
    {
        return new class($promo) implements PromoRegisteredCustomerRepositoryInterface {
            public function __construct(private readonly ?PromoRegisteredCustomer $promo)
            {
            }

            public function get(): ?PromoRegisteredCustomer
            {
                return $this->promo;
            }
        };
    }

    private function makeCategoryPromo(float $discount, array $categoryIds): PromoCategory
    {
        return new PromoCategory(
            id: 1,
            discount: $discount,
            validFrom: new DateTime('now - 1 day'),
            validUntil: new DateTime('now + 1 day'),
            categoryIds: $categoryIds,
            isHidden: false,
        );
    }

    private function makeCodePromo(string $code, float $discount, int $minOrderValue): PromoCode
    {
        return new PromoCode(
            id: 1,
            discount: $discount,
            validFrom: new DateTime('now - 1 day'),
            validUntil: new DateTime('now + 1 day'),
            minOrderValue: $minOrderValue,
            code: $code,
        );
    }

    private function validPayload(string $promoCode): array
    {
        return [
            'products' => [
                ['total_price' => 1000, 'name' => 'Товар 1', 'category_id' => 1, 'id' => 5, 'seller_id' => 1],
                ['total_price' => 500, 'name' => 'Товар 2', 'category_id' => 99, 'id' => 6, 'seller_id' => 2],
            ],
            'delivery' => ['price' => 300, 'is_express_delivery' => false],
            'promo_code' => $promoCode,
        ];
    }
}
