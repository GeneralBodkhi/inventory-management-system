<?php

return [
    'db' => [
        'class' => 'yii\db\Connection',
        'dsn' => 'pgsql:host=postgres_db;dbname=inventory',
        'username' => 'inventory_user',
        'password' => '',
        'charset' => 'utf8',
    ],

    'db_dashboard' => [
        'class' => 'yii\db\Connection',
        'dsn' => 'sqlite:@app/data/dashboard.db',
        'username' => null,
        'password' => null,
        'charset' => 'utf8',
    ],
];