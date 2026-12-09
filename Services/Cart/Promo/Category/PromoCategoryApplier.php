<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\Category;

use app\Services\Cart\Entity\Product;
use app\Services\Cart\Promo\Category\Entity\PromoCategory;

// todo: уточнить, как суммируется скидка: проценты складываются или перемножаются последовательно
readonly class PromoCategoryApplier
{
    /**
     * @param Product[] $products
     * @param PromoCategory[] $promos
     */
    public function apply(array $products, array $promos): void
    {
        $nonHiddenPromos = array_filter($promos, static fn(PromoCategory $promo) => !$promo->isHidden);

        foreach ($products as $product) {
            $fitPromos = array_filter($nonHiddenPromos, static fn(PromoCategory $promo) => in_array($product->category_id, $promo->categoryIds));
            $promo = $this->_getMaxPromo($fitPromos);
            if ($promo !== null) {
                $product->discount_price = (int) ($product->discount_price * (1 - $promo->discount));
            }
        }
    }

    // todo: уточнить, если скидки пересекаются, то выбирать максимальную или первую попавшуюся
    private function _getMaxPromo(array $promos): ?PromoCategory
    {
        $resultPromo = null;
        foreach ($promos as $promo) {
            if ($resultPromo === null || $resultPromo->discount < $promo->discount) {
                $resultPromo = $promo;
            }
        }
        return $resultPromo;
    }
}
