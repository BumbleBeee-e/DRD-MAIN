<?php
require_once '../functions.php';

// Fetch accomplishments from database
function getPublicAccomplishments() {
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=drd_website', 'root', 'tau-drd');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $pdo->query("SELECT * FROM accomplishments ORDER BY date DESC, created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error fetching accomplishments: " . $e->getMessage());
        return [];
    }
}

$accomplishments = getPublicAccomplishments();
$categories = array_unique(array_column($accomplishments, 'category'));
$featured_accomplishments = array_filter($accomplishments, fn($a) => $a['featured']);
$total_impact = count($accomplishments);
$categories_count = count($categories);
$featured_count = count($featured_accomplishments);
?>

<?php include '../header.php'; ?>

<!-- Accomplishments Banner -->
<style>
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

/* Accomplishments Cards */
.accomplishment-card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    border: 1px solid #eee;
}

.accomplishment-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
}

.accomplishment-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.accomplishment-content {
    padding: 20px;
}

.accomplishment-category {
    display: inline-block;
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 10px;
}

.accomplishment-title {
    font-size: 18px;
    font-weight: 700;
    color: #0f2a0f;
    margin-bottom: 10px;
    line-height: 1.3;
}

.accomplishment-description {
    color: #666;
    line-height: 1.6;
    margin-bottom: 15px;
}

.accomplishment-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.accomplishment-date {
    color: #888;
    font-size: 14px;
}

.accomplishment-impact {
    background: #e8f5e8;
    color: #0f7a2a;
    padding: 4px 8px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
}

.accomplishment-tags {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 15px;
}

.tag {
    background: #f0f8f0;
    color: #0f7a2a;
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 500;
}

.featured-accomplishment {
    border: 2px solid #0f7a2a;
    position: relative;
}

.featured-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #0f7a2a;
    color: white;
    padding: 4px 8px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 700;
    z-index: 10;
}

/* Filter Section */
.filter-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 30px;
}

.filter-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 15px;
}

.filter-btn {
    background: white;
    border: 1px solid #ddd;
    padding: 8px 16px;
    border-radius: 20px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 14px;
}

.filter-btn:hover {
    background: #f0f8f0;
    border-color: #0f7a2a;
}

.filter-btn.active {
    background: #0f7a2a;
    color: white;
    border-color: #0f7a2a;
}

/* Slider */
.accomplishment-slider {
    position: relative;
    margin-bottom: 40px;
}

.slider-container {
    overflow: hidden;
    border-radius: 16px;
}

.slider-track {
    display: flex;
    transition: transform 0.3s ease;
}

.slider-controls {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 0 20px;
    pointer-events: none;
}

.slider-btn {
    background: rgba(15, 122, 42, 0.9);
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    pointer-events: all;
    transition: all 0.3s ease;
}

.slider-btn:hover {
    background: #0b3b18;
}
</style>

<div class="agro-bio-header">
    <h1>DRD Accomplishments</h1>
    <p>Celebrating excellence in research, innovation, extension services, and technology transfer at Tarlac Agricultural University</p>
    
    <div class="stats-overview">
        <div class="stat-item">
            <div class="stat-number"><?php echo $total_impact; ?></div>
            <div class="stat-label">Total Achievements</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo $categories_count; ?></div>
            <div class="stat-label">Categories</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo $featured_count; ?></div>
            <div class="stat-label">Featured</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Impact Rate</div>
        </div>
    </div>
</div>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="../index.php">Home</a> / <span>Accomplishments</span>
    </div>
    <h1 class="page-title">Accomplishments</h1>
    <p class="page-subtitle">Highlights of completed initiatives and outputs from DRD programs</p>
</div>

<div class="page-card">
    <!-- Featured Accomplishments Slider -->
    <div class="accomplishment-slider">
        <h2 style="margin-bottom: 20px; color: #0f2a0f;">Featured Achievements</h2>
        <div class="slider-container">
            <div class="slider-track" id="featuredSlider">
                <?php foreach ($featured_accomplishments as $accomplishment): ?>
                    <div style="min-width: 100%; padding: 0 10px;">
                        <div class="accomplishment-card featured-accomplishment">
                            <div class="featured-badge">FEATURED</div>
                            <img src="<?php echo htmlspecialchars($accomplishment['image_url']); ?>" alt="<?php echo htmlspecialchars($accomplishment['title']); ?>" class="accomplishment-image">
                            <div class="accomplishment-content">
                                <div class="accomplishment-category"><?php echo htmlspecialchars($accomplishment['category']); ?></div>
                                <h3 class="accomplishment-title"><?php echo htmlspecialchars($accomplishment['title']); ?></h3>
                                <p class="accomplishment-description"><?php echo htmlspecialchars($accomplishment['description']); ?></p>
                                <div class="accomplishment-meta">
                                    <span class="accomplishment-date"><?php echo date('F j, Y', strtotime($accomplishment['date'])); ?></span>
                                    <span class="accomplishment-impact"><?php echo htmlspecialchars($accomplishment['impact']); ?></span>
                                </div>
                                <div class="accomplishment-tags">
                                    <?php 
                                    $tags = explode(',', $accomplishment['tags']);
                                    foreach ($tags as $tag): 
                                        $tag = trim($tag);
                                        if ($tag): ?>
                                            <span class="tag"><?php echo htmlspecialchars($tag); ?></span>
                                        <?php endif; 
                                    endforeach; 
                                    ?>
                                </div>
                                <button class="btn" style="width: 100%;">View Details</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="slider-controls">
            <button class="slider-btn" onclick="slideFeatured(-1)">‹</button>
            <button class="slider-btn" onclick="slideFeatured(1)">›</button>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <h3 style="margin-bottom: 15px; color: #0f2a0f;">Filter by Category</h3>
        <div class="filter-buttons">
            <button class="filter-btn active" onclick="filterAccomplishments('all')">All</button>
            <?php foreach ($categories as $category): ?>
                <button class="filter-btn" onclick="filterAccomplishments('<?php echo strtolower(str_replace(' ', '-', $category)); ?>')">
                    <?php echo htmlspecialchars($category); ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- All Accomplishments Grid -->
    <div style="margin-top: 30px;">
        <h2 style="margin-bottom: 20px; color: #0f2a0f;">All Achievements</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 24px;" id="accomplishmentsGrid">
            <?php foreach ($accomplishments as $accomplishment): ?>
                <div class="accomplishment-card" data-category="<?php echo strtolower(str_replace(' ', '-', $accomplishment['category'])); ?>">
                    <?php if ($accomplishment['featured']): ?>
                        <div class="featured-badge">FEATURED</div>
                    <?php endif; ?>
                    <img src="<?php echo htmlspecialchars($accomplishment['image_url']); ?>" alt="<?php echo htmlspecialchars($accomplishment['title']); ?>" class="accomplishment-image">
                    <div class="accomplishment-content">
                        <div class="accomplishment-category"><?php echo htmlspecialchars($accomplishment['category']); ?></div>
                        <h3 class="accomplishment-title"><?php echo htmlspecialchars($accomplishment['title']); ?></h3>
                        <p class="accomplishment-description"><?php echo htmlspecialchars($accomplishment['description']); ?></p>
                        <div class="accomplishment-meta">
                            <span class="accomplishment-date"><?php echo date('F j, Y', strtotime($accomplishment['date'])); ?></span>
                            <span class="accomplishment-impact"><?php echo htmlspecialchars($accomplishment['impact']); ?></span>
                        </div>
                        <div class="accomplishment-tags">
                            <?php 
                            $tags = explode(',', $accomplishment['tags']);
                            foreach ($tags as $tag): 
                                $tag = trim($tag);
                                if ($tag): ?>
                                    <span class="tag"><?php echo htmlspecialchars($tag); ?></span>
                                <?php endif; 
                            endforeach; 
                            ?>
                        </div>
                        <button class="btn btn-secondary" style="width: 100%;">View Details</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Impact Summary -->
    <div style="margin-top: 40px; padding: 30px; background: linear-gradient(135deg, rgba(15,122,42,.10), rgba(11,59,24,.14)); border-radius: 16px; border: 1px solid rgba(0,0,0,.06);">
        <h3 style="margin-bottom: 20px; color: #0f2a0f;">Our Impact</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div style="text-align: center;">
                <div style="font-size: 32px; font-weight: 700; color: #0f7a2a;">15,000+</div>
                <div style="color: #666; margin-top: 5px;">Farmers Reached</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 32px; font-weight: 700; color: #0f7a2a;">₱10M+</div>
                <div style="color: #666; margin-top: 5px;">Economic Impact</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 32px; font-weight: 700; color: #0f7a2a;">25+</div>
                <div style="color: #666; margin-top: 5px;">Technologies Developed</div>
            </div>
            <div style="text-align: center;">
                <div style="font-size: 32px; font-weight: 700; color: #0f7a2a;">10+</div>
                <div style="color: #666; margin-top: 5px;">Partner Institutions</div>
            </div>
        </div>
    </div>
</div>

<script>
let currentSlide = 0;
const totalSlides = <?php echo count($featured_accomplishments); ?>;

function slideFeatured(direction) {
    const slider = document.getElementById('featuredSlider');
    currentSlide += direction;
    
    if (currentSlide < 0) currentSlide = totalSlides - 1;
    if (currentSlide >= totalSlides) currentSlide = 0;
    
    slider.style.transform = `translateX(-${currentSlide * 100}%)`;
}

function filterAccomplishments(category) {
    const cards = document.querySelectorAll('.accomplishment-card');
    const buttons = document.querySelectorAll('.filter-btn');
    
    // Update active button
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Filter cards
    cards.forEach(card => {
        if (category === 'all' || card.dataset.category === category) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Auto-rotate featured slider
setInterval(() => slideFeatured(1), 5000);
</script>

<?php include '../footer.php'; ?>
