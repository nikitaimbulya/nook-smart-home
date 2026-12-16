<?php
require_once __DIR__ . '/includes/bootstrap.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(404); exit('Товар не найден.'); }
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) { http_response_code(404); exit('Товар не найден.'); }
$categoryName = $product['category'] ?? 'Управление';
$pageTitle = $product['name'];
require __DIR__ . '/includes/header.php';
?>
<div class="product-detail-shell"><a class="back-link" href="<?= e(url('index.php')) ?>">← Вернуться в каталог</a><div class="detail-layout"><div class="detail-image art-<?= e(categoryClass($categoryName)) ?>"><?php if (!empty($product['image'])): ?><img src="<?= e(url($product['image'])) ?>" alt="<?= e($product['name']) ?>"><?php else: ?><span class="detail-art-icon"><?= e(productIcon($product['name'], $categoryName)) ?></span><span class="product-art-label">NOOK / SMART HOME</span><?php endif; ?></div><div class="detail-info"><p class="eyebrow"><?= e($categoryName) ?> / УМНЫЙ ДОМ</p><h1><?= e($product['name']) ?></h1><p class="detail-description"><?= nl2br(e($product['description'])) ?></p><div class="detail-buy-row"><p class="detail-price"><?= e(formatPrice($product['price'])) ?></p><span class="stock <?= (int)$product['stock']>0?'in-stock':'out-stock' ?>"><?= (int)$product['stock']>0?'В наличии: '.(int)$product['stock']:'Нет в наличии' ?></span></div><form class="add-to-cart-form detail-add-form" method="post" action="<?= e(url('cart.php')) ?>" data-product-name="<?= e($product['name']) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>"><button class="button button-dark" type="submit" <?= (int)$product['stock']<1?'disabled':'' ?>>Добавить в корзину <span>＋</span></button></form><div class="detail-perks"><span>✧ Подходит для умного дома</span><span>◈ Управление комфортом каждый день</span></div></div></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
