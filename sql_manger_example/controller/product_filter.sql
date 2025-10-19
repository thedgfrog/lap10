-- Active: 1758659677145@@127.0.0.1@3306@product_filter
CREATE DATABASE product_filter;
use product_filter;

CREATE TABLE IF NOT EXISTS category(
    category_id VARCHAR(20) NOT NULL PRIMARY KEY,
    category_name VARCHAR(255)  NOT NULL UNIQUE

);
ALTER TABLE category MODIFY category_name VARCHAR(255)  NOT NULL UNIQUE;



CREATE TABLE IF NOT EXISTS product(
    product_id VARCHAR(20) NOT NULL PRIMARY KEY,
    product_name VARCHAR(255) NOT NULL ,
    category_name VARCHAR(255) NOT NULL ,
    price DECIMAL(10,2) NOT NULL,
    Foreign Key (category_name) REFERENCES category(category_name)

);
-- 1. Bảng category: 5 giá trị
INSERT INTO category (category_id, category_name) VALUES
('C001', 'Electronics'),
('C002', 'Books'),
('C003', 'Clothing'),
('C004', 'Toys'),
('C005', 'Home');

-- 2. Bảng product: 20 giá trị, phân vào 5 category
INSERT INTO product (product_id, product_name, category_name, price) VALUES
('P001', 'Smartphone', 'Electronics', 599.99),
('P002', 'Laptop', 'Books', 999.99),
('P003', 'Tablet', 'Clothing', 299.99),
('P004', 'Headphones', 'Toys', 79.99),
('P005', 'Camera', 'Home', 449.99);


