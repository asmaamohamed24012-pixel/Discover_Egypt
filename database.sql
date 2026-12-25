-- Database for Discover Egypt Tourism Website
-- Import this file in phpMyAdmin after creating the database

CREATE DATABASE IF NOT EXISTS egypt_tourism CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE egypt_tourism;

-- Categories table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Posts table
CREATE TABLE posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    category_id INT,
    image VARCHAR(500) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sample Categories
INSERT INTO categories (name, description) VALUES
('Historical Sites & Monuments', 'Discover the wonders of ancient Egypt from the Pyramids to pharaonic temples'),
('Beaches & Resorts', 'Enjoy the most beautiful beaches and resorts on the Red Sea and Mediterranean'),
('Cultural Experiences', 'Live authentic Egyptian traditions from local markets to festivals');

-- Sample Posts
INSERT INTO posts (title, content, category_id, image) VALUES
(
    'The Pyramids of Giza – Wonder of the Ancient World',
    'The Pyramids of Giza are among the greatest architectural achievements in human history. Built more than 4,500 years ago, they include the Great Pyramid of Khufu, the Pyramid of Khafre, and the Pyramid of Menkaure, along with the legendary Sphinx. Located on the Giza Plateau west of Cairo, they attract millions of visitors every year. You can explore the internal passages of some pyramids and enjoy a breathtaking sunset behind them.',
    1,
    'https://images.unsplash.com/photo-1503177119275-0aa32b3a9368?w=800'
),
(
    'Karnak Temple in Luxor',
    'Karnak Temple is the largest ancient religious complex in the world, located in Luxor on the east bank of the Nile. Built over more than 2,000 years, it features the Great Hypostyle Hall with 134 massive columns. The temple is famous for its magnificent pharaonic reliefs and towering obelisks. Visiting Karnak is a unique spiritual and historical experience that takes you through thousands of years of Egyptian civilization.',
    1,
    'https://images.unsplash.com/photo-1568322445389-f64ac2515020?w=800'
),
(
    'Sharm El Sheikh – Jewel of the Red Sea',
    'Sharm El Sheikh is one of the most famous tourist destinations in the world, known for its crystal-clear turquoise waters and stunning coral reefs. The city offers a wide range of activities including diving, snorkeling, and desert safari trips. Its luxury resorts provide an unmatched relaxation experience. Whether you seek adventure or peace, Sharm El Sheikh has something for everyone.',
    2,
    'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800'
),
(
    'Hurghada – Capital of Diving',
    'Hurghada is a vibrant coastal city on the Red Sea, recognized as one of the best diving destinations in the world. It is known for its rich marine life and historical shipwrecks underwater. You can also enjoy boat trips to nearby islands and colorful local markets. Hurghada combines breathtaking nature with genuine Egyptian hospitality.',
    2,
    'https://images.unsplash.com/photo-1587595431973-160d0d94add1?w=800'
),
(
    'Khan El Khalili – Heart of Old Cairo',
    'Khan El Khalili is the most famous traditional market in Egypt, dating back to the 14th century. Wander through its narrow alleys, enjoy the scent of spices and oriental perfumes, and buy authentic souvenirs and handicrafts. You can rest in one of the historic cafés such as El Fishawi for traditional Egyptian tea. A visit to Khan El Khalili is a rich cultural experience that no trip to Cairo is complete without.',
    3,
    'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=800'
);
