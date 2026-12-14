USE cloth_on_rent;

CREATE TABLE IF NOT EXISTS users (

    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    name VARCHAR(100) NOT NULL,

    email VARCHAR(150) NOT NULL,

    mobile VARCHAR(15) NOT NULL,

    password_hash VARCHAR(255) NOT NULL,

    email_verified_at DATETIME DEFAULT NULL,

    mobile_verified_at DATETIME DEFAULT NULL,

    status ENUM(
        'active',
        'inactive',
        'blocked'
    ) NOT NULL DEFAULT 'active',

    last_login_at DATETIME DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    UNIQUE KEY uk_users_email (email),

    UNIQUE KEY uk_users_mobile (mobile)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;