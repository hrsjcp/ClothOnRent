-- First Perform this
-- C:\xampp\php\php.exe -r "echo password_hash('admin@123', PASSWORD_DEFAULT), PHP_EOL;"

INSERT INTO users (
    name,
    email,
    mobile,
    password_hash,
    status
)
VALUES (
    'Administrator',
    'admin@clothonrent.com',
    NULL,
    'PASTE_GENERATED_HASH_HERE',
    'active'
);