-- Create accomplishments table for DRD admin system
-- Database: drd_website
USE drd_website;

CREATE TABLE IF NOT EXISTS accomplishments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    category VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    impact VARCHAR(255) NOT NULL,
    image_url VARCHAR(500),
    tags TEXT,
    featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample data to make the design visible
INSERT INTO accomplishments (title, description, category, date, impact, image_url, tags, featured) VALUES
('Sustainable Agriculture Innovation Award 2024', 'Received national recognition for developing drought-resistant rice varieties that increased yield by 40% in water-scarce regions through innovative breeding techniques.', 'Research Excellence', '2024-03-15', '10,000+ farmers benefited', 'uploads/COMPONENTS/ag.bio..jpg', 'Agriculture, Innovation, Sustainability', 1),
('Technology Transfer Excellence', 'Successfully commercialized 3 agricultural technologies through partnership with private sector, generating ₱5M in revenue and creating sustainable market pathways.', 'Technology Transfer', '2024-02-20', '₱5M revenue generated', 'uploads/COMPONENTS/RND.jpg', 'Technology, Commercialization, Partnership', 1),
('Community Extension Program Impact', 'Reached 5,000+ farmers through training programs on modern farming techniques and sustainable practices across 15 provinces.', 'Extension Services', '2024-01-10', '5,000+ farmers trained', 'uploads/WEB-BG/BG4.jpg', 'Extension, Training, Community', 0),
('International Research Collaboration', 'Established partnership with 5 international universities for joint research on climate-smart agriculture and food security initiatives.', 'International Collaboration', '2023-12-05', '5 university partnerships', 'uploads/WEB-BG/AB1.jpg', 'International, Research, Collaboration', 1),
('Student Research Excellence', '15 student research projects won national awards in agricultural innovation competitions, showcasing next-generation talent.', 'Student Achievement', '2023-11-15', '15 national awards', 'uploads/COMPONENTS/ag.bio..jpg', 'Students, Research, Awards', 0),
('Sustainable Development Goals Recognition', 'DRD programs aligned with UN SDGs received recognition from national government for environmental impact and social responsibility.', 'SDG Alignment', '2023-10-20', '8 SDGs addressed', 'uploads/COMPONENTS/RND.jpg', 'SDG, Sustainability, Environment', 1);
