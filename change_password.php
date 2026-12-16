<?php
require_once __DIR__ . '/includes/bootstrap.php';
requireLogin();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $repeat = $_POST['repeat_password'] ?? '';

    $stmt = $pdo->prepare('SELECT password FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user']['id']]);
    $row = $stmt->fetch();

    if (!$row || !password_verify($current, $row['password'])) {
        $error = 'Текущий пароль указан неверно.';
    } elseif (strlen($new) < 8) {
        $error = 'Новый пароль должен содержать минимум 8 символов.';
    } elseif ($new !== $repeat) {
        $error = 'Новые пароли не совпадают.';
    } else {
        $update = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
        $update->execute([password_hash($new, PASSWORD_DEFAULT), $_SESSION['user']['id']]);
        setFlash('Пароль успешно изменён.');
        header('Location: ' . url(isAdmin() ? 'admin/index.php' : 'index.php'));
        exit;
    }
}
$pageTitle = 'Смена пароля';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
    <p class="eyebrow">БЕЗОПАСНОСТЬ АККАУНТА</p>
    <h1>Сменить пароль</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Текущий пароль<input type="password" name="current_password" required autocomplete="current-password"></label>
        <label>Новый пароль<input type="password" name="new_password" required minlength="8" autocomplete="new-password"></label>
        <label>Повторите новый пароль<input type="password" name="repeat_password" required minlength="8" autocomplete="new-password"></label>
        <button class="button" type="submit">Сохранить новый пароль</button>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
