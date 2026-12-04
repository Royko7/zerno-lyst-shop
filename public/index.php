<?php
// Тимчасова заглушка: перевірка, що dev-сервер працює.
// Замінить frontend-сесія на справжню головну сторінку.
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <title>Зерно &amp; Лист — dev</title>
</head>
<body>
  <h1>Зерно &amp; Лист</h1>
  <p>PHP <?= htmlspecialchars(PHP_VERSION) ?> працює. <?= date('Y-m-d H:i') ?></p>
</body>
</html>
