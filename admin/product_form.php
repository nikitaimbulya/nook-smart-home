<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$isEdit = $id > 0;
$product = ['name' => '', 'category' => 'Управление', 'description' => '', 'price' => '', 'stock' => '0', 'image' => ''];

if ($isEdit) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if (!$found) {
        http_response_code(404);
        exit('Товар не найден.');
    }
    $product = $found;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = trim($_POST['category'] ?? 'Управление');
    if (!in_array($category, shopCategories(), true)) { $category = 'Управление'; }
    $price = str_replace(',', '.', trim($_POST['price'] ?? ''));
    $stock = filter_var($_POST['stock'] ?? null, FILTER_VALIDATE_INT);

    $product['name'] = $name;
    $product['description'] = $description;
    $product['category'] = $category;
    $product['price'] = $price;
    $product['stock'] = $_POST['stock'] ?? '0';

    if ($name === '' || mb_strlen($name) > 150) {
        $error = 'Укажите название товара (до 150 символов).';
    } elseif (!is_numeric($price) || (float)$price < 0 || (float)$price > 999999999) {
        $error = 'Укажите корректную цену.';
    } elseif ($stock === false || $stock < 0) {
        $error = 'Количество должно быть целым числом не меньше нуля.';
    }

    $newImagePath = null;
    if (!$error && isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $error = 'Не удалось загрузить изображение. Попробуйте ещё раз.';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $error = 'Изображение должно быть не больше 5 МБ.';
        } else {
            $tmp = $_FILES['image']['tmp_name'];
            $imageInfo = @getimagesize($tmp);
            $mime = $imageInfo['mime'] ?? '';
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
            if (!$imageInfo || !isset($allowed[$mime])) {
                $error = 'Разрешены только изображения JPG, PNG, WEBP или GIF.';
            } else {
                $fileName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                $destination = __DIR__ . '/../uploads/' . $fileName;
                if (!move_uploaded_file($tmp, $destination)) {
                    $error = 'Не удалось сохранить файл. Проверьте права на папку uploads.';
                } else {
                    $newImagePath = 'uploads/' . $fileName;
                }
            }
        }
    }

    if (!$error) {
        $imagePath = $newImagePath ?? $product['image'];
        if ($isEdit) {
            $update = $pdo->prepare('UPDATE products SET name = ?, category = ?, description = ?, price = ?, stock = ?, image = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?');
            $update->execute([$name, $category, $description, $price, $stock, $imagePath, $id]);
        } else {
            $insert = $pdo->prepare('INSERT INTO products (name, category, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)');
            $insert->execute([$name, $category, $description, $price, $stock, $imagePath]);
        }

        if ($newImagePath && !empty($product['image']) && str_starts_with($product['image'], 'uploads/')) {
            $oldFile = __DIR__ . '/../' . $product['image'];
            if (is_file($oldFile)) {
                @unlink($oldFile);
            }
        }

        setFlash($isEdit ? 'Карточка товара обновлена.' : 'Товар добавлен.');
        header('Location: ' . url('admin/index.php'));
        exit;
    }
}

$pageTitle = $isEdit ? 'Редактирование товара' : 'Добавление товара';
require __DIR__ . '/../includes/header.php';
?>
<div class="form-page-heading">
    <a class="back-link" href="<?= e(url('admin/index.php')) ?>">← Назад в админ-панель</a>
    <h1><?= $isEdit ? 'Редактировать карточку товара' : 'Добавить товар' ?></h1>
    <p class="muted">Заполните поля и сохраните. Данные появятся в пользовательском каталоге.</p>
</div>
<div class="admin-form-card">
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Название товара<input type="text" name="name" value="<?= e($product['name']) ?>" maxlength="150" required></label>
        <label>Категория<select name="category" required><?php foreach (shopCategories() as $cat): ?><option value="<?= e($cat) ?>" <?= ($product['category'] ?? 'Управление') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option><?php endforeach; ?></select></label>
        <label>Описание<textarea name="description" rows="6"><?= e($product['description']) ?></textarea></label>
        <div class="form-row">
            <label>Цена, ₽<input type="number" name="price" value="<?= e((string)$product['price']) ?>" min="0" max="999999999" step="0.01" required></label>
            <label>Количество на складе<input type="number" name="stock" value="<?= e((string)$product['stock']) ?>" min="0" step="1" required></label>
        </div>
        <label>Фотография товара <span class="muted">(JPG, PNG, WEBP или GIF, до 5 МБ)</span><input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif"></label>
        <?php if (!empty($product['image'])): ?>
            <div class="current-image"><span>Текущее изображение:</span><img src="<?= e(url($product['image'])) ?>" alt="Текущее фото товара"></div>
        <?php endif; ?>
        <div class="form-actions">
            <button class="button" type="submit">Сохранить</button>
            <a class="button button-light" href="<?= e(url('admin/index.php')) ?>">Отмена</a>
        </div>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
