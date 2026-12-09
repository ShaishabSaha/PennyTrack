CREATE DATABASE IF NOT EXISTS pennytrack CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pennytrack;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE expenses (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(120) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    category ENUM('Food','Transport','Shopping','Education','Healthcare','Others') NOT NULL,
    expense_date DATE NOT NULL,
    notes VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_expenses_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_expenses_user_date (user_id, expense_date),
    INDEX idx_expenses_user_category (user_id, category)
) ENGINE=InnoDB;

-- Optional demo data. The password is: password
INSERT INTO users (name, email, password_hash) VALUES
('Demo Student', 'demo@pennytrack.test', '$2y$10$t.9G.LhsRblbms/4KMHV.eoeBH450sxlqg8L0NKH/vZIQYdW/4YU6');
INSERT INTO expenses (user_id, title, amount, category, expense_date, notes) VALUES
(1, 'Lunch at campus', 180.00, 'Food', CURDATE(), 'Lab day lunch'),
(1, 'Bus fare', 60.00, 'Transport', DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Return trip'),
(1, 'Notebook', 120.00, 'Education', DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'CSE notes');
