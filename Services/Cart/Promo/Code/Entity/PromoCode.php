<?php

declare(strict_types=1);

namespace app\Services\Cart\Promo\Code\Entity;

use DateTime;

class PromoCode
{
    public function __construct(
        public int $id,
        public float $discount,
        public DateTime $validFrom,
        public DateTime $validUntil,
        public int $minOrderValue,
        public string $code,
    ) {
    }
}
