<?php

declare(strict_types=1);

// NOTE: Make sure this file is not accessible when deployed to production
$ipLong = ip2long($_SERVER['REMOTE_ADDR'] ?? '');
$hostDockerGatewayIp = gethostbyname('host.docker.internal');
$isDockerSubnet = $ipLong !== false && ($ipLong & ip2long('255.240.0.0')) === ip2long('172.16.0.0');
$isLocalSubnet = $ipLong !== false && ($ipLong & ip2long('255.255.255.0')) === (ip2long($hostDockerGatewayIp) & ip2long('255.255.255.0'));
if (!$isDockerSubnet && !$isLocalSubnet && !in_array(@$_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'])) {
    die('You are not allowed to access this file.');
}

defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'test');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

$c3 = dirname(__DIR__) . '/c3.php';

if (file_exists($c3)) {
    require_once $c3;
}

$config = require __DIR__ . '/../config/test.php';

(new yii\web\Application($config))->run();
