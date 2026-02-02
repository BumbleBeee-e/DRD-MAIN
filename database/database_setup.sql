-- DRD Database Setup Script
-- Create database and all necessary tables

CREATE DATABASE IF NOT EXISTS drd_website CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE drd_website;

-- Carousel/Hero Slider Table
CREATE TABLE carousel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image_url VARCHAR(500) NOT NULL,
    button_text VARCHAR(100),
    button_url VARCHAR(500),
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- News Articles Table
CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    excerpt VARCHAR(500),
    image_url VARCHAR(500),
    author VARCHAR(100),
    published_date DATE,
    status ENUM('published', 'draft') DEFAULT 'published',
    featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Essential Cards Table
CREATE TABLE essential_cards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    icon_class VARCHAR(100),
    button_text VARCHAR(100),
    button_url VARCHAR(500),
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Milestones Table
CREATE TABLE milestones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    date_achieved DATE,
    icon_class VARCHAR(100),
    sort_order INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Bulletins Table
CREATE TABLE bulletins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    file_url VARCHAR(500),
    published_date DATE,
    status ENUM('published', 'draft') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Posters Table
CREATE TABLE posters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    image_url VARCHAR(500) NOT NULL,
    event_date DATE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Centers Table
CREATE TABLE centers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    head_name VARCHAR(100),
    contact_email VARCHAR(100),
    contact_phone VARCHAR(20),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Services Table
CREATE TABLE services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    icon_class VARCHAR(100),
    center_id INT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (center_id) REFERENCES centers(id) ON DELETE SET NULL
);

-- Admin Users Table
CREATE TABLE admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'editor') DEFAULT 'editor',
    last_login TIMESTAMP NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO admin_users (username, password, email, full_name, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@drd.edu', 'DRD Administrator', 'admin');

-- Insert sample data for testing
INSERT INTO carousel (title, description, image_url, button_text, button_url, sort_order) VALUES 
('Welcome to DRD', 'Department of Research and Development - Leading Innovation in Education', 'images/slide1.jpg', 'Learn More', '#', 1),
('Research Excellence', 'Advancing knowledge through cutting-edge research and development', 'images/slide2.jpg', 'Explore Research', '#', 2),
('Innovation Hub', 'Where ideas transform into reality through collaborative research', 'images/slide3.jpg', 'Join Us', '#', 3);

INSERT INTO news (title, content, excerpt, image_url, author, published_date, featured) VALUES 
('New Research Grant Awarded', 'The DRD has been awarded a significant research grant to advance educational technology...', 'DRD receives major funding for educational research initiatives.', 'images/news1.jpg', 'Dr. John Smith', '2024-01-15', TRUE),
('International Collaboration Announced', 'We are pleased to announce a new partnership with leading research institutions...', 'DRD forms strategic partnerships with global research centers.', 'images/news2.jpg', 'Prof. Maria Garcia', '2024-01-10', TRUE),
('Student Research Symposium', 'Annual student research symposium showcases innovative projects from our talented students...', 'Students present groundbreaking research at annual symposium.', 'images/news3.jpg', 'Dr. Robert Chen', '2024-01-05', FALSE);

INSERT INTO essential_cards (title, description, icon_class, button_text, button_url, sort_order) VALUES 
('Research Programs', 'Explore our diverse range of research programs and initiatives.', 'icon-research', 'View Programs', '#programs', 1),
('Publications', 'Access our latest research publications and academic papers.', 'icon-publications', 'Read More', '#publications', 2),
('Collaboration', 'Partner with us for innovative research and development projects.', 'icon-collaboration', 'Partner With Us', '#collaborate', 3);

INSERT INTO milestones (title, description, date_achieved, icon_class, sort_order) VALUES 
('100 Research Papers Published', 'Achieved milestone of publishing 100+ research papers in peer-reviewed journals.', '2023-12-01', 'icon-milestone', 1),
('5 New Research Centers', 'Established 5 new specialized research centers.', '2023-10-15', 'icon-center', 2),
('International Accreditation', 'Received international accreditation for research excellence.', '2023-08-20', 'icon-award', 3);

INSERT INTO centers (name, description, head_name, contact_email, contact_phone) VALUES 
('Center for Educational Technology', 'Focus on developing innovative educational technologies and digital learning solutions.', 'Dr. Sarah Johnson', 'cet@drd.edu', '+1234567890'),
('Center for Data Science Research', 'Advancing data science methodologies and applications in education.', 'Dr. Michael Brown', 'cdsr@drd.edu', '+1234567891'),
('Center for Sustainable Development', 'Researching sustainable solutions for educational institutions.', 'Dr. Emily Davis', 'csd@drd.edu', '+1234567892');

INSERT INTO services (title, description, icon_class, center_id) VALUES 
('Research Consultation', 'Expert consultation services for research projects and methodologies.', 'icon-consultation', 1),
('Data Analysis', 'Comprehensive data analysis and statistical services.', 'icon-analysis', 2),
('Training Programs', 'Professional development and training programs for researchers.', 'icon-training', 3),
('Grant Writing Support', 'Assistance with grant proposal writing and submission.', 'icon-grant', 1);

INSERT INTO bulletins (title, content, published_date) VALUES 
('Monthly Research Bulletin - January 2024', 'Highlights of this month\'s research activities and achievements...', '2024-01-01'),
('Annual Report 2023', 'Comprehensive review of DRD activities and accomplishments in 2023.', '2023-12-31'),
('Research Guidelines Update', 'Updated guidelines for research proposals and ethical considerations.', '2024-01-10');

INSERT INTO posters (title, description, image_url, event_date) VALUES 
('Research Symposium 2024', 'Annual research symposium showcasing student and faculty research.', 'images/poster1.jpg', '2024-02-15'),
('Innovation Expo', 'Exhibition of innovative projects and technologies developed at DRD.', 'images/poster2.jpg', '2024-03-20'),
('Academic Conference', 'International conference on educational research and development.', 'images/poster3.jpg', '2024-04-10');
