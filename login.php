<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (isLoggedIn()) {
    header('Location: ' . url(isAdmin() ? 'admin/index.php' : 'index.php'));
    exit;
}
$error = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        unset($user['password']);
        $_SESSION['user'] = $user;
        setFlash('Вы успешно вошли в систему.');
        header('Location: ' . url($user['role'] === 'admin' ? 'admin/index.php' : 'index.php'));
        exit;
    }
    $error = 'Неверный email или пароль.';
}
$pageTitle = 'Вход';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
    <p class="eyebrow">ЛИЧНЫЙ КАБИНЕТ</p>
    <h1>Вход в аккаунт</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Email<input type="email" name="email" value="<?= e($email) ?>" required autocomplete="email"></label>
        <label>Пароль<input type="password" name="password" required autocomplete="current-password"></label>
        <button class="button" type="submit">Войти</button>
    </form>
    <p class="form-note">Нет аккаунта? <a href="<?= e(url('register.php')) ?>">Зарегистрироваться</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
