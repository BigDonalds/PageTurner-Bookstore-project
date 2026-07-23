-- ============================================================
-- BookStore Database Schema
-- Description: Complete database schema for the online bookstore
-- ============================================================

USE danesh_bookstore_db;

-- ============================================================
-- Table: categories
-- Description: Book categories/genres
-- ============================================================
CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    category_description TEXT,
    category_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: books
-- Description: Main products table - books with options
-- ============================================================
CREATE TABLE IF NOT EXISTS books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    discount_price DECIMAL(10,2),
    stock_quantity INT DEFAULT 0,
    cover_type VARCHAR(50) DEFAULT 'Paperback',
    format VARCHAR(50) DEFAULT 'Standard',
    publisher VARCHAR(255),
    publish_year YEAR,
    pages INT,
    language VARCHAR(50) DEFAULT 'English',
    image_url VARCHAR(255),
    rating DECIMAL(3,2) DEFAULT 0.00,
    review_count INT DEFAULT 0,
    is_featured BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: users
-- Description: Registered user accounts
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    address TEXT,
    city VARCHAR(100),
    province VARCHAR(50),
    postal_code VARCHAR(20),
    phone VARCHAR(20),
    is_admin BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: orders
-- Description: Customer orders
-- ============================================================
CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_address TEXT,
    shipping_city VARCHAR(100),
    shipping_province VARCHAR(50),
    shipping_postal VARCHAR(20),
    shipping_method VARCHAR(50) DEFAULT 'Standard',
    order_status ENUM('Pending','Processing','Shipped','Delivered','Cancelled') DEFAULT 'Pending',
    payment_status ENUM('Pending','Paid','Refunded') DEFAULT 'Pending',
    tracking_number VARCHAR(100),
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: order_items
-- Description: Individual items within an order
-- ============================================================
CREATE TABLE IF NOT EXISTS order_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    book_id INT,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    cover_type VARCHAR(50),
    format VARCHAR(50),
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: reviews
-- Description: Book ratings and reviews
-- ============================================================
CREATE TABLE IF NOT EXISTS reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    book_id INT,
    user_id INT,
    rating INT CHECK (rating >= 1 AND rating <= 5),
    review_text TEXT,
    is_approved BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: cart
-- Description: Shopping cart items (session-based)
-- ============================================================
CREATE TABLE IF NOT EXISTS cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(255) NOT NULL,
    user_id INT,
    book_id INT,
    quantity INT DEFAULT 1,
    cover_type VARCHAR(50),
    format VARCHAR(50),
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: wishlist
-- Description: User wishlist items
-- ============================================================
CREATE TABLE IF NOT EXISTS wishlist (
    wishlist_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    book_id INT,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist (user_id, book_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: site_settings
-- ============================================================
CREATE TABLE IF NOT EXISTS site_settings (
    setting_id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: contact_messages
-- Description: Contact form submissions
-- ============================================================
CREATE TABLE IF NOT EXISTS contact_messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255),
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Table: site_logs
-- Description: Website monitoring and status logs
-- ============================================================
CREATE TABLE IF NOT EXISTS site_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(100),
    status ENUM('online','offline','degraded') DEFAULT 'online',
    response_time_ms INT,
    checked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- INSERT: Default site settings
-- ============================================================
INSERT IGNORE INTO site_settings (setting_key, setting_value) VALUES
('site_name', 'PageTurner Bookstore'),
('site_description', 'Your premier online destination for books across all genres'),
('site_keywords', 'books, online bookstore, buy books, reading, literature'),
('active_template', 'spring'),
('admin_email', 'admin@pageturner.com'),
('items_per_page', '12'),
('shipping_fee', '5.99'),
('free_shipping_min', '50.00'),
('tax_rate', '0.13'),
('site_status', 'online'),
('maintenance_mode', 'false');

-- ============================================================
-- INSERT: Categories (10 categories)
-- ============================================================
INSERT IGNORE INTO categories (category_name, category_description) VALUES
('Fiction', 'Novels and fictional literature across all genres'),
('Non-Fiction', 'Informative and factual books'),
('Science Fiction', 'Futuristic and speculative fiction'),
('Mystery & Thriller', 'Suspenseful crime and detective stories'),
('Romance', 'Love stories and romantic fiction'),
('Fantasy', 'Magical and mythical worlds'),
('Biography', 'Life stories of remarkable people'),
('History', 'Historical accounts and analysis'),
('Technology', 'Books about computing, programming, and tech'),
('Children', 'Books for young readers and kids');

-- ============================================================
-- INSERT: Books with 2 options each (cover_type, format)
-- ============================================================
INSERT IGNORE INTO books (category_id, title, author, isbn, description, price, discount_price, stock_quantity, cover_type, format, publisher, publish_year, pages, language, image_url, rating, review_count, is_featured) VALUES
(1, 'The Silent Echo', 'Margaret Atwood', '978-0-141-03145-9', 'A haunting tale of memory and loss set in a small coastal town.', 24.99, 19.99, 50, 'Paperback', 'Standard', 'Penguin Books', 2023, 342, 'English', 'book1.jpg', 4.50, 28, TRUE),
(1, 'Whispers in the Wind', 'Elena Ferrante', '978-0-141-03146-6', 'An intimate portrait of friendship and rivalry.', 22.99, 18.99, 35, 'Hardcover', 'Large Print', 'Europa Editions', 2024, 289, 'English', 'book2.jpg', 4.20, 15, TRUE),
(2, 'The Art of Thinking Clearly', 'Rolf Dobelli', '978-0-06-221968-8', 'A guide to better decision-making through understanding cognitive biases.', 19.99, 15.99, 100, 'Paperback', 'Standard', 'HarperCollins', 2023, 358, 'English', 'book3.jpg', 4.30, 42, TRUE),
(3, 'Neural Dawn', 'Liu Cixin', '978-0-7653-8669-0', 'A groundbreaking sci-fi epic about first contact with an AI civilization.', 27.99, 22.99, 25, 'Hardcover', 'Standard', 'Tor Books', 2024, 512, 'English', 'book4.jpg', 4.60, 33, TRUE),
(3, 'Stars Beyond', 'Andy Weir', '978-0-553-41802-6', 'A thrilling space exploration adventure.', 25.99, 20.99, 40, 'Paperback', 'Audio', 'Ballantine Books', 2024, 398, 'English', 'book5.jpg', 4.70, 55, TRUE),
(4, 'The Midnight Detective', 'Tana French', '978-0-14-311852-3', 'A gripping mystery set in the streets of Dublin.', 23.99, 18.99, 30, 'Paperback', 'Standard', 'Viking Press', 2023, 376, 'English', 'book6.jpg', 4.40, 21, FALSE),
(4, 'Deadly Whispers', 'Gillian Flynn', '978-0-307-58744-0', 'A psychological thriller that keeps you guessing until the last page.', 21.99, 16.99, 45, 'Hardcover', 'Large Print', 'Crown Publishing', 2024, 312, 'English', 'book7.jpg', 4.10, 19, TRUE),
(5, 'Hearts Ablaze', 'Nora Roberts', '978-0-425-28436-6', 'A passionate romance set in the vineyards of Tuscany.', 18.99, 14.99, 60, 'Paperback', 'Standard', 'Berkley Books', 2024, 334, 'English', 'book8.jpg', 4.00, 12, FALSE),
(5, 'Love in Paris', 'Nicholas Sparks', '978-0-446-60895-2', 'A timeless love story under the lights of Paris.', 20.99, 16.99, 55, 'Paperback', 'Audio', 'Grand Central', 2023, 298, 'English', 'book9.jpg', 4.30, 25, TRUE),
(6, 'Dragon''s Crown', 'Brandon Sanderson', '978-0-7653-2035-9', 'An epic fantasy of dragons, magic, and ancient prophecies.', 29.99, 24.99, 20, 'Hardcover', 'Standard', 'Tor Fantasy', 2024, 624, 'English', 'book10.jpg', 4.80, 48, TRUE),
(6, 'The Enchanted Forest', 'Patrick Rothfuss', '978-0-7564-0741-6', 'A magical journey through an enchanted woodland realm.', 26.99, 21.99, 15, 'Paperback', 'Large Print', 'DAW Books', 2023, 456, 'English', 'book11.jpg', 4.50, 31, FALSE),
(7, 'Steve Jobs: The Visionary', 'Walter Isaacson', '978-1-5011-2762-5', 'The definitive biography of the Apple co-founder.', 35.99, 28.99, 40, 'Hardcover', 'Standard', 'Simon & Schuster', 2023, 688, 'English', 'book12.jpg', 4.60, 62, TRUE),
(7, 'Becoming', 'Michelle Obama', '978-1-5247-6313-8', 'The former first lady''s inspiring memoir.', 32.99, 25.99, 80, 'Paperback', 'Audio', 'Crown Publishing', 2024, 448, 'English', 'book13.jpg', 4.80, 89, TRUE),
(8, 'The History of Civilization', 'Yuval Noah Harari', '978-0-06-231611-0', 'A sweeping history of human civilization from the Stone Age to AI.', 28.99, 23.99, 35, 'Hardcover', 'Standard', 'Harper', 2024, 512, 'English', 'book14.jpg', 4.50, 37, FALSE),
(8, 'Ancient Empires', 'Tom Holland', '978-0-465-09935-7', 'The rise and fall of the great ancient civilizations.', 24.99, 19.99, 28, 'Paperback', 'Large Print', 'Basic Books', 2023, 432, 'English', 'book15.jpg', 4.20, 18, FALSE),
(9, 'Python Mastery', 'Al Sweigart', '978-1-59327-992-9', 'A comprehensive guide to Python programming from beginner to expert.', 39.99, 32.99, 70, 'Paperback', 'Standard', 'No Starch Press', 2024, 560, 'English', 'book16.jpg', 4.70, 45, TRUE),
(9, 'Web Development Unlocked', 'Jon Duckett', '978-1-119-03864-4', 'Full-stack web development guide covering HTML, CSS, JS, PHP, and MySQL.', 44.99, 35.99, 45, 'Paperback', 'Standard', 'Wiley', 2024, 720, 'English', 'book17.jpg', 4.40, 29, TRUE),
(9, 'AI and Machine Learning', 'Sebastian Raschka', '978-1-4920-3264-2', 'Practical machine learning with Python and TensorFlow.', 49.99, 39.99, 30, 'Hardcover', 'Audio', 'O''Reilly Media', 2024, 680, 'English', 'book18.jpg', 4.50, 34, FALSE),
(10, 'The Adventures of Luna', 'J.K. Rowling', '978-0-545-01022-1', 'A magical children''s adventure about a young witch and her cat.', 16.99, 12.99, 90, 'Hardcover', 'Standard', 'Scholastic', 2024, 256, 'English', 'book19.jpg', 4.90, 75, TRUE),
(10, 'Dinosaur Discovery', 'David Walliams', '978-0-00-825215-7', 'An exciting journey back to the age of dinosaurs.', 14.99, 11.99, 85, 'Paperback', 'Large Print', 'HarperCollins', 2023, 198, 'English', 'book20.jpg', 4.30, 22, TRUE),
(1, 'The Glass Bridge', 'Chimamanda Adichie', '978-0-307-45587-9', 'A powerful novel about identity and belonging in modern Africa.', 23.99, 18.99, 38, 'Paperback', 'Audio', 'Knopf', 2024, 367, 'English', 'book21.jpg', 4.40, 16, FALSE),
(2, 'Mindfulness for Beginners', 'Jon Kabat-Zinn', '978-0-7868-8654-8', 'A practical guide to meditation and mindful living.', 17.99, 13.99, 65, 'Paperback', 'Standard', 'Hachette Books', 2023, 224, 'English', 'book22.jpg', 4.10, 20, FALSE);

-- ============================================================
-- INSERT: Default admin user (password: password)
-- ============================================================
INSERT IGNORE INTO users (username, email, password_hash, first_name, last_name, is_admin, is_active) VALUES
('admin', 'admin@pageturner.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin', 'User', TRUE, TRUE),
('john_doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'John', 'Doe', FALSE, TRUE),
('jane_smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jane', 'Smith', FALSE, TRUE);

-- ============================================================
-- INSERT: Sample orders
-- ============================================================
INSERT IGNORE INTO orders (user_id, order_number, total_amount, shipping_address, shipping_city, shipping_province, shipping_postal, order_status, payment_status, tracking_number) VALUES
(2, 'ORD-2024-0001', 44.97, '123 Main St', 'Windsor', 'ON', 'N9A 1A1', 'Delivered', 'Paid', 'TRK-1001'),
(3, 'ORD-2024-0002', 27.99, '456 Oak Ave', 'Toronto', 'ON', 'M5V 2T6', 'Shipped', 'Paid', 'TRK-1002'),
(2, 'ORD-2024-0003', 35.98, '123 Main St', 'Windsor', 'ON', 'N9A 1A1', 'Processing', 'Paid', NULL);

INSERT IGNORE INTO order_items (order_id, book_id, quantity, unit_price, cover_type, format) VALUES
(1, 1, 1, 24.99, 'Paperback', 'Standard'),
(1, 3, 1, 19.99, 'Paperback', 'Standard'),
(2, 4, 1, 27.99, 'Hardcover', 'Standard'),
(3, 12, 1, 35.99, 'Hardcover', 'Standard');

-- ============================================================
-- INSERT: Sample reviews
-- ============================================================
INSERT IGNORE INTO reviews (book_id, user_id, rating, review_text, is_approved) VALUES
(1, 2, 5, 'Absolutely captivating! Could not put it down.', TRUE),
(1, 3, 4, 'Beautifully written with deep emotional resonance.', TRUE),
(3, 2, 4, 'Eye-opening insights about decision making.', TRUE),
(4, 3, 5, 'Mind-blowing sci-fi at its finest!', TRUE),
(10, 2, 5, 'Sanderson has outdone himself. A masterpiece.', TRUE);

-- ============================================================
-- INSERT: Sample contact messages
-- ============================================================
INSERT IGNORE INTO contact_messages (name, email, subject, message, is_read) VALUES
('Sarah Johnson', 'sarah@email.com', 'Book recommendation', 'I loved The Silent Echo! Do you have any similar recommendations?', TRUE),
('Mike Brown', 'mike@email.com', 'Order inquiry', 'When will my order arrive? Order #ORD-2024-0002', FALSE);

-- ============================================================
-- INSERT: Site monitoring logs
-- ============================================================
INSERT IGNORE INTO site_logs (service_name, status, response_time_ms) VALUES
('Database', 'online', 12),
('Web Server', 'online', 8),
('Email Service', 'online', 45),
('Payment Gateway', 'online', 120),
('Search Engine', 'online', 15),
('CDN', 'online', 22);