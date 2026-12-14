CREATE TABLE IF NOT EXISTS seller_profiles (

    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    user_id BIGINT UNSIGNED NOT NULL,

    seller_code VARCHAR(30) NOT NULL,

    seller_type ENUM(
        'individual',
        'business'
    ) NOT NULL DEFAULT 'individual',

    business_name VARCHAR(150) DEFAULT NULL,

    city VARCHAR(100) NOT NULL,

    state VARCHAR(100) NOT NULL,

    pin_code VARCHAR(6) NOT NULL,

    address TEXT DEFAULT NULL,

    profile_image VARCHAR(255) DEFAULT NULL,

    verification_status ENUM(
        'pending',
        'verified',
        'rejected'
    ) NOT NULL DEFAULT 'pending',

    status ENUM(
        'active',
        'inactive',
        'suspended'
    ) NOT NULL DEFAULT 'active',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uk_seller_user (user_id),

    UNIQUE KEY uk_seller_code (seller_code),

    CONSTRAINT fk_seller_profiles_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;