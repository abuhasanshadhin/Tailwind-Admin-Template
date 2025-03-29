<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => 'Welcome!');

Route::get('storage-link', function () {
    Artisan::call('storage:link');
    return highlight_string(Artisan::output());
});

Route::get('optimize-clear', function () {
    Artisan::call('optimize:clear');
    return highlight_string(Artisan::output());
});

require __DIR__ . '/admin.php';
