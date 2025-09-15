<?php

return [
    'class' => 'yii\db\Connection',
    'dsn' => 'pgsql:host=localhost;port=5432;dbname=koperasi_merah_putih',
    'username' => 'postgres',
    'password' => 'postgres',
    'charset' => 'utf8',

    // Schema cache options (for production environment)
    'enableSchemaCache' => false, // Disabled for development
    'schemaCacheDuration' => 60,
    'schemaCache' => 'cache',
];