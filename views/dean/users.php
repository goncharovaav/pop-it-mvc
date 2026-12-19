<h2>Сотрудники деканата</h2>
<h3><?= $message ?? '' ?></h3>
<table border="1" cellpadding="5">
   <tr><th>id</th><th>Имя</th><th>Логин</th><th>Роль</th></tr>
   <?php foreach ($users as $user): ?>
      <tr>
         <td><?= $user->id ?></td>
         <td><?= $user->name ?></td>
         <td><?= $user->login ?></td>
         <td><?= $user->role ?></td>
      </tr>
   <?php endforeach; ?>
</table>
<p><a href="<?= app()->route->getUrl('/signup') ?>">Добавить сотрудника</a></p>
