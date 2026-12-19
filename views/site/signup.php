<h2>Регистрация нового пользователя</h2>
<pre><?= $message ?? ''; ?></pre>
<form method="post">
   <input name="csrf_token" type="hidden" value="<?= app()->auth::generateCSRF() ?>"/>
   <label>Имя <input type="text" name="name"></label>
   <label>Логин <input type="text" name="login"></label>
   <label>Пароль <input type="password" name="password"></label>
   <label>Роль
      <select name="role">
         <option value="employee">Сотрудник деканата</option>
         <option value="admin">Администратор</option>
      </select>
   </label>
   <button>Зарегистрироваться</button>
</form>
