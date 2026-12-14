CREATE TABLE IF NOT EXISTS roles (

    id INT UNSIGNED NOT NULL AUTO_INCREMENT,

    role_name VARCHAR(30) NOT NULL,

    description VARCHAR(255) DEFAULT NULL,

    PRIMARY KEY (id),

    UNIQUE KEY uk_role_name (role_name)

) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;



INSERT INTO roles (role_name, description)
VALUES
    ('CUSTOMER', 'Customer account'),
    ('SELLER', 'Clothing owner or seller account'),
    ('ADMIN', 'Administrator account')
ON DUPLICATE KEY UPDATE
    description = VALUES(description);