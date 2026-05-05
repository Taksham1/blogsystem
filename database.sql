CREATE DATABASE IF NOT EXISTS blog_system;
USE blog_system;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS blogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    short_description TEXT NOT NULL,
    content LONGTEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    category_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Insert default admin user (Password is 'admin123')
-- MD5 or password_hash can be used, for simplicity password_hash() in PHP will be used, but here is a default hash for 'admin123':
-- $2y$10$wzVIfE/o.9/3s.jJ.K0N5eNlQe.s2cTfB/G1B6XlR/P3R7H.fD3D.
INSERT INTO users (username, password) VALUES ('admin', '$2y$10$wzVIfE/o.9/3s.jJ.K0N5eNlQe.s2cTfB/G1B6XlR/P3R7H.fD3D.') ON DUPLICATE KEY UPDATE username='admin';

-- Insert default categories
INSERT INTO categories (name) VALUES ('Admit Card'), ('Result'), ('Technology'), ('Education'), ('Lifestyle') ON DUPLICATE KEY UPDATE name=name;

-- Insert a sample blog
INSERT INTO blogs (title, short_description, content, image, category_id) VALUES 
('UPSC Civil Services Admit Card 2026', 'Download your UPSC Civil Services Prelims Admit Card now.', '<p>The Union Public Service Commission (UPSC) has released the admit cards for the Civil Services Preliminary Examination 2026. Candidates can download it from the official website.</p>', 'default_admit_card.jpg', 1),
('CBSE Class 12th Results Declared', 'The Central Board of Secondary Education has declared Class 12 results.', '<p>The wait is over! CBSE has announced the Class 12 board results for the academic year. Students can check their results using their roll number and date of birth.</p>', 'default_result.jpg', 2),
('The Future of AI in Education', 'How artificial intelligence is reshaping the learning experience.', '<p>Artificial Intelligence is transforming the educational landscape by providing personalized learning experiences, automated grading, and intelligent tutoring systems.</p>', 'default_tech.jpg', 3);
