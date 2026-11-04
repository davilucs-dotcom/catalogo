CREATE DATABASE IF NOT EXISTS catalogo_joias
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE catalogo_joias;

CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    category VARCHAR(40) NOT NULL,
    material VARCHAR(40) NOT NULL,
    description TEXT NOT NULL,
    average_weight DECIMAL(6,2) NULL,
    stone VARCHAR(120) NULL,
    price_from DECIMAL(10,2) NULL,
    image_path VARCHAR(500) NULL,
    gallery JSON NULL,
    featured TINYINT(1) NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_products_category (category),
    INDEX idx_products_material (material),
    INDEX idx_products_active_featured (is_active, featured),
    INDEX idx_catalog_filters (is_active, category, material)
);

INSERT INTO products
    (title, slug, category, material, description, average_weight, stone, price_from, image_path, featured)
VALUES
    ('Aliança Essência', 'alianca-essencia', 'alianca-casamento', 'Ouro 18k',
     'Design clássico com acabamento polido à mão. Cada par é produzido sob medida no nosso ateliê.',
     4.50, NULL, 1890.00,
     'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=900&q=85', 1),
    ('Aliança Horizonte', 'alianca-horizonte', 'alianca-noivado', 'Ouro 18k',
     'Linhas delicadas e perfil confortável para celebrar uma nova história.',
     3.80, 'Zircônia opcional', 1590.00,
     'https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=900&q=85', 1),
    ('Anel Aurora', 'anel-aurora', 'aneis', 'Prata',
     'Uma peça contemporânea com detalhes artesanais e acabamento acetinado.',
     2.20, 'Pedra sob consulta', 390.00,
     'https://images.unsplash.com/photo-1603561596112-db6f1c6a9c2c?auto=format&fit=crop&w=900&q=85', 1),
    ('Aliança Raízes', 'alianca-raizes', 'alianca-casamento', 'Ouro 18k',
     'Feita para ganhar uma nova história: podemos reaproveitar o ouro que já acompanha sua família.',
     5.00, NULL, 1790.00,
     'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=900&q=85', 0);
