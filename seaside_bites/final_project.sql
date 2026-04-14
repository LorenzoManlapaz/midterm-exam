CREATE DATABASE final_project;
USE final_project;

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100),
    phone_number VARCHAR(50)
);

CREATE TABLE menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100),
    price DECIMAL(10,2)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT,
    order_date DATETIME,
    FOREIGN KEY (customer_id) REFERENCES customers(id)
);

CREATE TABLE order_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    menu_item_id INT,
    quantity INT,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id)
);

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    total_amount DECIMAL(10,2),
    payment_date DATETIME,
    FOREIGN KEY (order_id) REFERENCES orders(id)
);

-- SAMPLE DATA
INSERT INTO customers (full_name, phone_number) VALUES
('Carlo Mendoza', '09171234567'),
('Angela Reyes', '09981234567');

INSERT INTO menu_items (item_name, price) VALUES
('Crispy Pusit Rice Bowl', 180.00),
('Garlic Butter Tahong', 150.00),
('Spicy Tuna Sisig', 170.00);

INSERT INTO orders (customer_id, order_date) VALUES
(1, NOW()),
(2, NOW());