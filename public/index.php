<?php

declare(strict_types=1);

use FaithFitness\Support\Request;

$app = require dirname(__DIR__) . DIRECTORY_SEPARATOR . 'bootstrap' . DIRECTORY_SEPARATOR . 'app.php';

$request = Request::fromGlobals();
$response = $app['router']->dispatch($request);
$response->send();
