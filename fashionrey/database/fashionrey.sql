-- FashionRey E-commerce Database

-- Users table
CREATE TABLE IF NOT EXISTS users (
    user_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP
);

-- Addresses table
CREATE TABLE addresses (
    address_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INTEGER REFERENCES users(user_id),
    address_type VARCHAR(20), -- 'billing' or 'shipping'
    street_address VARCHAR(255),
    city VARCHAR(100),
    state VARCHAR(100),
    postal_code VARCHAR(20),
    country VARCHAR(100),
    is_default BOOLEAN DEFAULT false
);

-- Categories table
CREATE TABLE categories (
    category_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    parent_id INTEGER REFERENCES categories(category_id),
    description TEXT,
    image_url VARCHAR(255)
);

-- Products table
CREATE TABLE products (
    product_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    sale_price DECIMAL(10,2),
    category_id INTEGER REFERENCES categories(category_id),
    stock_quantity INTEGER NOT NULL DEFAULT 0,
    featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Product Images table
CREATE TABLE product_images (
    image_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    product_id INTEGER REFERENCES products(product_id),
    image_url VARCHAR(255) NOT NULL,
    is_primary BOOLEAN DEFAULT false,
    display_order INTEGER
);

-- Product Variants table
CREATE TABLE product_variants (
    variant_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    product_id INTEGER REFERENCES products(product_id),
    size VARCHAR(20),
    color VARCHAR(50),
    stock_quantity INTEGER NOT NULL DEFAULT 0,
    sku VARCHAR(50) UNIQUE NOT NULL
);

-- Orders table
CREATE TABLE orders (
    order_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INTEGER REFERENCES users(user_id),
    status VARCHAR(50) NOT NULL, -- 'pending', 'processing', 'shipped', 'delivered', 'cancelled'
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_address_id INTEGER REFERENCES addresses(address_id),
    billing_address_id INTEGER REFERENCES addresses(address_id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Order Items table
CREATE TABLE order_items (
    order_item_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    order_id INTEGER REFERENCES orders(order_id),
    product_id INTEGER REFERENCES products(product_id),
    variant_id INTEGER REFERENCES product_variants(variant_id),
    quantity INTEGER NOT NULL,
    price_at_time DECIMAL(10,2) NOT NULL
);

-- Reviews table
CREATE TABLE reviews (
    review_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    product_id INTEGER REFERENCES products(product_id),
    user_id INTEGER REFERENCES users(user_id),
    rating INTEGER CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Shopping Cart table
CREATE TABLE shopping_cart (
    cart_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INTEGER REFERENCES users(user_id),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cart Items table
CREATE TABLE cart_items (
    cart_item_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    cart_id INTEGER REFERENCES shopping_cart(cart_id),
    product_id INTEGER REFERENCES products(product_id),
    variant_id INTEGER REFERENCES product_variants(variant_id),
    quantity INTEGER NOT NULL
);

-- Wishlist table
CREATE TABLE wishlist (
    wishlist_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INTEGER REFERENCES users(user_id),
    product_id INTEGER REFERENCES products(product_id),
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cart table
CREATE TABLE IF NOT EXISTS `cart` (
    `cart_id` INT PRIMARY KEY AUTO_INCREMENT,
    `user_id` INT NOT NULL,
    `product_id` INT NOT NULL,
    `size` VARCHAR(10) NOT NULL,
    `quantity` INT NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
    FOREIGN KEY (`product_id`) REFERENCES `products`(`product_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Add indexes for better performance
CREATE INDEX idx_cart_user ON cart(user_id);
CREATE INDEX idx_cart_product ON cart(product_id);

-- Create indexes for better performance
CREATE INDEX idx_products_category ON products(category_id);
CREATE INDEX idx_orders_user ON orders(user_id);
CREATE INDEX idx_order_items_order ON order_items(order_id);
CREATE INDEX idx_reviews_product ON reviews(product_id);

-- Triggers and Functions

-- Product timestamp update trigger
CREATE OR REPLACE FUNCTION update_product_timestamp()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$ language 'plpgsql';

CREATE TRIGGER update_product_timestamp
    BEFORE UPDATE ON products
    FOR EACH ROW
    EXECUTE FUNCTION update_product_timestamp();

-- Order timestamp update trigger
CREATE OR REPLACE FUNCTION update_order_timestamp()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = CURRENT_TIMESTAMP;
    RETURN NEW;
END;
$$ language 'plpgsql';

CREATE TRIGGER update_order_timestamp
    BEFORE UPDATE ON orders
    FOR EACH ROW
    EXECUTE FUNCTION update_order_timestamp();

-- Stock availability check trigger
CREATE OR REPLACE FUNCTION check_stock_availability()
RETURNS TRIGGER AS $$
BEGIN
    IF NEW.variant_id IS NOT NULL THEN
        IF (SELECT stock_quantity FROM product_variants WHERE variant_id = NEW.variant_id) < NEW.quantity THEN
            RAISE EXCEPTION 'Not enough stock available';
        END IF;
    ELSE
        IF (SELECT stock_quantity FROM products WHERE product_id = NEW.product_id) < NEW.quantity THEN
            RAISE EXCEPTION 'Not enough stock available';
        END IF;
    END IF;
    RETURN NEW;
END;
$$ language 'plpgsql';

CREATE TRIGGER check_stock_before_cart
    BEFORE INSERT OR UPDATE ON cart_items
    FOR EACH ROW
    EXECUTE FUNCTION check_stock_availability();

-- Sample data insertion for testing (optional)
INSERT INTO categories (name, slug, description) VALUES
('Men', 'men', 'Men''s Fashion Collection'),
('Women', 'women', 'Women''s Fashion Collection'),
('Kids', 'kids', 'Kids'' Fashion Collection'),
('Accessories', 'accessories', 'Fashion Accessories');

-- Add some sample products
INSERT INTO products (sku, name, slug, description, price, category_id) VALUES
('MTS001', 'Men''s T-Shirt', 'mens-t-shirt', 'Classic cotton t-shirt', 29.99, 1),
('WDR001', 'Summer Dress', 'summer-dress', 'Floral summer dress', 79.99, 2),
('KJS001', 'Kids Jeans', 'kids-jeans', 'Comfortable denim jeans', 39.99, 3),
('ACC001', 'Leather Belt', 'leather-belt', 'Classic leather belt', 24.99, 4); 

-- Update some products to be featured (optional)
UPDATE products 
SET featured = TRUE 
WHERE product_id IN (1, 2, 3, 4);

-- Create hero_images table
CREATE TABLE hero_images (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    image_url VARCHAR(255) NOT NULL,
    title VARCHAR(100),
    subtitle VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert the hero image
INSERT INTO hero_images (image_url, title, subtitle) 
VALUES ('assets/images/img1.jpg', 'Elevate Your Style', 'Discover the latest fashion trends');

-- Update users table to use password_hash instead of password
ALTER TABLE users MODIFY COLUMN password_hash VARCHAR(255) NOT NULL;

-- Add more sample products
INSERT INTO products (sku, name, slug, description, price, category_id, stock_quantity, featured) VALUES
-- Men's Category
('MTH001', 'Classic White Hoodie', 'mens-white-hoodie', 'Comfortable cotton blend hoodie perfect for any casual occasion', 49.99, 1, 100, true),
('MTS002', 'Slim Fit Black T-Shirt', 'mens-black-tshirt', 'Premium cotton slim fit t-shirt', 24.99, 1, 150, true),
('MJN001', 'Blue Denim Jeans', 'mens-blue-jeans', 'Classic blue denim jeans with perfect fit', 59.99, 1, 75, true),
('MSW001', 'Wool Sweater', 'mens-wool-sweater', 'Warm and stylish wool blend sweater', 69.99, 1, 50, false),

-- Women's Category
('WDR002', 'Floral Maxi Dress', 'womens-maxi-dress', 'Beautiful floral print maxi dress', 89.99, 2, 60, true),
('WBL001', 'Classic Black Blazer', 'womens-black-blazer', 'Professional black blazer for office wear', 99.99, 2, 40, true),
('WSK001', 'Pleated Midi Skirt', 'womens-midi-skirt', 'Elegant pleated midi skirt', 49.99, 2, 80, true),
('WJN001', 'High-Waist Jeans', 'womens-high-waist-jeans', 'Flattering high-waist denim jeans', 69.99, 2, 90, false),

-- Kids Category
('KTS001', 'Cartoon Print T-Shirt', 'kids-cartoon-tshirt', 'Fun cartoon print t-shirt for children', 19.99, 3, 120, true),
('KDR001', 'Girls Party Dress', 'kids-party-dress', 'Beautiful party dress for special occasions', 44.99, 3, 45, true),
('KSW001', 'Kids Warm Sweater', 'kids-sweater', 'Cozy winter sweater for children', 34.99, 3, 65, false),
('KSH001', 'Kids Sport Shorts', 'kids-sport-shorts', 'Comfortable sports shorts', 24.99, 3, 100, true),

-- Accessories Category
('ACC002', 'Designer Sunglasses', 'designer-sunglasses', 'Stylish UV protection sunglasses', 79.99, 4, 30, true),
('ACC003', 'Leather Wallet', 'leather-wallet', 'Genuine leather wallet with multiple compartments', 39.99, 4, 85, true),
('ACC004', 'Silver Necklace', 'silver-necklace', 'Sterling silver pendant necklace', 89.99, 4, 25, true),
('ACC005', 'Canvas Backpack', 'canvas-backpack', 'Durable canvas backpack with laptop compartment', 49.99, 4, 70, false);

-- Add product images
INSERT INTO product_images (product_id, image_url, is_primary) VALUES
(1, 'assets/images/products/mens-white-hoodie.jpg', true),
(2, 'assets/images/products/mens-black-tshirt.jpg', true),
(3, 'assets/images/products/mens-blue-jeans.jpg', true),
(4, 'assets/images/products/mens-wool-sweater.jpg', true),
(5, 'assets/images/products/womens-maxi-dress.jpg', true),
(6, 'assets/images/products/womens-black-blazer.jpg', true),
(7, 'assets/images/products/womens-midi-skirt.jpg', true),
(8, 'assets/images/products/womens-high-waist-jeans.jpg', true),
(9, 'assets/images/products/kids-cartoon-tshirt.jpg', true),
(10, 'assets/images/products/kids-party-dress.jpg', true),
(11, 'assets/images/products/kids-sweater.jpg', true),
(12, 'assets/images/products/kids-sport-shorts.jpg', true),
(13, 'assets/images/products/designer-sunglasses.jpg', true),
(14, 'assets/images/products/leather-wallet.jpg', true),
(15, 'assets/images/products/silver-necklace.jpg', true),
(16, 'assets/images/products/canvas-backpack.jpg', true);

-- Add product variants (sizes)
INSERT INTO product_variants (product_id, size, stock_quantity, sku) VALUES
-- Men's Hoodie Sizes
(1, 'S', 25, 'MTH001-S'),
(1, 'M', 30, 'MTH001-M'),
(1, 'L', 25, 'MTH001-L'),
(1, 'XL', 20, 'MTH001-XL'),

-- Men's T-Shirt Sizes
(2, 'S', 35, 'MTS002-S'),
(2, 'M', 40, 'MTS002-M'),
(2, 'L', 40, 'MTS002-L'),
(2, 'XL', 35, 'MTS002-XL'),

-- Women's Dress Sizes
(5, 'XS', 15, 'WDR002-XS'),
(5, 'S', 20, 'WDR002-S'),
(5, 'M', 15, 'WDR002-M'),
(5, 'L', 10, 'WDR002-L'),

-- Kids T-Shirt Sizes
(9, '4T', 30, 'KTS001-4T'),
(9, '5T', 30, 'KTS001-5T'),
(9, '6T', 30, 'KTS001-6T'),
(9, '7T', 30, 'KTS001-7T');

-- Add some sale prices
UPDATE products 
SET sale_price = 39.99 
WHERE sku = 'MTH001';

UPDATE products 
SET sale_price = 19.99 
WHERE sku = 'MTS002';

UPDATE products 
SET sale_price = 69.99 
WHERE sku = 'WDR002';

UPDATE products 
SET sale_price = 29.99 
WHERE sku = 'ACC002';