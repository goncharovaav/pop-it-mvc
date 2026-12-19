<?php
return [
   //Класс аутентификации
   'auth' => \Src\Auth\Auth::class,
   //Клас пользователя
   'identity' => \Model\User::class,
   //Классы для middleware
   'routeMiddleware' => [
       'auth' => \Middlewares\AuthMiddleware::class,
       'role' => \Middlewares\RoleMiddleware::class,
   ],
   'validators' => [
       'required' => \Validators\RequireValidator::class,
       'unique' => \Validators\UniqueValidator::class,
       'numeric' => \Validators\NumberValidator::class,
       'range' => \Validators\RangeValidator::class,
       'date' => \Validators\DateValidator::class,
       'image' => \Validators\ImageValidator::class,
   ],
   'routeAppMiddleware' => [
       'csrf' => \Middlewares\CSRFMiddleware::class,
       'trim' => \Middlewares\TrimMiddleware::class,
       'specialChars' => \Middlewares\SpecialCharsMiddleware::class,
   ],
];
