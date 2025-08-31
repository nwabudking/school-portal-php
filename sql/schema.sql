CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','teacher','student') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO users (email, password, role) VALUES ('admin@example.com', '$2y$10$Zf8uE5jS8myoR3Kz0k6Qce0vDKb0F7/9p6s2aWz3l9q8V8rKZ8x1e', 'admin');
-- password: admin123
