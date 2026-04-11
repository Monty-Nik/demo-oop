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
        'number' => \Validators\NumberValidator::class,
        'positive' => \Validators\PositiveValidator::class,
        'maxLength' => \Validators\MaxLengthValidator::class,
        'file' => \Validators\FileValidator::class,
        'image' => \Validators\ImageValidator::class,
    ]
];