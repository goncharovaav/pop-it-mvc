<?php

namespace Controller;

use Model\Post;
use Model\User;
use Src\Auth\Auth;
use Src\Request;
use Src\View;

class Site
{
   public function index(Request $request): string
   {
       $posts = Post::all();
       return (new View())->render('site.post', ['posts' => $posts]);
   }

   public function hello(Request $request): string
   {
       return new View('site.hello', ['message' => 'hello working']);
   }

   public function signup(Request $request): string
   {
       if ($request->method === 'GET') {
           return new View('site.signup');
       }

       $data = $request->all();
       $errors = [];
       if (empty($data['name'])) {
           $errors[] = 'Укажите имя';
       }
       if (empty($data['login']) || mb_strlen($data['login']) < 3) {
           $errors[] = 'Логин должен быть не короче 3 символов';
       } elseif (User::where('login', $data['login'])->exists()) {
           $errors[] = 'Такой логин уже существует';
       }
       if (empty($data['password']) || mb_strlen($data['password']) < 4) {
           $errors[] = 'Пароль должен быть не короче 4 символов';
       }
       if ($errors) {
           return new View('site.signup', ['message' => implode('. ', $errors)]);
       }

       $data['role'] = $data['role'] ?? 'employee';
       if (User::create($data)) {
           app()->route->redirect('/users');
       }
       return new View('site.signup', ['message' => 'Не удалось добавить пользователя']);
   }

   public function login(Request $request): string
   {
       //Если просто обращение к странице, то отобразить форму
       if ($request->method === 'GET') {
           return new View('site.login');
       }
       $data = $request->all();
       if (empty($data['login']) || empty($data['password'])) {
           return new View('site.login', ['message' => 'Введите логин и пароль']);
       }
       //Если удалось аутентифицировать пользователя, то редирект
       if (Auth::attempt($data)) {
           app()->route->redirect('/hello');
       }
       //Если аутентификация не удалась, то сообщение об ошибке
       return new View('site.login', ['message' => 'Неправильные логин или пароль']);
   }

   public function logout(): void
   {
       Auth::logout();
       app()->route->redirect('/hello');
   }
}
