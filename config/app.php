<?php
// В XAMPP проект по умолчанию открывается как /shop-admin-user.
// Для размещения в корне домена задайте APP_BASE_URL пустой строкой.
$configuredBaseUrl = getenv('APP_BASE_URL');
$baseUrl = $configuredBaseUrl === false ? '/shop-admin-user' : trim($configuredBaseUrl);
define('BASE_URL', rtrim($baseUrl, '/'));

define('APP_NAME', 'NOOK — Умный дом');
