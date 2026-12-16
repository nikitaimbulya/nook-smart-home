<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (isLoggedIn()) {
    header('Location: ' . url('index.php'));
    exit;
}
$error = '';
$name = '';
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (mb_strlen($name) < 2) {
        $error = 'Имя должно содержать минимум 2 символа.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Введите корректный email.';
    } elseif (strlen($password) < 8) {
        $error = 'Пароль должен содержать минимум 8 символов.';
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'Пользователь с таким email уже существует.';
        } else {
            $insert = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, \'user\')');
            $insert->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            setFlash('Регистрация прошла успешно. Теперь войдите в аккаунт.');
            header('Location: ' . url('login.php'));
            exit;
        }
    }
}
$pageTitle = 'Регистрация';
require __DIR__ . '/includes/header.php';
?>
<div class="auth-card">
    <p class="eyebrow">НОВЫЙ ПОЛЬЗОВАТЕЛЬ</p>
    <h1>Регистрация</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form-stack">
        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
        <label>Имя<input type="text" name="name" value="<?= e($name) ?>" required minlength="2" maxlength="100"></label>
        <label>Email<input type="email" name="email" value="<?= e($email) ?>" required></label>
        <label>Пароль<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
        <button class="button" type="submit">Создать аккаунт</button>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
