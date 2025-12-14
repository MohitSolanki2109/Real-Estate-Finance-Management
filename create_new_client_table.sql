-- MySQL table for new_client_data (from add_client.php)
CREATE TABLE IF NOT EXISTS new_client_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    service_type VARCHAR(50) NOT NULL
);
