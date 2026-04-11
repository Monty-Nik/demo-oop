<?php
return [
    //Класс аутентификации
    'auth' => \Src\Auth\Auth::class,
    //Клас пользователя
    'identity' => \Model\User::class,

    //Классы для middleware
    'routeMiddleware' => [
        'auth' => \Middlewares\AuthMiddleware::class,
        'admin' => \Middlewares\AdminMiddleware::class,
        'role' => \Middlewares\RoleMiddleware::class,
    ],
    //Глобальные middleware
    'routeAppMiddleware' => [
        'csrf' => \Middlewares\CSRFMiddleware::class,
        'trim' => \Middlewares\TrimMiddleware::class,
        'specialChars' => \Middlewares\SpecialCharsMiddleware::class,
    ],
    //Валидаторы
    'validators' => [
        'required' => \Validators\RequireValidator::class,
        'unique' => \Validators\UniqueValidator::class,
        'number' => \Src\Validators\NumberValidator::class,
        'positive' => \Src\Validators\PositiveValidator::class,
        'maxLength' => \Src\Validators\MaxLengthValidator::class,
        'file' => \Src\Validators\FileValidator::class,
        'image' => \Src\Validators\ImageValidator::class,
    ],
];