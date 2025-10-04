<?php

require '../vendor/autoload.php';

use M1\Env\Parser;

const ENV_PATH = '../.env';

$envArr = [];

if (file_exists(ENV_PATH)) {
    $envArr = Parser::parse(file_get_contents(ENV_PATH));
}

var_dump($envArr);