-- Create facilities table for DRD research facilities
CREATE TABLE IF NOT EXISTS `facilities` (
    `id` int NOT NULL AUTO_INCREMENT,
    `title` varchar(255) NOT NULL,
    `subtitle` varchar(255) DEFAULT NULL,
    `description` text NOT NULL,
    `image_url` varchar(255) NOT NULL,
    `sort_order` int DEFAULT 0,
    `status` enum('active','inactive') DEFAULT 'active',
    `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_status` (`status`),
    KEY `idx_sort_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample facilities
INSERT INTO `facilities` (`title`, `subtitle`, `description`, `image_url`, `sort_order`, `status`) VALUES
('Advanced Research Laboratory', 'State-of-the-art research facility', 'State-of-the-art research facility equipped with modern analytical instruments and equipment for conducting cutting-edge agricultural research experiments and analysis.', 'images/drd-lab.jpg', 1, 'active'),
('Field Research Center', 'Practical agricultural experiments', 'Extensive agricultural fields for conducting practical research, crop trials, and sustainable farming experiments in real-world conditions to validate laboratory findings.', 'images/drd-field.jpg', 2, 'active'),
('Technology Development Hub', 'Innovation and digital solutions', 'Innovation center focused on developing agricultural technologies, precision farming tools, and digital solutions to modernize farming practices and increase productivity.', 'images/drd-tech.jpg', 3, 'active'),
('Training & Extension Center', 'Knowledge transfer programs', 'Comprehensive training facility for farmers, researchers, and students offering hands-on workshops, seminars, and extension services to disseminate research findings.', 'images/drd-training.jpg', 4, 'active'),
('Expert Research Team', 'Scientists and researchers', 'Dedicated team of scientists, researchers, and agricultural experts committed to advancing knowledge and developing innovative solutions for agricultural challenges.', 'images/drd-team.jpg', 5, 'active'),
('Innovation Laboratory', 'Breakthrough technologies', 'Creative space for developing breakthrough agricultural technologies, testing new ideas, and fostering collaboration between researchers and industry partners.', 'images/drd-innovation.jpg', 6, 'active');
