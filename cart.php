<?php
require_once __DIR__ . '/includes/bootstrap.php';
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isAjax = ($_POST['ajax'] ?? '') === '1';
    verifyCsrf();
    $action = $_POST['action'] ?? 'add';
    $id = filter_var($_POST['product_id'] ?? 0, FILTER_VALIDATE_INT);
    $message = 'Готово.';
    $success = true;

    if ($action === 'clear') {
        $_SESSION['cart'] = [];
        $message = 'Корзина очищена.';
    } elseif ($id && $id > 0) {
        $stmt = $pdo->prepare('SELECT id, name, stock FROM products WHERE id = ?');
        $stmt->execute([$id]);
        $p = $stmt->fetch();
        if (!$p) { $message = 'Товар не найден.'; $success = false; }
        elseif ($action === 'remove') {
            unset($_SESSION['cart'][$id]);
            $message = 'Товар удалён из корзины.';
        } elseif ($action === 'update') {
            $qty = max(1, (int)($_POST['quantity'] ?? 1));
            if ((int)$p['stock'] < 1) { unset($_SESSION['cart'][$id]); $message = 'Товара больше нет в наличии.'; }
            else { $_SESSION['cart'][$id] = min($qty, (int)$p['stock']); $message = 'Количество обновлено.'; }
        } else {
            if ((int)$p['stock'] < 1) { $message = 'Товара нет в наличии.'; $success = false; }
            elseif ((int)($_SESSION['cart'][$id] ?? 0) >= (int)$p['stock']) { $message = 'Достигнуто максимальное количество товара.'; $success = false; }
            else { $_SESSION['cart'][$id] = (int)($_SESSION['cart'][$id] ?? 0) + 1; $message = 'Добавлено в корзину.'; }
        }
    } else {
        $message = 'Некорректный товар.';
        $success = false;
    }

    if ($isAjax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'count' => array_sum($_SESSION['cart']),
            'productId' => (int)($id ?: 0),
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
    setFlash($message, $success ? 'success' : 'warning');
    header('Location: ' . url('cart.php'));
    exit;
}

$cart = $_SESSION['cart'];
$items = [];
$total = 0;
if ($cart) {
    $ids = array_map('intval', array_keys($cart));
    $marks = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id,name,category,price,image,stock FROM products WHERE id IN ($marks)");
    $stmt->execute($ids);
    $items = $stmt->fetchAll();
}
foreach ($items as &$item) {
    $item['quantity'] = min((int)$cart[$item['id']], (int)$item['stock']);
    $item['sum'] = $item['quantity'] * (float)$item['price'];
    $total += $item['sum'];
}
unset($item);
$pageTitle = 'Корзина';
require __DIR__ . '/includes/header.php';
?>
<section class="page-intro"><p class="eyebrow">ВАШ СПИСОК ПОКУПОК</p><h1>Корзина</h1><p class="muted">Всё, что нужно для твоего умного дома.</p></section>
<?php if (!$items): ?>
    <div class="empty-state cart-empty"><span class="empty-icon">⌑</span><h2>Корзина пока пустая</h2><p>Добавь пару умных устройств — они появятся здесь.</p><a class="button button-dark" href="<?= e(url('index.php')) ?>">Вернуться в каталог</a></div>
<?php else: ?>
    <div class="cart-layout"><section class="cart-items">
    <?php foreach ($items as $item): ?>
        <article class="cart-item"><div class="cart-thumb art-<?= e(categoryClass($item['category'] ?? 'Управление')) ?>"><?php if (!empty($item['image'])): ?><img src="<?= e(url($item['image'])) ?>" alt=""><?php else: ?><span><?= e(productIcon($item['name'], $item['category'] ?? 'Управление')) ?></span><?php endif; ?></div><div class="cart-item-info"><span class="cart-category"><?= e($item['category'] ?? 'Управление') ?></span><h3><?= e($item['name']) ?></h3><span class="muted"><?= e(formatPrice($item['price'])) ?> за шт.</span><form class="cart-controls" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="product_id" value="<?= (int)$item['id'] ?>"><input type="number" name="quantity" min="1" max="<?= max(1, (int)$item['stock']) ?>" value="<?= (int)$item['quantity'] ?>" aria-label="Количество"><button class="button button-small button-soft" name="action" value="update">Обновить</button><button class="remove-link" name="action" value="remove">Удалить</button></form></div><strong class="cart-line-total"><?= e(formatPrice($item['sum'])) ?></strong></article>
    <?php endforeach; ?>
    </section><aside class="cart-summary"><p class="eyebrow">ВАШ ЗАКАЗ</p><h2>Итого</h2><p><span>Устройств</span><strong><?= array_sum(array_column($items, 'quantity')) ?></strong></p><p class="cart-total"><span>К оплате</span><strong><?= e(formatPrice($total)) ?></strong></p><p class="summary-note">Это учебная корзина: оформление и онлайн-оплата пока не подключены.</p><a class="button button-dark button-full" href="<?= e(url('index.php')) ?>">Продолжить покупки <span>→</span></a><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><button class="clear-cart" name="action" value="clear">Очистить корзину</button></form></aside></div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
