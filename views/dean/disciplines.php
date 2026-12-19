<?php $csrf = app()->auth::generateCSRF(); ?>
<h2>Дисциплины</h2>
<h3><?= $message ?? '' ?></h3>
<form method="get">
   <label>Поиск по названию <input type="text" name="search" value="<?= $search ?? '' ?>"></label>
   <button>Найти</button>
</form>
<table border="1" cellpadding="5">
   <tr><th>id</th><th>Название</th><th>Действие</th></tr>
   <?php foreach ($disciplines as $discipline): ?>
      <tr>
         <td><?= $discipline->id ?></td>
         <td><?= $discipline->name ?></td>
         <td>
            <form method="post" style="display:inline">
               <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
               <input type="hidden" name="action" value="delete">
               <input type="hidden" name="id" value="<?= $discipline->id ?>">
               <button>Удалить</button>
            </form>
         </td>
      </tr>
   <?php endforeach; ?>
</table>

<h3>Добавить дисциплину</h3>
<form method="post">
   <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
   <input type="hidden" name="action" value="add">
   <label>Название <input type="text" name="name" required></label>
   <button>Добавить</button>
</form>

<h3>Изменить дисциплину</h3>
<form method="post">
   <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
   <input type="hidden" name="action" value="edit">
   <label>id <input type="number" name="id" required></label>
   <label>Название <input type="text" name="name" required></label>
   <button>Изменить</button>
</form>
