CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(60) NOT NULL DEFAULT 'Управление',
    description TEXT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    image VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_products_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Администратора создайте безопасно после регистрации обычного пользователя.
-- Инструкция находится в README.md.

INSERT INTO products (name, category, description, price, stock) SELECT 'Умная LED-лампа RGB', 'Освещение', 'Регулируй яркость и оттенок света со смартфона. Сценарии для отдыха, работы и вечера.', 1290.00, 12 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Умная LED-лампа RGB');
INSERT INTO products (name, category, description, price, stock) SELECT 'Светодиодная лента RGB', 'Освещение', 'Мягкая декоративная подсветка для рабочего стола, ТВ-зоны и интерьера.', 1890.00, 18 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Светодиодная лента RGB');
INSERT INTO products (name, category, description, price, stock) SELECT 'Умный потолочный светильник', 'Освещение', 'Потолочный светильник с регулировкой температуры и яркости освещения.', 4590.00, 7 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Умный потолочный светильник');
INSERT INTO products (name, category, description, price, stock) SELECT 'Датчик температуры и влажности', 'Климат', 'Следит за микроклиматом в комнате и передаёт показания в приложение.', 1590.00, 15 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Датчик температуры и влажности');
INSERT INTO products (name, category, description, price, stock) SELECT 'Умный увлажнитель воздуха', 'Климат', 'Компактный увлажнитель с настройкой режимов и расписания работы.', 3990.00, 6 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Умный увлажнитель воздуха');
INSERT INTO products (name, category, description, price, stock) SELECT 'Умный термостат', 'Климат', 'Помогает поддерживать комфортную температуру и управлять отоплением.', 5290.00, 5 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Умный термостат');
INSERT INTO products (name, category, description, price, stock) SELECT 'Wi-Fi камера наблюдения', 'Безопасность', 'Домашняя камера с ночным режимом и просмотром изображения через приложение.', 3490.00, 9 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Wi-Fi камера наблюдения');
INSERT INTO products (name, category, description, price, stock) SELECT 'Датчик движения Wi-Fi', 'Безопасность', 'Фиксирует движение и помогает запускать автоматические сценарии.', 990.00, 20 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Датчик движения Wi-Fi');
INSERT INTO products (name, category, description, price, stock) SELECT 'Датчик открытия двери', 'Безопасность', 'Уведомляет об открытии двери или окна и работает в системе умного дома.', 1190.00, 14 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Датчик открытия двери');
INSERT INTO products (name, category, description, price, stock) SELECT 'Датчик протечки воды', 'Безопасность', 'Помогает вовремя заметить протечку в ванной, кухне или возле стиральной машины.', 1390.00, 11 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Датчик протечки воды');
INSERT INTO products (name, category, description, price, stock) SELECT 'Умная розетка Wi-Fi', 'Управление', 'Включай и выключай бытовые приборы удалённо, задавай расписание работы.', 1790.00, 8 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Умная розетка Wi-Fi');
INSERT INTO products (name, category, description, price, stock) SELECT 'Центр управления умным домом', 'Управление', 'Объединяет совместимые устройства и помогает управлять сценариями из одного места.', 6490.00, 4 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Центр управления умным домом');
INSERT INTO products (name, category, description, price, stock) SELECT 'Беспроводной выключатель', 'Управление', 'Удобная кнопка для запуска света и заранее настроенных сценариев.', 1490.00, 16 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Беспроводной выключатель');
INSERT INTO products (name, category, description, price, stock) SELECT 'Мотор для умных штор', 'Управление', 'Открывает и закрывает шторы по расписанию или команде из приложения.', 5790.00, 3 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Мотор для умных штор');
INSERT INTO products (name, category, description, price, stock) SELECT 'Реле контроля энергопотребления', 'Энергия', 'Показывает расход электроэнергии подключённого прибора и помогает контролировать затраты.', 2290.00, 10 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Реле контроля энергопотребления');
INSERT INTO products (name, category, description, price, stock) SELECT 'Умная колонка', 'Управление', 'Компактная колонка для голосового управления совместимыми устройствами.', 4990.00, 6 WHERE NOT EXISTS (SELECT 1 FROM products WHERE name = 'Умная колонка');
