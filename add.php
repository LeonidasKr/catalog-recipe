<?php
require_once 'config.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        die('CSRF token mismatch');
    }

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $cooking_time = (int)($_POST['cooking_time'] ?? 0);
    if ($time < 0) {
    $time = 0; // либо можно показать ошибку
}
    $ingredients = trim($_POST['ingredients'] ?? '');

    if ($title === '') {
        $errors[] = 'Название обязательно.';
    } elseif (mb_strlen($title) > 255) {
        $errors[] = 'Название не должно быть длиннее 255 символов.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO recipes (title, description, cooking_time, ingredients) VALUES (:title, :description, :cooking_time, :ingredients)');
        $stmt->execute([
            ':title'=>$title,
            ':description'=>$description,
            ':cooking_time'=>$cooking_time,
            ':ingredients'=>$ingredients
        ]);
        header('Location: index.php'); exit;
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Добавить рецепт</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
  <h1 class="h4 mb-3">Добавить рецепт</h1>

  <?php if ($errors): ?>
    <div class="alert alert-danger">
      <ul class="mb-0">
        <?php foreach ($errors as $e): ?>
          <li><?=htmlspecialchars($e)?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post">
    <input type="hidden" name="csrf_token" value="<?=$_SESSION['csrf_token']?>">
    <div class="mb-3">
      <label class="form-label">Название</label>
      <input type="text" name="title" class="form-control" value="<?=htmlspecialchars($_POST['title'] ?? '')?>" required maxlength="255">
    </div>
    <div class="mb-3">
      <label class="form-label">Описание</label>
      <textarea name="description" class="form-control" rows="5"><?=htmlspecialchars($_POST['description'] ?? '')?></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Время готовки (мин)</label>
      <input type="number" name="cooking_time" min="0" class="form-control" value="<?=htmlspecialchars($_POST['cooking_time'] ?? '')?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Ингредиенты</label>
      <textarea name="ingredients" class="form-control" rows="3"><?=htmlspecialchars($_POST['ingredients'] ?? '')?></textarea>
    </div>
    <button class="btn btn-primary">Добавить</button>
    <a href="index.php" class="btn btn-secondary">Отмена</a>
  </form>
</div>
</body>
</html>