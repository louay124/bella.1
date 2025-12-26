CREATE DATABASE IF NOT EXISTS enstgram_db;
USE enstgram_db;

CREATE TABLE IF NOT EXISTS profile_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    display_name VARCHAR(100) NOT NULL,
    bio TEXT,
    profile_pic VARCHAR(255),
    posts_count INT DEFAULT 0,
    followers_count INT DEFAULT 0,
    following_count INT DEFAULT 0
);

CREATE TABLE IF NOT EXISTS social_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform_name VARCHAR(50) NOT NULL,
    url VARCHAR(255) NOT NULL,
    icon_class VARCHAR(50)
);

INSERT INTO profile_data (username, display_name, bio, profile_pic, posts_count, followers_count, following_count)
VALUES ('@bzen12333', 'Bzen', 'Welcome to my digital world ✨', '587309467_17899918503341790_2049375423033823944_n.jpg', 8, 94, 142);

INSERT INTO social_links (platform_name, url, icon_class) VALUES 
('YouTube', '#', 'fab fa-youtube'),
('Discord', '#', 'fab fa-discord'),
('Snapchat', '#', 'fab fa-snapchat'),
('Instagram', 'https://instagram.com/bzen12333', 'fab fa-instagram');
