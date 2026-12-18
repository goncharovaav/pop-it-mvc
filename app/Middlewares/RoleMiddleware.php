<?php

namespace Middlewares;

use Src\Auth\Auth;
use Src\Request;

class RoleMiddleware
{
   //Посредник вида role:admin или role:employee
   public function handle(Request $request, ?string $role = null)
   {
       if (!Auth::check() || Auth::user()->role !== $role) {
           app()->route->redirect('/hello');
       }
   }
}
