<?php

use Illuminate\Support\Facades\Route;

// Web Routes

Route::get('/', function () {
    return response()->json([
        'name' => config('app.name'),
        'version' => '1.0.0',
        'documentation' => '/api/documentation',
        'demo' => '/demo/login',
    ]);
});

// Demo Frontend Routes

Route::prefix('demo')->group(function () {
    Route::get('/login', fn() => view('demo.login'));
    Route::get('/register', fn() => view('demo.register'));
    Route::get('/dashboard', fn() => view('demo.dashboard'));
    Route::get('/admin/users', fn() => view('demo.admin.users'));
});
