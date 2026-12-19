<?php $csrf = app()->auth::generateCSRF(); ?>
<h2>Успеваемость</h2>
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
   <label>Дисциплина
      <select name="group_discipline_id">
         <option value="">Все</option>
         <?php foreach ($groupDisciplines as $gd): ?>
            <option value="<?= $gd->id ?>" <?= $gd->id == $group_discipline_id ? 'selected' : '' ?>>
               <?= ($gd->group->name ?? '') . ' — ' . ($gd->discipline->name ?? '') ?>
            </option>
         <?php endforeach; ?>
      </select>
   </label>
   <label>Студент
      <select name="student_id">
         <option value="">Все</option>
         <?php foreach ($students as $student): ?>
            <option value="<?= $student->id ?>" <?= $student->id == $student_id ? 'selected' : '' ?>>
               <?= $student->last_name . ' ' . $student->first_name ?>
            </option>
         <?php endforeach; ?>
      </select>
   </label>
   <button>Показать</button>
</form>

<table border="1" cellpadding="5">
   <tr><th>id</th><th>Студент</th><th>Группа-дисциплина</th><th>Часы</th><th>Контроль</th><th>Оценка</th><th>Дата</th><th>Действие</th></tr>
   <?php foreach ($items as $item): ?>
      <tr>
         <td><?= $item->id ?></td>
         <td><?= $item->student->last_name . ' ' . $item->student->first_name ?></td>
         <td>
            <?= $item->groupDiscipline->group->name ?? '' ?> /
            <?= $item->groupDiscipline->discipline->name ?? '' ?>
         </td>
         <td><?= $item->groupDiscipline->total_hours ?? '' ?></td>
         <td><?= $item->groupDiscipline->control_type ?? '' ?></td>
         <td><?= $item->grade ?></td>
         <td><?= $item->date ?></td>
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

<h3>Поставить оценку</h3>
<form method="post">
   <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
   <input type="hidden" name="action" value="add">
   <label>Студент
      <select name="student_id" required>
         <?php foreach ($students as $student): ?>
            <option value="<?= $student->id ?>">
               <?= $student->last_name . ' ' . $student->first_name ?>
            </option>
         <?php endforeach; ?>
      </select>
   </label>
   <label>Дисциплина группы
      <select name="group_discipline_id" required>
         <?php foreach ($groupDisciplines as $gd): ?>
            <option value="<?= $gd->id ?>">
               <?= ($gd->group->name ?? '') . ' — ' . ($gd->discipline->name ?? '') ?>
            </option>
         <?php endforeach; ?>
      </select>
   </label>
   <label>Оценка <input type="number" name="grade" min="2" max="5" required></label>
   <label>Дата <input type="date" name="date" required></label>
   <button>Добавить</button>
</form>
