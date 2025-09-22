<?php
require_once 'config.php';

$stmt = $pdo->query('SELECT * FROM recipes ORDER BY created_at DESC');
$recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="ru">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Каталог рецептов</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h1 class="h3">Каталог рецептов</h1>
      <a href="add.php" class="btn btn-primary">Добавить рецепт</a>
    </div>

    <table class="table table-striped table-bordered bg-white">
      <thead>
        <tr>
          <th>№</th>
          <th>Название</th>
          <th>Описание</th>
          <th>Время готовки (мин)</th>
          <th>Ингредиенты</th>
          <th>Проверено</th>
          <th>Создано</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($recipes as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['id']) ?></td>
            <td><?= htmlspecialchars($r['title']) ?></td>
            <td><?= nl2br(htmlspecialchars($r['description'])) ?></td>
            <td><?= htmlspecialchars($r['cooking_time']) ?></td>
            <td><?= nl2br(htmlspecialchars($r['ingredients'])) ?></td>
            <td><?= nl2br($r['verified'] == 1 ? 'выполнено' : 'невыполнено') ?></td>
            <td><?= htmlspecialchars($r['created_at']) ?></td>
            <td>
              <a href="edit.php?id=<?= urlencode($r['id']) ?>" class="btn btn-sm btn-outline-secondary">Редактировать</a>
              <form method="post" action="delete.php" style="display:inline;" onsubmit="return confirm('Удалить рецепт?');">
                <input type="hidden" name="id" value="<?= htmlspecialchars($r['id']) ?>">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <button type="submit" class="btn btn-sm btn-outline-danger">Удалить</button>
              </form>
              <form action="update_status.php" method="post" style="display:inline">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                <input type="hidden" name="status" value="<?= $r['verified'] ? 0 : 1 ?>">
                <button class="btn btn-warning btn-sm">
                  <?= $r['verified'] ? 'Снять проверку' : 'Проверить' ?>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

  </div>
</body>

</html>