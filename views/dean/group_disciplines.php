<?php $csrf = app()->auth::generateCSRF(); ?>
<h2>Дисциплины группы</h2>
<h3><?= $message ?? '' ?></h3>

<form method="get">
   <label>Группа
      <select name="group_id">
         <option value="">Все</option>
         <?php foreach ($groups as $group): ?>
            <option value="<?= $group->id ?>" <?= $group->id == $group_id ? 'selected' : '' ?>>
               <?= $group->name ?>
            </option>
         <?php endforeach; ?>
      </select>
   </label>
   <label>Курс <input type="number" name="course" value="<?= $course ?>"></label>
   <label>Семестр <input type="number" name="semester" value="<?= $semester ?>"></label>
   <button>Показать</button>
</form>

<table border="1" cellpadding="5">
   <tr><th>id</th><th>Группа</th><th>Дисциплина</th><th>Курс</th><th>Семестр</th><th>Часы</th><th>Контроль</th><th>Действие</th></tr>
   <?php foreach ($items as $item): ?>
      <tr>
         <td><?= $item->id ?></td>
         <td><?= $item->group->name ?? '' ?></td>
         <td><?= $item->discipline->name ?? '' ?></td>
         <td><?= $item->course ?></td>
         <td><?= $item->semester ?></td>
         <td><?= $item->total_hours ?></td>
         <td><?= $item->control_type ?></td>
         <td>
            <form method="post" style="display:inline">
               <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
               <input type="hidden" name="action" value="delete">
               <input type="hidden" name="id" value="<?= $item->id ?>">
               <button>Удалить</button>
            </form>
         </td>
      </tr>
   <?php endforeach; ?>
</table>

<h3>Прикрепить дисциплину к группе</h3>
<form method="post">
   <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
   <input type="hidden" name="action" value="add">
   <label>Группа
      <select name="group_id" required>
         <?php foreach ($groups as $group): ?>
            <option value="<?= $group->id ?>"><?= $group->name ?></option>
         <?php endforeach; ?>
      </select>
   </label>
   <label>Дисциплина
      <select name="discipline_id" required>
         <?php foreach ($disciplines as $discipline): ?>
            <option value="<?= $discipline->id ?>"><?= $discipline->name ?></option>
         <?php endforeach; ?>
      </select>
   </label>
   <label>Курс <input type="number" name="course" required></label>
   <label>Семестр <input type="number" name="semester" required></label>
   <label>Часы <input type="number" name="total_hours" required></label>
   <label>Вид контроля <input type="text" name="control_type" required></label>
   <button>Прикрепить</button>
</form>
