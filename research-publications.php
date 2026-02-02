<?php
require_once 'header.php';
require_once 'db.php';

// Initialize database connection
$database = new Database();
$pdo = $database->getConnection();

// Get publication data
$publications = [];
$featured_publications = [];
$categories = [];
$years = [];

try {
    // Get publications from database
    $stmt = $pdo->prepare("SELECT * FROM publications ORDER BY publication_date DESC LIMIT 12");
    $stmt->execute();
    $publications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get categories
    $stmt = $pdo->prepare("SELECT DISTINCT category FROM publications WHERE category IS NOT NULL ORDER BY category");
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Get years
    $stmt = $pdo->prepare("SELECT DISTINCT YEAR(publication_date) as year FROM publications WHERE publication_date IS NOT NULL ORDER BY year DESC");
    $stmt->execute();
    $years = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Get featured publications
    $stmt = $pdo->prepare("SELECT * FROM publications WHERE featured = 1 ORDER BY publication_date DESC LIMIT 6");
    $stmt->execute();
    $featured_publications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    // Set empty arrays as fallback
    $publications = [];
    $featured_publications = [];
    $categories = [];
    $years = [];
}

// Sample data for demonstration if database is empty
if (empty($publications)) {
    $publications = [
        [
            'id' => 1,
            'title' => 'Advanced Crop Yield Optimization Using Machine Learning',
            'authors' => 'Dr. Maria Santos, Dr. John Martinez',
            'abstract' => 'This research explores the application of machine learning algorithms to optimize crop yields in various agricultural settings. Our methodology combines deep learning with traditional agricultural practices to achieve unprecedented results.',
            'publication_date' => '2024-01-15',
            'type' => 'Journal Article',
            'journal' => 'Agricultural Science Review',
            'tags' => 'machine learning,crop optimization,agriculture',
            'featured' => 1
        ],
        [
            'id' => 2,
            'title' => 'Sustainable Water Management in Rice Cultivation',
            'authors' => 'Dr. Anna Chen, Dr. Carlos Rodriguez',
            'abstract' => 'A comprehensive study on water management techniques for rice cultivation, focusing on sustainable practices that reduce water consumption while maintaining high yield levels.',
            'publication_date' => '2024-02-20',
            'type' => 'Conference Paper',
            'journal' => 'International Agricultural Conference',
            'tags' => 'water management,rice,sustainability',
            'featured' => 1
        ],
        [
            'id' => 3,
            'title' => 'Genetic Engineering for Disease-Resistant Crops',
            'authors' => 'Dr. David Kim, Dr. Lisa Thompson',
            'abstract' => 'This paper presents cutting-edge genetic engineering techniques to develop disease-resistant crop varieties, addressing food security challenges in modern agriculture.',
            'publication_date' => '2024-03-10',
            'type' => 'Journal Article',
            'journal' => 'Nature Biotechnology',
            'tags' => 'genetic engineering,disease resistance,food security',
            'featured' => 0
        ]
    ];
    $featured_publications = array_slice($publications, 0, 2);
    $categories = ['Machine Learning', 'Water Management', 'Genetic Engineering'];
    $years = ['2024', '2023', '2022'];
}
?>

<style>
html body {
    background-image: url('uploads/WEB-BG/BG4.jpg') !important;
    background-repeat: no-repeat !important;
    background-position: center center !important;
    background-attachment: fixed !important;
    background-size: cover !important;
    background-color: transparent !important;
    opacity: 1 !important;
    min-height: 100vh !important;
}

body {
    background-image: url('uploads/WEB-BG/BG4.jpg') !important;
    background-repeat: no-repeat !important;
    background-position: center center !important;
    background-attachment: fixed !important;
    background-size: cover !important;
    background-color: transparent !important;
    opacity: 1;
    min-height: 100vh;
}

body::before {
    display: none !important;
}

body::after {
    display: none !important;
}

html, body {
    height: 100%;
    margin: 0;
    padding: 0;
}

/* Research Publications Banner Styles */
.agro-bio-header {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    padding: 40px;
    margin: -20px -20px 40px -20px;
    border-radius: 0 0 20px 20px;
}

.agro-bio-header h1 {
    margin: 0;
    font-size: 28px;
    font-weight: 700;
}

.agro-bio-header p {
    margin: 10px 0 0;
    opacity: 0.9;
    text-align: justify;
    text-justify: inter-word;
}

.stats-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.stat-item {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    padding: 20px;
    text-align: center;
}

.stat-number {
    font-size: 24px;
    font-weight: 700;
    color: #90EE90;
}

.stat-label {
    font-size: 14px;
    opacity: 0.9;
    margin-top: 5px;
}

/* Main Content Styles */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.section--plain {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 16px;
    padding: 40px;
    margin-bottom: 30px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.section-title {
    font-size: 32px;
    font-weight: 700;
    color: #0f2a0f;
    margin-bottom: 30px;
    text-align: center;
    position: relative;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 4px;
    background: linear-gradient(90deg, #0f7a2a, #0b3b18);
    border-radius: 2px;
}

/* Publications Grid */
.publications-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}

.publication-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    cursor: pointer;
    border: 1px solid rgba(15, 122, 42, 0.1);
}

.publication-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
}

.publication-header {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    padding: 25px;
    position: relative;
}

.publication-type {
    font-size: 12px;
    opacity: 0.9;
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
}

.publication-title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 10px;
    line-height: 1.3;
}

.publication-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 14px;
    opacity: 0.9;
}

.publication-body {
    padding: 25px;
}

.publication-authors {
    font-size: 14px;
    color: #2c3e50;
    margin-bottom: 15px;
    line-height: 1.6;
    font-weight: 500;
    padding-bottom: 15px;
    border-bottom: 1px solid #e1e5e9;
}

.publication-abstract {
    font-size: 15px;
    color: #34495e;
    line-height: 1.8;
    margin-bottom: 20px;
}

.publication-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 20px;
}

.tag {
    background: linear-gradient(135deg, #e8f5e8, #c8e6c8);
    color: #0f7a2a;
    padding: 6px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
    border: 1px solid rgba(15, 122, 42, 0.2);
    box-shadow: 0 2px 8px rgba(15, 122, 42, 0.15);
    transition: all 0.3s ease;
}

.tag:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(15, 122, 42, 0.25);
}

.publication-actions {
    display: flex;
    gap: 10px;
    padding-top: 20px;
    border-top: 1px solid #e1e5e9;
}

/* Filter Section */
.filter-section {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.filter-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #0f2a0f;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.filter-group select,
.filter-group input {
    width: 100%;
    padding: 12px;
    border: 2px solid #e1e5e9;
    border-radius: 8px;
    font-size: 14px;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.filter-group select:focus,
.filter-group input:focus {
    outline: none;
    border-color: #0f7a2a;
    box-shadow: 0 0 0 3px rgba(15, 122, 42, 0.1);
    background: white;
}

/* Buttons */
.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    box-shadow: 0 4px 15px rgba(15, 122, 42, 0.3);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(15, 122, 42, 0.4);
}

.btn-secondary {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    color: #2c3e50;
    border: 2px solid #e1e5e9;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.btn-secondary:hover {
    transform: translateY(-2px);
    background: linear-gradient(135deg, #e9ecef, #dee2e6);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

/* Responsive Design */
@media (max-width: 768px) {
    .agro-bio-header {
        padding: 30px 20px;
    }

    .agro-bio-header h1 {
        font-size: 24px;
    }

    .agro-bio-header p {
        font-size: 16px;
    }

    .stats-overview {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    }

    .publications-grid {
        grid-template-columns: 1fr;
    }

    .filter-grid {
        grid-template-columns: 1fr;
    }

    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<!-- Research Publications Banner -->
<div class="agro-bio-header">
    <h1>RESEARCH PUBLICATIONS</h1>
    <p>Explore our extensive collection of research publications covering various fields of agricultural science and technology. The Department of Research and Development maintains a comprehensive database of scholarly works including journal articles, conference papers, book chapters, and theses that contribute to the advancement of agricultural knowledge and innovation.</p>
    
    <div class="stats-overview">
        <div class="stat-item">
            <div class="stat-number"><?php echo count($publications); ?></div>
            <div class="stat-label">Publications</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">25+</div>
            <div class="stat-label">Journals</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">15+</div>
            <div class="stat-label">Conferences</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">50+</div>
            <div class="stat-label">Researchers</div>
        </div>
    </div>
</div>

<div class="container">
    <!-- Filter Section -->
    <section class="filter-section">
        <h2 class="section-title">Filter Publications</h2>
        
        <div class="filter-grid">
            <div class="filter-group">
                <label for="year">Year</label>
                <select id="year">
                    <option value="">All Years</option>
                    <?php foreach ($years as $year): ?>
                        <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <label for="category">Category</label>
                <select id="category">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category; ?>"><?php echo $category; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <label for="type">Type</label>
                <select id="type">
                    <option value="">All Types</option>
                    <option value="journal">Journal Article</option>
                    <option value="conference">Conference Paper</option>
                    <option value="book">Book Chapter</option>
                    <option value="thesis">Thesis</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="search">Search</label>
                <input type="text" id="search" placeholder="Search publications...">
            </div>
        </div>
    </section>

    <!-- Featured Publications -->
    <?php if (!empty($featured_publications)): ?>
        <section class="section--plain">
            <h2 class="section-title">Featured Publications</h2>
            
            <div class="publications-grid">
                <?php foreach ($featured_publications as $publication): ?>
                    <div class="publication-card">
                        <div class="publication-header">
                            <div class="publication-type"><?php echo htmlspecialchars($publication['type'] ?? 'Journal Article'); ?></div>
                            <div class="publication-title"><?php echo htmlspecialchars($publication['title']); ?></div>
                            <div class="publication-meta">
                                <span><?php echo date('M Y', strtotime($publication['publication_date'])); ?></span>
                                <span><?php echo htmlspecialchars($publication['journal'] ?? 'Unknown'); ?></span>
                            </div>
                        </div>
                        <div class="publication-body">
                            <div class="publication-authors">
                                <strong>Authors:</strong> <?php echo htmlspecialchars($publication['authors']); ?>
                            </div>
                            <div class="publication-abstract">
                                <?php echo htmlspecialchars(substr($publication['abstract'], 0, 200) . '...'); ?>
                            </div>
                            <div class="publication-tags">
                                <?php 
                                $tags = !empty($publication['tags']) ? explode(',', $publication['tags']) : [];
                                foreach ($tags as $tag): ?>
                                    <span class="tag"><?php echo htmlspecialchars(trim($tag)); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="publication-actions">
                                <a href="#" class="btn btn-primary">
                                    <i class="fas fa-download"></i> Download PDF
                                </a>
                                <a href="#" class="btn btn-secondary">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- All Publications -->
    <section class="section--plain">
        <h2 class="section-title">All Publications</h2>
        
        <?php if (!empty($publications)): ?>
            <div class="publications-grid">
                <?php foreach ($publications as $publication): ?>
                    <div class="publication-card">
                        <div class="publication-header">
                            <div class="publication-type"><?php echo htmlspecialchars($publication['type'] ?? 'Journal Article'); ?></div>
                            <div class="publication-title"><?php echo htmlspecialchars($publication['title']); ?></div>
                            <div class="publication-meta">
                                <span><?php echo date('M Y', strtotime($publication['publication_date'])); ?></span>
                                <span><?php echo htmlspecialchars($publication['journal'] ?? 'Unknown'); ?></span>
                            </div>
                        </div>
                        <div class="publication-body">
                            <div class="publication-authors">
                                <strong>Authors:</strong> <?php echo htmlspecialchars($publication['authors']); ?>
                            </div>
                            <div class="publication-abstract">
                                <?php echo htmlspecialchars(substr($publication['abstract'], 0, 200) . '...'); ?>
                            </div>
                            <div class="publication-tags">
                                <?php 
                                $tags = !empty($publication['tags']) ? explode(',', $publication['tags']) : [];
                                foreach ($tags as $tag): ?>
                                    <span class="tag"><?php echo htmlspecialchars(trim($tag)); ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="publication-actions">
                                <a href="#" class="btn btn-primary">
                                    <i class="fas fa-download"></i> Download PDF
                                </a>
                                <a href="#" class="btn btn-secondary">
                                    <i class="fas fa-eye"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center" style="padding: 60px;">
                <h3 style="color: #666; margin-bottom: 20px;">No publications available at the moment.</h3>
                <p style="color: #999;">Please check back later for new research publications.</p>
            </div>
        <?php endif; ?>
    </section>
</div>

<script>
// Filter functionality
document.querySelectorAll('#year, #category, #type, #search').forEach(element => {
    element.addEventListener('change', filterPublications);
    element.addEventListener('input', filterPublications);
});

function filterPublications() {
    const year = document.getElementById('year').value;
    const category = document.getElementById('category').value;
    const type = document.getElementById('type').value;
    const search = document.getElementById('search').value.toLowerCase();

    const publications = document.querySelectorAll('.publication-card');
    
    publications.forEach(publication => {
        const title = publication.querySelector('.publication-title').textContent.toLowerCase();
        const authors = publication.querySelector('.publication-authors').textContent.toLowerCase();
        const abstract = publication.querySelector('.publication-abstract').textContent.toLowerCase();
        const tags = Array.from(publication.querySelectorAll('.tag')).map(item => item.textContent.toLowerCase());
        
        const matchesSearch = !search || title.includes(search) || authors.includes(search) || abstract.includes(search) || tags.some(tag => tag.includes(search));
        
        const metaText = publication.querySelector('.publication-meta').textContent;
        const matchesYear = !year || metaText.includes(year);
        const matchesType = !type || publication.querySelector('.publication-type').textContent.toLowerCase().includes(type);
        
        publication.style.display = matchesSearch && matchesYear && matchesType ? 'block' : 'none';
    });
}

// Button handlers
document.querySelectorAll('.btn-primary, .btn-secondary').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        console.log(this.textContent.trim() + ' clicked');
    });
});
</script>

<?php include 'footer.php'; ?>
