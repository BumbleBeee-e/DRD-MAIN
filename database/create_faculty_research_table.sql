-- Faculty Research Table for Published Research Papers
CREATE TABLE IF NOT EXISTS faculty_research (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(500) NOT NULL,
    author VARCHAR(200) NOT NULL,
    abstract TEXT NOT NULL,
    keywords TEXT,
    sdg_goals VARCHAR(500),
    publication_date DATE NOT NULL,
    journal VARCHAR(200),
    volume VARCHAR(50),
    issue VARCHAR(50),
    pages VARCHAR(20),
    doi VARCHAR(200),
    pdf_url VARCHAR(500),
    citation_count INT DEFAULT 0,
    status ENUM('published', 'draft', 'archived') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FULLTEXT(title, author, abstract, keywords, sdg_goals)
);

-- Create indexes for better search performance
CREATE INDEX idx_faculty_research_title ON faculty_research(title);
CREATE INDEX idx_faculty_research_author ON faculty_research(author);
CREATE INDEX idx_faculty_research_date ON faculty_research(publication_date);
CREATE INDEX idx_faculty_research_status ON faculty_research(status);
CREATE INDEX idx_faculty_research_sdg ON faculty_research(sdg_goals);

-- Insert sample data for testing
INSERT INTO faculty_research (title, author, abstract, keywords, sdg_goals, publication_date, journal, volume, issue, pages, doi, pdf_url, status) VALUES 
('Sustainable Agriculture and Food Security: A Comprehensive Review', 'Dr. Sarah Johnson', 'This comprehensive review examines the current state of sustainable agriculture practices and their impact on global food security. The study analyzes various agricultural innovations and their effectiveness in addressing climate change challenges while maintaining productivity.', 'sustainable agriculture, food security, climate change, agricultural innovation', 'SDG 2: Zero Hunger, SDG 13: Climate Action, SDG 15: Life on Land', '2024-01-15', 'Journal of Agricultural Science', 'Vol 45', 'No 2', '215-230', '10.1016/j.jasc.2024.01.015', 'uploads/research/papers/sustainable_agriculture.pdf', 'published'),

('Precision Farming Technologies: Enhancing Crop Yield and Resource Efficiency', 'Prof. Michael Chen', 'Precision farming technologies represent a paradigm shift in agricultural practices, utilizing GPS, IoT sensors, and data analytics to optimize resource allocation and maximize crop yields while minimizing environmental impact.', 'precision farming, IoT sensors, GPS, crop yield, resource efficiency, smart agriculture', 'SDG 2: Zero Hunger, SDG 9: Industry, Innovation, Infrastructure', '2024-02-20', 'International Journal of Agricultural Engineering', 'Vol 38', 'No 3', '450-465', '10.1016/j.ijae.2024.02.003', 'uploads/research/papers/precision_farming.pdf', 'published'),

('Climate-Resilient Crops: Breeding for Future Agricultural Challenges', 'Dr. Emily Rodriguez', 'Climate change poses significant challenges to traditional agricultural systems. This research explores advanced breeding techniques for developing climate-resilient crop varieties that can withstand extreme weather conditions and maintain productivity.', 'climate resilience, crop breeding, drought tolerance, heat stress, agricultural adaptation', 'SDG 13: Climate Action, SDG 2: Zero Hunger, SDG 15: Life on Land', '2024-03-10', 'Nature Climate Change', 'Vol 12', 'No 4', '789-805', '10.1038/nclimate.2024.03.010', 'uploads/research/papers/climate_resilient_crops.pdf', 'published'),

('Digital Transformation in Agricultural Extension Services', 'Dr. Robert Thompson', 'The integration of digital technologies in agricultural extension services has revolutionized knowledge transfer to farmers. This study evaluates the effectiveness of mobile apps, online platforms, and AI-powered advisory systems in improving agricultural productivity.', 'digital agriculture, extension services, mobile apps, AI advisory, knowledge transfer', 'SDG 9: Industry, Innovation, Infrastructure, SDG 4: Quality Education', '2024-04-05', 'Journal of Extension Education', 'Vol 67', 'No 1', '120-135', '10.1016/j.jee.2024.04.005', 'uploads/research/papers/digital_extension.pdf', 'published'),

('Water Management in Arid Regions: Innovative Conservation Strategies', 'Dr. Ahmed Hassan', 'Water scarcity in arid regions requires innovative conservation strategies. This research investigates traditional and modern water management techniques, including drip irrigation, rainwater harvesting, and desalination technologies for sustainable agriculture.', 'water management, arid regions, drip irrigation, rainwater harvesting, desalination', 'SDG 6: Clean Water and Sanitation, SDG 2: Zero Hunger, SDG 15: Life on Land', '2024-05-12', 'Water Resources Research', 'Vol 58', 'No 3', '340-355', '10.1016/j.wrr.2024.05.012', 'uploads/research/papers/water_management.pdf', 'published'),

'Biodiversity Conservation in Agricultural Landscapes', 'Dr. Lisa Park', 'Agricultural landscapes can support significant biodiversity when managed appropriately. This study examines the relationship between farming practices and biodiversity conservation, providing recommendations for creating wildlife-friendly agricultural systems.', 'biodiversity, conservation, agricultural landscapes, wildlife-friendly farming, ecosystem services', 'SDG 15: Life on Land, SDG 14: Life Below Water, SDG 2: Zero Hunger', '2024-06-18', 'Conservation Biology', 'Vol 42', 'No 2', '189-204', '10.1111/cobi.2024.06.018', 'uploads/research/papers/biodiversity_conservation.pdf', 'published'),

'Soil Health and Sustainable Farming Practices', 'Dr. James Wilson', 'Soil health is fundamental to sustainable agriculture. This research analyzes various soil management practices, including organic farming, cover cropping, and conservation tillage, and their impact on soil fertility and crop productivity.', 'soil health, sustainable farming, organic agriculture, cover cropping, conservation tillage', 'SDG 15: Life on Land, SDG 2: Zero Hunger, SDG 13: Climate Action', '2024-07-25', 'Soil Science Society of America Journal', 'Vol. 88', 'No 4', '567-582', '10.2136/j.saj.2024.07.025', 'uploads/research/papers/soil_health.pdf', 'published'),

'Agroecology: Integrating Traditional Knowledge with Modern Science', 'Dr. Maria Garcia', 'Agroecology combines traditional farming knowledge with modern scientific principles to create sustainable agricultural systems. This research evaluates agroecological practices and their effectiveness in achieving food sovereignty and environmental sustainability.', 'agroecology, traditional knowledge, food sovereignty, sustainable systems, integrated farming', 'SDG 2: Zero Hunger, SDG 12: Responsible Consumption, SDG 15: Life on Land', '2024-08-30', 'Agroecology and Sustainable Food Systems', 'Vol. 12', 'No 1', '45-60', '10.1016/j.afs.2024.08.030', 'uploads/research/papers/agroecology.pdf', 'published');
