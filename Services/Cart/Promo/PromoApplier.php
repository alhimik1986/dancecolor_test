<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo;

use app\Services\Cart\Entity\Cart;
use app\Services\Cart\Entity\CartPromo;
use app\Services\Cart\Entity\Gift;
use app\Services\Cart\Entity\Product;
use app\Services\Cart\Promo\Category\PromoCategoryApplier;
use app\Services\Cart\Promo\Category\Repository\PromoCategoryRepositoryInterface;
use app\Services\Cart\Promo\Code\PromoCodeApplier;
use app\Services\Cart\Promo\Code\Repository\PromoCodeRepositoryInterface;
use app\Services\Cart\Promo\Delivery\PromoDeliveryApplier;
use app\Services\Cart\Promo\Delivery\Repository\PromoDeliveryRepositoryInterface;
use app\Services\Cart\Promo\RegisteredCustomer\PromoRegisteredCustomerApplier;
use app\Services\Cart\Promo\RegisteredCustomer\Repository\PromoRegisteredCustomerRepositoryInterface;

// todo: уточнить, нужно ли возвращать список применённых промоакций, чтобы покупатель знал, какие промоакции применились
readonly class PromoApplier
{
    public function __construct(
        private PromoCategoryApplier $promoCategoryApplier,
        private PromoCodeApplier $promoCodeApplier,
        private PromoDeliveryApplier $promoDeliveryApplier,
        private PromoRegisteredCustomerApplier $promoRegisteredCustomerApplier,
        private PromoCategoryRepositoryInterface $promoCategoryRepository,
        private PromoCodeRepositoryInterface $promoCodeRepository,
        private PromoDeliveryRepositoryInterface $promoDeliveryRepository,
        private PromoRegisteredCustomerRepositoryInterface $promoRegisteredCustomerRepository,
    ) {
    }

    /** @return Gift[] */
    public function apply(Cart $cart, bool $isUserRegistered): array
    {
        $allPromo = $this->_getAllPromo($cart->promoCode);
        return $this->applyByPromo($cart, $allPromo, $isUserRegistered);
    }

    /** @return Gift[] */
    public function applyByPromo(Cart $cart, CartPromo $allPromo, bool $isUserRegistered): array
    {
        $orderSum = $this->_getOrderSum($cart->products);

        $this->promoCategoryApplier->apply($cart->products, $allPromo->promo_categories);
        $this->promoCodeApplier->apply($cart->products, $allPromo->promo_code, $cart->promoCode, $orderSum);
        $gifts = $this->promoDeliveryApplier->apply($cart->delivery, $allPromo->promo_delivery, $orderSum);
        $this->promoRegisteredCustomerApplier->apply($cart->products, $allPromo->promo_registered_customer, $isUserRegistered);

        return $gifts;
    }

    private function _getAllPromo(?string $promoCode): CartPromo
    {
        return new CartPromo(
            $this->promoCategoryRepository->get(),
            $this->promoCodeRepository->get($promoCode),
            $this->promoDeliveryRepository->get(),
            $this->promoRegisteredCustomerRepository->get(),
        );
    }

    // todo: уточнить на всякий случай, что входит с сумму заказа (только сумма товаров, без доставки и прочих дополнительных расходов)
    /** @param Product[] $products */
    private function _getOrderSum(array $products): int
    {
        $sum = 0;
        foreach ($products as $product) {
            $sum += $product->total_price;
        }
        return $sum;
    }
}
