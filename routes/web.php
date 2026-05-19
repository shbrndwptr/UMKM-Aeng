<?php

use Illuminate\Support\Facades\Route;

include __DIR__ . '/admin.php';

Route::get('/', function () {
    return redirectTo('admin.login');
});

