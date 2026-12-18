<!doctype html>
<html lang="ru">
<head>
   <meta charset="UTF-8">
   <meta name="viewport"
         content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
   <meta http-equiv="X-UA-Compatible" content="ie=edge">
   <title>Деканат</title>
</head>
<body>
<header>
   <nav>
      <a href="<?= app()->route->getUrl('/hello') ?>">Главная</a>
      <?php
      if (!app()->auth::check()):
          ?>
          <a href="<?= app()->route->getUrl('/login') ?>">Вход</a>
      <?php
      else:
          if (app()->auth::user()->role === 'admin'):
              ?>
              <a href="<?= app()->route->getUrl('/users') ?>">Пользователи</a>
              <a href="<?= app()->route->getUrl('/signup') ?>">Добавить сотрудника</a>
          <?php
          else:
              ?>
              <a href="<?= app()->route->getUrl('/students') ?>">Студенты</a>
              <a href="<?= app()->route->getUrl('/groups') ?>">Группы</a>
              <a href="<?= app()->route->getUrl('/disciplines') ?>">Дисциплины</a>
              <a href="<?= app()->route->getUrl('/group-disciplines') ?>">Дисциплины группы</a>
              <a href="<?= app()->route->getUrl('/performance') ?>">Успеваемость</a>
          <?php
          endif;
          ?>
          <a href="<?= app()->route->getUrl('/logout') ?>">Выход (<?= app()->auth::user()->name ?>)</a>
      <?php
      endif;
      ?>
   </nav>
</header>
<main>
   <?= $content ?? '' ?>
</main>

</body>
</html>
