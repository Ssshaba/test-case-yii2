<?php

return [
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'cache' => [
            'class' => \yii\caching\FileCache::class,
        ],
    ],
    'container' => [
        'definitions' => [
            common\interfaces\BookRepositoryInterface::class => common\repositories\BookRepository::class,
            common\services\BookService::class => function () {
                return new common\services\BookService(
                    Yii::createObject(common\interfaces\BookRepositoryInterface::class)
                );
            },
        ],
    ],

];
