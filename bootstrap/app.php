<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

require __DIR__.'/../vendor/autoload.php';

$app = new Application(
    $_ENV['APP_BASE_PATH'] ?? dirname(__DIR__)
);

$app->bind('path.public', function() {
    return __DIR__.'/../public';
});

$app->make('Illuminate\Contracts\Http\Kernel')->handle(
    Request::capture()
);

return $app;