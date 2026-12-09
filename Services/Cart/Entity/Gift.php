<?php

declare(strict_types=1);

namespace app\Services\Cart\Entity;

/**
 * todo: уточнить, какие подарки получает и в каком виде (это какие-товары или их список, или это отдельные сущности)
 */
class Gift
{
    public function __construct(
        public int $id,
        public string $title,
    ) {
    }
}
