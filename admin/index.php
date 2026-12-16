<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requireAdmin();
$pageTitle = 'Панель администратора';
$totalProducts = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalUsers = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$products = $pdo->query('SELECT id, name, category, price, stock, updated_at FROM products ORDER BY updated_at DESC, id DESC')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<div class="admin-heading">
    <div>
        <p class="eyebrow">УПРАВЛЕНИЕ САЙТОМ</p>
        <h1>Панель администратора</h1>
        <p class="muted">Изменения, сохранённые здесь, автоматически загружаются в каталог пользователя из MySQL.</p>
    </div>
    <a class="button" href="<?= e(url('admin/product_form.php')) ?>">＋ Добавить товар</a>
</div>
<div class="stats-grid">
    <div class="stat-card"><span>Товаров</span><strong><?= $totalProducts ?></strong></div>
    <div class="stat-card"><span>Пользователей</span><strong><?= $totalUsers ?></strong></div>
</div>
<section class="admin-section">
    <div class="section-heading"><h2>Карточки товаров</h2><span class="muted">Всего: <?= count($products) ?></span></div>
    <?php if (!$products): ?>
        <div class="empty-state">Товаров пока нет. Нажмите «Добавить товар».</div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th>ID</th><th>Название</th><th>Категория</th><th>Цена</th><th>Остаток</th><th>Действия</th></tr></thead>
                <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= (int)$product['id'] ?></td>
                        <td><strong><?= e($product['name']) ?></strong></td>
                        <td><?= e($product['category'] ?? 'Управление') ?></td>
                        <td><?= e(formatPrice($product['price'])) ?></td>
                        <td><?= (int)$product['stock'] ?></td>
                        <td class="actions">
                            <a class="button button-small button-light" href="<?= e(url('admin/product_form.php?id=' . (int)$product['id'])) ?>">Изменить</a>
                            <form method="post" action="<?= e(url('admin/delete_product.php')) ?>" onsubmit="return confirm('Удалить этот товар?');">
                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                                <button class="button button-small button-danger" type="submit">Удалить</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
