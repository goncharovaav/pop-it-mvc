<?php

use Src\Route;

//Демонстрация работы с базой данных (пункт 2.1 методички)
Route::add('GET', '/go', [Controller\Site::class, 'index']);

//Главная страница доступна только вошедшему пользователю
Route::add('GET', '/hello', [Controller\Site::class, 'hello'])
   ->middleware('auth');

//Регистрация/добавление пользователя — только администратор
Route::add(['GET', 'POST'], '/signup', [Controller\Site::class, 'signup'])
   ->middleware('role:admin');
Route::add(['GET', 'POST'], '/login', [Controller\Site::class, 'login']);
Route::add('GET', '/logout', [Controller\Site::class, 'logout']);

//Индивидуальное задание «Деканат»
Route::add('GET', '/users', [Controller\Dean::class, 'users'])
   ->middleware('role:admin');
Route::add(['GET', 'POST'], '/students', [Controller\Dean::class, 'students'])
   ->middleware('role:employee');
Route::add(['GET', 'POST'], '/groups', [Controller\Dean::class, 'groups'])
   ->middleware('role:employee');
Route::add(['GET', 'POST'], '/disciplines', [Controller\Dean::class, 'disciplines'])
   ->middleware('role:employee');
Route::add(['GET', 'POST'], '/group-disciplines', [Controller\Dean::class, 'groupDisciplines'])
   ->middleware('role:employee');
Route::add(['GET', 'POST'], '/performance', [Controller\Dean::class, 'performance'])
   ->middleware('role:employee');
