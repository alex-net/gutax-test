<?php

use M1\Env\Parser;

$envPath = dirname(__DIR__) . '/.env';
$envArr = [];

if (file_exists($envPath)) {
    $envArr = Parser::parse(file_get_contents($envPath));
    foreach ($envArr as $k => $v) {
        defined($k) or define($k, $v);
    }
}


