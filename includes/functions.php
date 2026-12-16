<?php
function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

function isLoggedIn(): bool
{
    return isset($_SESSION['user']);
}

function isAdmin(): bool
{
    return isLoggedIn() && ($_SESSION['user']['role'] ?? '') === 'admin';
}

function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlash('Сначала войдите в аккаунт.', 'warning');
        header('Location: ' . url('login.php'));
        exit;
    }
}

function requireAdmin(): void
{
    if (!isAdmin()) {
        http_response_code(403);
        exit('Доступ запрещён. Эта страница доступна только администратору.');
    }
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Форма устарела. Обновите страницу и попробуйте ещё раз.');
    }
}

function setFlash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function getFlash(): ?array
{
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function formatPrice($price): string
{
    return number_format((float)$price, 2, ',', ' ') . ' ₽';
}

function shopCategories(): array
{
    return ['Освещение', 'Климат', 'Безопасность', 'Управление', 'Энергия'];
}

function categoryIcon(string $category): string
{
    return [
        'Освещение' => '✦',
        'Климат' => '☼',
        'Безопасность' => '◈',
        'Управление' => '⌘',
        'Энергия' => 'ϟ',
    ][$category] ?? '⌂';
}

function categoryClass(string $category): string
{
    return [
        'Освещение' => 'lighting',
        'Климат' => 'climate',
        'Безопасность' => 'security',
        'Управление' => 'control',
        'Энергия' => 'energy',
    ][$category] ?? 'control';
}


function productIcon(string $name, string $category = 'Управление'): string
{
    $icons = [
        'Умная LED-лампа RGB' => '✦',
        'Светодиодная лента RGB' => '〰',
        'Умный потолочный светильник' => '◉',
        'Датчик температуры и влажности' => '°',
        'Умный увлажнитель воздуха' => '≈',
        'Умный термостат' => '⊙',
        'Wi-Fi камера наблюдения' => '◉',
        'Датчик движения Wi-Fi' => '⌁',
        'Датчик открытия двери' => '▣',
        'Датчик протечки воды' => '≈',
        'Умная розетка Wi-Fi' => '⏻',
        'Центр управления умным домом' => '◎',
        'Беспроводной выключатель' => '⇄',
        'Мотор для умных штор' => '▤',
        'Реле контроля энергопотребления' => 'ϟ',
        'Умная колонка' => '♫',
    ];
    return $icons[$name] ?? categoryIcon($category);
}
