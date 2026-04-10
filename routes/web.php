<?php
use Src\Route;
use Controller\SiteController;
use Controller\BuildingController;
use Controller\PremiseController;
use Controller\UserController;

// ========== Публичные маршруты ==========
Route::add(['GET', 'POST'], '/login', [SiteController::class, 'login']);
Route::add(['GET', 'POST'], '/signup', [SiteController::class, 'signup']);
Route::add('GET', '/logout', [SiteController::class, 'logout']);

// Страница отказа в доступе
Route::add('GET', '/access-denied', [SiteController::class, 'accessDenied']);

// ========== Защищенные маршруты (требуют авторизации) ==========
Route::group('', function() {

    // Главная страница
    Route::add('GET', '/', [SiteController::class, 'index'])->middleware('auth');
    Route::add('GET', '/hello', [SiteController::class, 'hello'])->middleware('auth');

    // Работа со зданиями (для сотрудников деканата и админов)
    Route::add('GET', '/buildings', [BuildingController::class, 'index'])->middleware('auth');
    Route::add('GET', '/buildings/{id}', [BuildingController::class, 'show'])->middleware('auth');
    Route::add('GET', '/statistics', [BuildingController::class, 'statistics'])->middleware('auth');

    // Создание зданий (только для сотрудников деканата)
    Route::add(['GET', 'POST'], '/buildings/create', [BuildingController::class, 'createForm'])
        ->middleware('auth', 'role:deanery');
    Route::add('POST', '/buildings/store', [BuildingController::class, 'store'])
        ->middleware('auth', 'role:deanery');

    // Работа с помещениями
    Route::add(['GET', 'POST'], '/premises/create', [PremiseController::class, 'createForm'])
        ->middleware('auth', 'role:deanery');
    Route::add('POST', '/premises/store', [PremiseController::class, 'store'])
        ->middleware('auth', 'role:deanery');
    Route::add('GET', '/premises/by-building', [PremiseController::class, 'getByBuilding'])
        ->middleware('auth');

    // Управление пользователями (только для администратора)
    Route::add('GET', '/users', [UserController::class, 'index'])->middleware('auth', 'admin');
    Route::add(['GET', 'POST'], '/users/create', [UserController::class, 'createForm'])->middleware('auth', 'admin');
    Route::add('POST', '/users/store', [UserController::class, 'store'])->middleware('auth', 'admin');
    Route::add('GET', '/users/delete/{id}', [UserController::class, 'delete'])->middleware('auth', 'admin');

})->middleware('auth'); // группа требует авторизации