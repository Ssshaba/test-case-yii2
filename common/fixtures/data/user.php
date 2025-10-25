<?php

return [
    [
        'username' => 'user',
        'auth_key' => Yii::$app->security->generateRandomString(),
        'password_hash' => Yii::$app->security->generatePasswordHash('user123'),
        'email' => 'user@example.com',
        'status' => 10,
        'created_at' => time(),
        'updated_at' => time(),
    ],
];