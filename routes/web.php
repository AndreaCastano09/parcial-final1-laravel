<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\PhoneController as WebPhoneController;
use App\Http\Controllers\Web\CategoryController as WebCategoryController;
use Inertia\Inertia;

// 🔵 Ruta pública opcional (ya no se usa como home)
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// 🔐 Rutas protegidas para categorías y phones
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {

    // Redirige home a categorías
    Route::get('/', function () {
        return redirect()->route('categories.index');
    });

    // Dashboard opcional
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // CRUD Categorías
    Route::resource('categories', WebCategoryController::class);

    // CRUD Phones
    Route::resource('phones', WebPhoneController::class);
});
