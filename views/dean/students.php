<?php $csrf = app()->auth::generateCSRF(); ?>
<h2>Студенты</h2>
<h3><?= $message ?? '' ?></h3>
<table border="1" cellpadding="5">
   <tr><th>id</th><th>Фамилия</th><th>Имя</th><th>Отчество</th><th>Пол</th><th>Дата рождения</th><th>Адрес</th><th>Группа</th><th>Действие</th></tr>
   <?php foreach ($students as $student): ?>
      <tr>
         <td><?= $student->id ?></td>
         <td><?= $student->last_name ?></td>
         <td><?= $student->first_name ?></td>
         <td><?= $student->middle_name ?? '' ?></td>
         <td><?= $student->gender ?? '' ?></td>
         <td><?= $student->birth_date ?? '' ?></td>
         <td><?= $student->address ?? '' ?></td>
         <td><?= $student->group->name ?? '' ?></td>
         <td>
            <form method="post" style="display:inline">
               <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
               <input type="hidden" name="action" value="delete">
               <input type="hidden" name="id" value="<?= $student->id ?>">
               <button>Удалить</button>
            </form>
         </td>
      </tr>
   <?php endforeach; ?>
</table>

<h3>Добавить студента</h3>
<form method="post">
   <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
   <input type="hidden" name="action" value="add">
   <label>Фамилия <input type="text" name="last_name" required></label>
   <label>Имя <input type="text" name="first_name" required></label>
   <label>Отчество <input type="text" name="middle_name"></label>
   <label>Пол <input type="text" name="gender"></label>
   <label>Дата рождения <input type="date" name="birth_date"></label>
   <label>Адрес <input type="text" name="address"></label>
   <label>Группа
      <select name="group_id" required>
         <?php foreach ($groups as $group): ?>
            <option value="<?= $group->id ?>"><?= $group->name ?></option>
         <?php endforeach; ?>
      </select>
   </label>
   <button>Добавить</button>
</form>

<h3>Изменить студента</h3>
<form method="post">
   <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
   <input type="hidden" name="action" value="edit">
   <label>id <input type="number" name="id" required></label>
   <label>Фамилия <input type="text" name="last_name"></label>
   <label>Имя <input type="text" name="first_name"></label>
   <label>Отчество <input type="text" name="middle_name"></label>
   <label>Пол <input type="text" name="gender"></label>
   <label>Дата рождения <input type="date" name="birth_date"></label>
   <label>Адрес <input type="text" name="address"></label>
   <label>Группа
      <select name="group_id">
         <?php foreach ($groups as $group): ?>
            <option value="<?= $group->id ?>"><?= $group->name ?></option>
         <?php endforeach; ?>
      </select>
   </label>
   <button>Изменить</button>
</form>
