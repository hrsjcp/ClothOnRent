USE cloth_on_rent;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE subcategories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    UNIQUE KEY unique_category_name (category_id, name),
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_code VARCHAR(30) NOT NULL UNIQUE,
    seller_id BIGINT UNSIGNED NOT NULL,

    category_id INT UNSIGNED NOT NULL,
    subcategory_id INT UNSIGNED NOT NULL,

    name VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,

    gender ENUM('men', 'women', 'kids', 'unisex') NOT NULL,
    brand VARCHAR(100) DEFAULT NULL,
    size VARCHAR(30) NOT NULL,
    color VARCHAR(50) NOT NULL,
    fabric VARCHAR(100) DEFAULT NULL,

    clothing_condition ENUM(
        'new',
        'like_new',
        'good',
        'fair'
    ) NOT NULL,

    listing_type ENUM('sell', 'rent', 'both') NOT NULL,

    original_price DECIMAL(12,2) DEFAULT NULL,
    selling_price DECIMAL(12,2) DEFAULT NULL,
    rent_per_day DECIMAL(12,2) DEFAULT NULL,
    security_deposit DECIMAL(12,2) DEFAULT NULL,

    min_rental_days INT UNSIGNED DEFAULT 1,
    max_rental_days INT UNSIGNED DEFAULT 30,

    delivery_type ENUM(
        'pickup',
        'delivery',
        'both'
    ) DEFAULT 'both',

    status ENUM(
        'draft',
        'pending',
        'active',
        'inactive',
        'rejected',
        'sold'
    ) DEFAULT 'draft',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (category_id) REFERENCES categories(id),
    FOREIGN KEY (subcategory_id) REFERENCES subcategories(id),

    INDEX idx_seller_status (seller_id, status),
    INDEX idx_category (category_id, subcategory_id),
    INDEX idx_listing_type (listing_type)
);

CREATE TABLE product_images (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary TINYINT(1) DEFAULT 0,
    display_order INT UNSIGNED DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON DELETE CASCADE
);

CREATE TABLE product_unavailable_dates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,

    start_date DATE NOT NULL,
    end_date DATE NOT NULL,

    reason VARCHAR(255) DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON DELETE CASCADE,

    INDEX idx_product_dates (
        product_id,
        start_date,
        end_date
    ),

    CHECK (end_date >= start_date)
);