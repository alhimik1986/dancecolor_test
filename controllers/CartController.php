<?php

declare(strict_types=1);

namespace app\controllers;

use app\Services\Cart\CartCalculator;
use Yii;
use yii\web\Controller;

class CartController extends Controller
{
    public function actionIndex(): array
    {
        $data = $this->request->post('cart');
        $calculator = Yii::createObject(CartCalculator::class);

        $result = $calculator->calculate($data, !Yii::$app->user->isGuest());

        return ['result' => (array)$result];
    }
}
