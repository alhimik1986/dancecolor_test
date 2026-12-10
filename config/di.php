<?php

return [
    'definitions' => [
        app\Services\Cart\Promo\Category\Repository\PromoCategoryRepositoryInterface::class => app\Services\Cart\Promo\Category\Repository\PromoCategoryRepository::class,
        app\Services\Cart\Promo\Code\Repository\PromoCodeRepositoryInterface::class => app\Services\Cart\Promo\Code\Repository\PromoCodeRepository::class,
        app\Services\Cart\Promo\Delivery\Repository\PromoDeliveryRepositoryInterface::class => app\Services\Cart\Promo\Delivery\Repository\PromoDeliveryRepository::class,
        app\Services\Cart\Promo\Delivery\Repository\GiftRepositoryInterface::class => app\Services\Cart\Promo\Delivery\Repository\GiftRepository::class,
        app\Services\Cart\Promo\RegisteredCustomer\Repository\PromoRegisteredCustomerRepositoryInterface::class => app\Services\Cart\Promo\RegisteredCustomer\Repository\PromoRegisteredCustomerRepository::class,
    ],
    'singletons' => [
        \yii\mail\MailerInterface::class => [
            'class' => \yii\symfonymailer\Mailer::class,
            // send all mails to a file by default.
            'useFileTransport' => true,
            'viewPath' => '@app/mail',
        ],
    ],
];
