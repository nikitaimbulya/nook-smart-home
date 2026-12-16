<?php
require_once __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Умный дом';
$search = trim($_GET['q'] ?? '');
$min = trim($_GET['min'] ?? '');
$max = trim($_GET['max'] ?? '');
$availability = $_GET['availability'] ?? '';
$category = trim($_GET['category'] ?? '');
$sort = $_GET['sort'] ?? 'new';
$where = [];
$params = [];
if ($search !== '') {
    $searchOperator = ($dbDriver ?? 'mysql') === 'pgsql' ? 'ILIKE' : 'LIKE';
    $where[] = "(name {$searchOperator} ? OR description {$searchOperator} ?)";
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}
if ($min !== '' && is_numeric($min)) { $where[] = 'price >= ?'; $params[] = (float)$min; }
if ($max !== '' && is_numeric($max)) { $where[] = 'price <= ?'; $params[] = (float)$max; }
if (in_array($category, shopCategories(), true)) { $where[] = 'category = ?'; $params[] = $category; }
if ($availability === 'yes') $where[] = 'stock > 0';
elseif ($availability === 'no') $where[] = 'stock = 0';
$order = ['cheap'=>'price ASC','expensive'=>'price DESC','name'=>'name ASC','new'=>'created_at DESC, id DESC'][$sort] ?? 'created_at DESC, id DESC';
$sql = 'SELECT id, name, category, description, price, image, stock FROM products' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY ' . $order;
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
$categories = shopCategories();
require __DIR__ . '/includes/header.php';
?>
<section class="hero hero-home">
    <div class="hero-copy">
        <p class="eyebrow"><span class="eyebrow-dot"></span> ПРОСТРАНСТВО УМНОГО ДОМА</p>
        <h1>Комфорт начинается<br><span>с простых вещей.</span></h1>
        <p class="hero-description">Технологии для света, климата и безопасности — собери дом, который заботится о тебе.</p>
        <div class="hero-actions"><a class="button button-dark" href="#catalog">Исследовать каталог <span>↘</span></a><span class="hero-note">Подборка устройств для каждого дня</span></div>
        <div class="hero-stats"><div><strong>15+</strong><span>умных решений</span></div><i></i><div><strong>5</strong><span>категорий</span></div><i></i><div><strong>24/7</strong><span>уют и контроль</span></div></div>
    </div>
    <div class="hero-device" aria-hidden="true">
        <div class="device-top"><span>МОЙ ДОМ</span><span class="device-status"><i></i> всё работает</span></div>
        <div class="device-date"><strong>09:41</strong><span>ПЯТНИЦА, 11 ДЕКАБРЯ</span></div>
        <div class="device-room"><div class="room-light"><span>✦</span></div><div><small>ГОСТИНАЯ</small><strong>23°</strong><span>Комфортная температура</span></div></div>
        <div class="device-controls"><div class="device-control"><span class="control-icon">☼</span><span>Освещение</span><b class="toggle-on"><i></i></b></div><div class="device-control"><span class="control-icon">♧</span><span>Климат</span><b class="toggle-on"><i></i></b></div><div class="device-control"><span class="control-icon">◈</span><span>Безопасность</span><b class="toggle-on"><i></i></b></div></div>
        <div class="device-bottom"><span>Устройства подключены</span><strong>●  8 активны</strong></div>
        <span class="device-orbit orbit-one"></span><span class="device-orbit orbit-two"></span>
    </div>
</section>
<section class="category-strip" id="categoryStrip" aria-label="Категории товаров">
    <a class="category-chip <?= $category===''?'active':'' ?>" href="<?= e(url('index.php')) ?>"><span>⌂</span> Все устройства</a>
    <?php foreach ($categories as $cat): ?>
        <a class="category-chip <?= $category===$cat?'active':'' ?>" href="<?= e(url('index.php?category=' . rawurlencode($cat))) ?>"><span><?= e(categoryIcon($cat)) ?></span><?= e($cat) ?></a>
    <?php endforeach; ?>
</section>
<section id="catalog" class="catalog-heading">
    <div><p class="eyebrow">ПОДБЕРИ СВОЁ</p><h2>Каталог устройств</h2><p class="muted">Продуманные мелочи для большого комфорта.</p></div>
    <div class="catalog-side-note"><span class="soft-dot"></span> Обновления каталога в реальном времени</div>
</section>
<form class="filter-panel" id="catalogFilters" method="get" action="<?= e(url('index.php')) ?>" autocomplete="off">
    <label class="search-field"><span>⌕</span><input type="search" name="q" value="<?= e($search) ?>" placeholder="Найти устройство..."></label>
    <label><span class="filter-label">Категория</span><select name="category"><option value="">Все категории</option><?php foreach ($categories as $cat): ?><option value="<?= e($cat) ?>" <?= $category===$cat?'selected':'' ?>><?= e($cat) ?></option><?php endforeach; ?></select></label>
    <label><span class="filter-label">Цена от</span><input type="number" min="0" step="0.01" name="min" value="<?= e($min) ?>" placeholder="0 ₽"></label>
    <label><span class="filter-label">Цена до</span><input type="number" min="0" step="0.01" name="max" value="<?= e($max) ?>" placeholder="Любая"></label>
    <label><span class="filter-label">Наличие</span><select name="availability"><option value="">Любое</option><option value="yes" <?= $availability==='yes'?'selected':'' ?>>В наличии</option><option value="no" <?= $availability==='no'?'selected':'' ?>>Нет в наличии</option></select></label>
    <label><span class="filter-label">Сортировка</span><select name="sort"><option value="new" <?= $sort==='new'?'selected':'' ?>>Сначала новые</option><option value="cheap" <?= $sort==='cheap'?'selected':'' ?>>Сначала дешевле</option><option value="expensive" <?= $sort==='expensive'?'selected':'' ?>>Сначала дороже</option><option value="name" <?= $sort==='name'?'selected':'' ?>>По названию</option></select></label>
    <div class="filter-buttons"><button class="button button-dark" type="submit">Найти</button><a class="reset-filter" href="<?= e(url('index.php')) ?>">Сбросить</a></div>
</form>
<div class="catalog-results" id="catalogResults" aria-live="polite" aria-busy="false">
<div class="results-row"><p class="results-count">Найдено устройств: <strong><?= count($products) ?></strong></p><span>КАТАЛОГ NOOK / 2026</span></div>
<?php if (!$products): ?>
    <div class="empty-state"><span class="empty-icon">⌕</span><h2>Ничего не нашлось</h2><p>Попробуй изменить фильтры или сбросить поиск.</p><a class="button button-dark" href="<?= e(url('index.php')) ?>">Показать все товары</a></div>
<?php else: ?>
    <section class="product-grid">
        <?php foreach ($products as $index => $product): ?>
            <?php $categoryName = $product['category'] ?? 'Управление'; $artClass = categoryClass($categoryName); ?>
            <article class="product-card" style="--card-order:<?= (int)$index ?>">
                <a class="product-image <?= e('art-' . $artClass) ?>" href="<?= e(url('product.php?id=' . (int)$product['id'])) ?>" aria-label="Открыть <?= e($product['name']) ?>">
                    <?php if (!empty($product['image'])): ?><img src="<?= e(url($product['image'])) ?>" alt="<?= e($product['name']) ?>"><?php else: ?><span class="product-art-icon"><?= e(productIcon($product['name'], $categoryName)) ?></span><span class="product-art-label">NOOK / SMART HOME</span><?php endif; ?>
                    <span class="image-glow"></span><span class="product-category-tag"><?= e($categoryName) ?></span>
                </a>
                <div class="product-info">
                    <div class="product-title-row"><h3><a href="<?= e(url('product.php?id=' . (int)$product['id'])) ?>"><?= e($product['name']) ?></a></h3><span class="product-mark">↗</span></div>
                    <p class="product-description"><?= e($product['description']) ?></p>
                    <div class="product-bottom"><strong class="price"><?= e(formatPrice($product['price'])) ?></strong><span class="stock <?= (int)$product['stock']>0?'in-stock':'out-stock' ?>"><?= (int)$product['stock']>0?'В наличии':'Нет в наличии' ?></span></div>
                    <div class="card-actions"><a class="details-link" href="<?= e(url('product.php?id=' . (int)$product['id'])) ?>" aria-haspopup="dialog">Подробнее <span>→</span></a><form class="add-to-cart-form" method="post" action="<?= e(url('cart.php')) ?>" data-product-name="<?= e($product['name']) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>"><button class="add-button" type="submit" <?= (int)$product['stock']<1?'disabled':'' ?> aria-label="Добавить <?= e($product['name']) ?> в корзину">
                            <span class="add-button-icon" aria-hidden="true"><span class="add-icon-plus">＋</span><span class="add-icon-check">✓</span></span>
                            <span class="add-button-label" aria-hidden="true">Добавлено</span>
                        </button></form></div>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
</div><!-- /#catalogResults -->
<section class="bottom-promo"><div class="promo-icon">✧</div><div><p class="eyebrow">МАЛЕНЬКИЕ ШАГИ К БОЛЬШОМУ КОМФОРТУ</p><h2>Пусть дом подстраивается под тебя.</h2><p>Выбирай устройства, сочетай их и создавай своё пространство.</p></div><span class="promo-deco">⌂</span></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
