<?php

return [
    'class' => 'yii\db\Connection',
    'dsn' => DB_DSN,
    'username' => DB_USER,
    'password' => DB_PASSWORD,
    'tablePrefix' => DB_PREFIX,
    'charset' => 'utf8',

    // Schema cache options (for production environment)
    //'enableSchemaCache' => true,
    //'schemaCacheDuration' => 60,
    //'schemaCache' => 'cache',
];
