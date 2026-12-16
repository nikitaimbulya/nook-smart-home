<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Метод не поддерживается.');
}
verifyCsrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    setFlash('Некорректный товар.', 'error');
    header('Location: ' . url('admin/index.php'));
    exit;
}
$stmt = $pdo->prepare('SELECT image FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if ($product) {
    $delete = $pdo->prepare('DELETE FROM products WHERE id = ?');
    $delete->execute([$id]);
    if (!empty($product['image']) && str_starts_with($product['image'], 'uploads/')) {
        $file = __DIR__ . '/../' . $product['image'];
        if (is_file($file)) {
            @unlink($file);
        }
    }
    setFlash('Товар удалён.');
} else {
    setFlash('Товар уже отсутствует.', 'warning');
}
header('Location: ' . url('admin/index.php'));
exit;
