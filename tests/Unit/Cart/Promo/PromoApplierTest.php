<?php

declare(strict_types=1);

namespace app\tests\Unit\Cart\Promo;

use app\Services\Cart\Entity\Cart;
use app\Services\Cart\Entity\Delivery;
use app\Services\Cart\Entity\Gift;
use app\Services\Cart\Entity\Product;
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
use app\Services\Cart\Entity\CartPromo;
use app\Services\Cart\Promo\PromoApplier;
use app\Services\Cart\Promo\RegisteredCustomer\Entity\PromoRegisteredCustomer;
use app\Services\Cart\Promo\RegisteredCustomer\PromoRegisteredCustomerApplier;
use app\Services\Cart\Promo\RegisteredCustomer\Repository\PromoRegisteredCustomerRepositoryInterface;
use Codeception\Test\Unit;
use DateTime;

final class PromoApplierTest extends Unit
{
    public function testAllPromosApplyForRegisteredUser(): void
    {
        $cart = $this->makeCart(promoCode: 'SALE');
        $applier = $this->makeApplier(
            categoryPromos: [$this->makeCategoryPromo(discount: 0.1, categoryIds: [1])],
            codePromo: $this->makeCodePromo(code: 'SALE', discount: 0.1, minOrderValue: 100),
            deliveryPromo: new PromoDelivery(id: 1, minOrderValue: 100),
            registeredPromo: new PromoRegisteredCustomer(id: 1, discount: 0.1),
        );

        $applier->apply($cart, true);

        self::assertSame(729, $cart->products[0]->discount_price);
        self::assertSame(405, $cart->products[1]->discount_price);
        self::assertSame(0, $cart->delivery->discount_price);
    }

    public function testRegisteredCustomerPromoIsSkippedForGuests(): void
    {
        $cart = $this->makeCart(promoCode: 'SALE');
        $applier = $this->makeApplier(
            categoryPromos: [$this->makeCategoryPromo(discount: 0.1, categoryIds: [1])],
            codePromo: $this->makeCodePromo(code: 'SALE', discount: 0.1, minOrderValue: 100),
            deliveryPromo: new PromoDelivery(id: 1, minOrderValue: 100),
            registeredPromo: new PromoRegisteredCustomer(id: 1, discount: 0.5),
        );

        $applier->apply($cart, false);

        self::assertSame(810, $cart->products[0]->discount_price);
        self::assertSame(450, $cart->products[1]->discount_price);
        self::assertSame(0, $cart->delivery->discount_price);
    }

    public function testOnlyCategoryPromoAppliesWhenThereIsNoCodeAndGuestUser(): void
    {
        $cart = $this->makeCart(promoCode: '');
        $applier = $this->makeApplier(
            categoryPromos: [$this->makeCategoryPromo(discount: 0.1, categoryIds: [1])],
            codePromo: null,
            deliveryPromo: new PromoDelivery(id: 1, minOrderValue: 100),
            registeredPromo: new PromoRegisteredCustomer(id: 1, discount: 0.5),
        );

        $applier->apply($cart, false);

        self::assertSame(900, $cart->products[0]->discount_price);
        self::assertSame(500, $cart->products[1]->discount_price);
        self::assertSame(0, $cart->delivery->discount_price);
    }

    public function testCodePromoIsNotAppliedWhenStoredCodeDiffers(): void
    {
        $cart = $this->makeCart(promoCode: 'SALE');
        $applier = $this->makeApplier(
            categoryPromos: [$this->makeCategoryPromo(discount: 0.1, categoryIds: [1])],
            codePromo: $this->makeCodePromo(code: 'OTHER', discount: 0.5, minOrderValue: 100),
            deliveryPromo: new PromoDelivery(id: 1, minOrderValue: 100),
            registeredPromo: new PromoRegisteredCustomer(id: 1, discount: 0.1),
        );

        $applier->apply($cart, true);

        self::assertSame(810, $cart->products[0]->discount_price);
        self::assertSame(450, $cart->products[1]->discount_price);
    }

    public function testCodeAndDeliveryPromosAreSkippedWhenOrderSumBelowMinimum(): void
    {
        $cart = $this->makeCart(promoCode: 'SALE');
        $applier = $this->makeApplier(
            categoryPromos: [$this->makeCategoryPromo(discount: 0.1, categoryIds: [1])],
            codePromo: $this->makeCodePromo(code: 'SALE', discount: 0.5, minOrderValue: 2000),
            deliveryPromo: new PromoDelivery(id: 1, minOrderValue: 2000),
            registeredPromo: new PromoRegisteredCustomer(id: 1, discount: 0.1),
        );

        $applier->apply($cart, true);

        self::assertSame(810, $cart->products[0]->discount_price);
        self::assertSame(450, $cart->products[1]->discount_price);
        self::assertSame(300, $cart->delivery->discount_price);
    }

    public function testNothingIsDiscountedWhenThereAreNoPromos(): void
    {
        $cart = $this->makeCart(promoCode: '');
        $applier = $this->makeApplier();

        $applier->apply($cart, true);

        self::assertSame(1000, $cart->products[0]->discount_price);
        self::assertSame(500, $cart->products[1]->discount_price);
        self::assertSame(300, $cart->delivery->discount_price);
    }

    public function testNullPromoCodeInCartDoesNotMatchStoredCode(): void
    {
        $cart = $this->makeCart(promoCode: null);
        $applier = $this->makeApplier(
            codePromo: $this->makeCodePromo(code: 'SALE', discount: 0.5, minOrderValue: 100),
        );

        $applier->apply($cart, true);

        self::assertSame(1000, $cart->products[0]->discount_price);
        self::assertSame(500, $cart->products[1]->discount_price);
    }

    public function testApplyByPromoAppliesExplicitPromosWithoutRepositories(): void
    {
        $cart = $this->makeCart(promoCode: 'SALE');
        $applier = $this->makeApplier();

        $applier->applyByPromo($cart, new CartPromo(
            promo_categories: [$this->makeCategoryPromo(discount: 0.1, categoryIds: [1])],
            promo_code: $this->makeCodePromo(code: 'SALE', discount: 0.1, minOrderValue: 100),
            promo_delivery: new PromoDelivery(id: 1, minOrderValue: 100),
            promo_registered_customer: new PromoRegisteredCustomer(id: 1, discount: 0.1),
        ), true);

        self::assertSame(729, $cart->products[0]->discount_price);
        self::assertSame(405, $cart->products[1]->discount_price);
        self::assertSame(0, $cart->delivery->discount_price);
    }

    public function testOrderSumForThresholdsUsesPreDiscountTotals(): void
    {
        $cart = new Cart(
            products: [new Product(total_price: 1000, name: 'Товар', category_id: 1, id: 1, seller_id: 1)],
            delivery: new Delivery(price: 100, is_express_delivery: false),
            promoCode: 'SALE',
        );
        $applier = $this->makeApplier(
            categoryPromos: [$this->makeCategoryPromo(discount: 0.5, categoryIds: [1])],
            codePromo: $this->makeCodePromo(code: 'SALE', discount: 0.5, minOrderValue: 800),
        );

        $applier->apply($cart, true);

        self::assertSame(250, $cart->products[0]->discount_price);
    }

    private function makeCart(?string $promoCode): Cart
    {
        return new Cart(
            products: [
                new Product(total_price: 1000, name: 'Товар 1', category_id: 1, id: 1, seller_id: 1),
                new Product(total_price: 500, name: 'Товар 2', category_id: 99, id: 2, seller_id: 2),
            ],
            delivery: new Delivery(price: 300, is_express_delivery: false),
            promoCode: $promoCode,
        );
    }

    private function makeApplier(
        array $categoryPromos = [],
        ?PromoCode $codePromo = null,
        ?PromoDelivery $deliveryPromo = null,
        ?PromoRegisteredCustomer $registeredPromo = null,
    ): PromoApplier {
        return new PromoApplier(
            promoCategoryApplier: new PromoCategoryApplier(),
            promoCodeApplier: new PromoCodeApplier(),
            promoDeliveryApplier: new PromoDeliveryApplier(new class implements GiftRepositoryInterface {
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
            public function __construct(private readonly ?PromoDelivery $promo)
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
}
