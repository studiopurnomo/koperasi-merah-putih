<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'sistem-koperasi',
    'name' => 'Sistem Koperasi Merah Putih',
    'language' => 'id',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'koperasi-merah-putih-secret-key-2024',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => 'app\models\Pengguna',
            'enableAutoLogin' => true,
            'loginUrl' => ['site/login'],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            // send all mails to a file by default.
            'useFileTransport' => true,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '' => 'site/index',
                'login' => 'site/login',
                'logout' => 'site/logout',
                'pos' => 'pos/index',
                'pos/proses-penjualan' => 'pos/proses-penjualan',
                'anggota' => 'anggota/index',
                'anggota/<action:\w+>' => 'anggota/<action>',
                'anggota/<action:\w+>/<id:\d+>' => 'anggota/<action>',
                'simpanan' => 'simpanan/index',
                'simpanan/<action:\w+>' => 'simpanan/<action>',
                'simpanan/<action:\w+>/<id:\d+>' => 'simpanan/<action>',
                'pinjaman' => 'pinjaman/index',
                'pinjaman/<action:\w+>' => 'pinjaman/<action>',
                'pinjaman/<action:\w+>/<id:\d+>' => 'pinjaman/<action>',
                'produk' => 'produk/index',
                'produk/<action:\w+>' => 'produk/<action>',
                'produk/<action:\w+>/<id:\d+>' => 'produk/<action>',
            ],
        ],
        'formatter' => [
            'class' => 'yii\i18n\Formatter',
            'nullDisplay' => '',
            'locale' => 'id-ID',
            'defaultTimeZone' => 'Asia/Jakarta',
            'currencyCode' => 'IDR',
        ],
        'assetManager' => [
            'appendTimestamp' => true,
        ],
    ],
    'modules' => [
        'api' => [
            'class' => 'app\modules\api\Module',
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;