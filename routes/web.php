<?php
use Src\Route;
use Controller\SiteController;
use Controller\BuildingController;
use Controller\PremiseController;
use Controller\UserController;
use Controller\SearchController;
use Controller\ImageController;

// Публичные маршруты
Route::add(['GET', 'POST'], '/login', [SiteController::class, 'login']);
Route::add(['GET', 'POST'], '/signup', [SiteController::class, 'signup']);
Route::add('GET', '/logout', [SiteController::class, 'logout']);
Route::add('GET', '/access-denied', [SiteController::class, 'accessDenied']);

//  Защищенные маршруты
Route::group('', function() {

    // Главная страница
    Route::add('GET', '/', [SiteController::class, 'index'])->middleware('auth');
    Route::add('GET', '/hello', [SiteController::class, 'hello'])->middleware('auth');

    // ПОИСК (доступен всем авторизованным)
    Route::add(['GET'], '/search/buildings', [SearchController::class, 'search'])->middleware('auth');
    Route::add(['GET'], '/search/premises', [SearchController::class, 'searchPremises'])->middleware('auth');

    // Работа со зданиями
    Route::add('GET', '/buildings', [BuildingController::class, 'index'])->middleware('auth');
    Route::add('GET', '/buildings/{id}', [BuildingController::class, 'show'])->middleware('auth');
    Route::add('GET', '/statistics', [BuildingController::class, 'statistics'])->middleware('auth');

    // Создание зданий (только для сотрудников деканата)
    Route::add(['GET', 'POST'], '/buildings/create', [BuildingController::class, 'createForm'])->middleware('auth', 'role:deanery');
    Route::add('POST', '/buildings/store', [BuildingController::class, 'store'])->middleware('auth', 'role:deanery');

    // Работа с помещениями
    Route::add(['GET', 'POST'], '/premises/create', [PremiseController::class, 'createForm'])->middleware('auth', 'role:deanery');
    Route::add('POST', '/premises/store', [PremiseController::class, 'store'])->middleware('auth', 'role:deanery');
    Route::add('GET', '/premises/by-building', [PremiseController::class, 'getByBuilding'])->middleware('auth');

    // ЗАГРУЗКА ИЗОБРАЖЕНИЙ (только для сотрудников деканата и админов)
    Route::add(['GET'], '/buildings/{id}/upload-image', [ImageController::class, 'uploadForm'])->middleware('auth', 'role:deanery');
    Route::add(['POST'], '/image/upload', [ImageController::class, 'upload'])->middleware('auth', 'role:deanery');
    Route::add(['GET'], '/image/delete/{id}', [ImageController::class, 'delete'])->middleware('auth', 'role:deanery');
    Route::add(['GET'], '/image/set-main/{id}', [ImageController::class, 'setMain'])->middleware('auth', 'role:deanery');

    // Управление пользователями (только для администратора)
    Route::add('GET', '/users', [UserController::class, 'index'])->middleware('auth', 'admin');
    Route::add(['GET', 'POST'], '/users/create', [UserController::class, 'createForm'])->middleware('auth', 'admin');
    Route::add('POST', '/users/store', [UserController::class, 'store'])->middleware('auth', 'admin');
    Route::add('GET', '/users/delete/{id}', [UserController::class, 'delete'])->middleware('auth', 'admin');

})->middleware('auth');