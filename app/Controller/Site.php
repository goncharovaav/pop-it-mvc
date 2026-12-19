<?php

namespace Controller;

use Model\Post;
use Model\User;
use Src\Auth\Auth;
use Src\Request;
use Src\Validator\Validator;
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
       if ($request->method === 'POST') {

           $validator = new Validator($request->all(), [
               'name' => ['required'],
               'login' => ['required', 'unique:users,login'],
               'password' => ['required']
           ], [
               'required' => 'Поле :field пусто',
               'unique' => 'Поле :field должно быть уникально'
           ]);

           if ($validator->fails()) {
               return new View('site.signup',
                   ['message' => json_encode($validator->errors(), JSON_UNESCAPED_UNICODE)]);
           }

           if (User::create($request->all())) {
               app()->route->redirect('/login');
           }
       }
       return new View('site.signup');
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
