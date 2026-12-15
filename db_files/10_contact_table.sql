CREATE TABLE contact_messages (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

    user_id BIGINT UNSIGNED DEFAULT NULL,

    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    mobile VARCHAR(15) DEFAULT NULL,

    inquiry_type ENUM(
        'general',
        'buying',
        'renting',
        'selling',
        'payment',
        'technical',
        'complaint',
        'other'
    ) NOT NULL DEFAULT 'general',

    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,

    status ENUM(
        'new',
        'in_progress',
        'resolved',
        'closed'
    ) NOT NULL DEFAULT 'new',

    admin_notes TEXT DEFAULT NULL,
    resolved_at DATETIME DEFAULT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (id),

    INDEX idx_contact_user (user_id),
    INDEX idx_contact_status (status),
    INDEX idx_contact_created (created_at),

    CONSTRAINT fk_contact_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE SET NULL
);