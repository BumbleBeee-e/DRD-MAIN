<?php
require_once 'functions.php';

// Get all dynamic content for homepage
$carouselSlides = getCarouselSlides();
$latestNews = getLatestNews(5);
$essentialCards = getEssentialCards();
$milestones = getMilestones();
$bulletins = getBulletins(5);
$posters = getPosters(5);
$facilities = getFacilities();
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

.section--plain {
    background: transparent !important;
}

.section {
    background: transparent !important;
}

.carousel-content {
    position: absolute;
    bottom: 0;
    left: 0 !important;
    right: 0 !important;
    transform: none !important;
    width: 100% !important;
    max-width: none !important;
    text-align: center !important;
    padding: 40px 20px !important;
    box-sizing: border-box;
    z-index: 10;
    background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.4) 50%, transparent 100%);
}

.carousel-slide {
    position: relative;
    width: 100%;
    height: 500px;
    overflow: hidden;
}

.carousel-slide .carousel-content {
    left: 0 !important;
    right: 0 !important;
    transform: none !important;
    width: 100% !important;
}

.carousel-title {
    font-size: 36px;
    font-weight: bold;
    margin-bottom: 10px;
    text-align: center !important;
    color: #FFFFFF !important;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.8);
}

.carousel-description {
    font-size: 18px;
    margin-bottom: 20px;
    text-align: center !important;
    color: #FFFFFF !important;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.8);
}

.carousel-button {
    background: #FFFFFF !important;
    color: #333333 !important;
    padding: 12px 30px;
    text-decoration: none;
    border-radius: 4px;
    font-weight: bold;
    transition: all 0.3s ease;
    display: inline-block;
    text-align: center;
    border: 2px solid #FFFFFF;
}

.carousel-button:hover {
    background: transparent !important;
    color: #FFFFFF !important;
    border: 2px solid #FFFFFF;
}

.section-title--light {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    color: transparent;
    text-shadow: 0 2px 4px rgba(15, 122, 42, 0.3);
    font-weight: 700;
    font-size: 38px;
    letter-spacing: 0.5px;
}

.essential-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 24px;
    margin-top: 32px;
}

.card--stat {
    background: rgba(255, 255, 255, 0.95);
    border-radius: 16px;
    padding: 24px;
    text-align: center;
    box-shadow: 0 8px 32px rgba(15, 122, 42, 0.15);
    border: 1px solid rgba(15, 122, 42, 0.1);
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
}

.card--stat:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 40px rgba(15, 122, 42, 0.25);
    border-color: rgba(15, 122, 42, 0.2);
}

.card-icon--stat {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
    font-size: 24px;
    color: white;
    box-shadow: 0 4px 12px rgba(15, 122, 42, 0.3);
}

.card-title {
    font-size: 18px;
    font-weight: 600;
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    color: transparent;
    margin-bottom: 8px;
    letter-spacing: 0.3px;
}

.card-number {
    font-size: 32px;
    font-weight: 700;
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    color: transparent;
    margin-bottom: 8px;
    text-shadow: 0 2px 4px rgba(15, 122, 42, 0.2);
}

.card-description {
    font-size: 14px;
    color: #0f2a0f;
    font-weight: 500;
    line-height: 1.4;
    margin-top: 4px;
}

.card-icon--stat {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
    font-size: 28px;
    color: white;
    box-shadow: 0 4px 12px rgba(15, 122, 42, 0.3);
    transition: all 0.3s ease;
}

.card-icon--stat:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 16px rgba(15, 122, 42, 0.4);
}
</style>
<?php include 'header.php'; ?>

<!-- Homepage Banner -->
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
</style>

<div class="agro-bio-header">
    <h1>DEPARTMENT OF RESEARCH AND DEVELOPMENT</h1>
    <p>The Department of Research and Development (DRD) serves as the cornerstone of academic excellence and innovation at Tarlac Agricultural University, dedicated to advancing scientific knowledge, fostering cutting-edge research, and developing sustainable solutions for agricultural and technological challenges. DRD orchestrates comprehensive research programs, manages state-of-the-art laboratories, coordinates interdisciplinary collaborations, and drives the university's mission to become a premier research institution that contributes significantly to national development and global scientific advancement.</p>
    
    <div class="stats-overview">
        <div class="stat-item">
            <div class="stat-number"><?php echo count($facilities); ?></div>
            <div class="stat-label">Offices & Labs</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count($posters); ?></div>
            <div class="stat-label">TAU Researches</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count($milestones); ?></div>
            <div class="stat-label">Achievements</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count($bulletins); ?></div>
            <div class="stat-label">Updates</div>
        </div>
    </div>
</div>

<!-- Hero Carousel Section -->
<section class="hero-carousel">
    <?php if (!empty($carouselSlides)): ?>
        <?php foreach ($carouselSlides as $index => $slide): ?>
            <div class="carousel-slide <?php echo $index === 0 ? 'active' : ''; ?>">
                <img src="<?php echo asset_url($slide['image_url']); ?>" alt="<?php echo htmlspecialchars($slide['title']); ?>" class="carousel-image">
                <div class="carousel-content">
                    <h2 class="carousel-title"><?php echo htmlspecialchars($slide['title']); ?></h2>
                    <p class="carousel-description"><?php echo htmlspecialchars($slide['description']); ?></p>
                    <?php if (!empty($slide['button_text']) && !empty($slide['button_url'])): ?>
                        <a href="<?php echo htmlspecialchars($slide['button_url']); ?>" class="carousel-button">
                            <?php echo htmlspecialchars($slide['button_text']); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        
        <div class="carousel-controls">
            <button class="carousel-control prev">❮</button>
            <button class="carousel-control next">❯</button>
        </div>
        
        <div class="carousel-indicators">
            <?php foreach ($carouselSlides as $index => $slide): ?>
                <div class="carousel-indicator <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>"></div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="carousel-slide active">
            <img src="images/default-hero.jpg" alt="Welcome to DRD" class="carousel-image">
            <div class="carousel-content">
                <h2 class="carousel-title">Welcome to Department of Research and Development</h2>
                <p class="carousel-description">Leading innovation and excellence in educational research</p>
                <a href="#about" class="carousel-button">Learn More</a>
            </div>
        </div>
    <?php endif; ?>
</section>

<!-- DRD Introduction Section -->
<section class="section section--plain" style="background: #FFFFFF; border-radius: 20px; margin: 40px 0; padding: 60px 0; box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);">
    <div class="container">
        <!-- DRD Hero Section -->
        <div class="drd-hero" style="text-align: center; margin-bottom: 60px;">
            <div class="drd-hero-icon" style="width: 120px; height: 120px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 30px; box-shadow: 0 8px 24px rgba(15, 122, 42, 0.3);">
                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                    <path d="M9 11H3v10h6V11z"></path>
                    <path d="M21 5h-6v16h6V5z"></path>
                    <path d="M15 13h-6v8h6v-8z"></path>
                </svg>
            </div>
            <h1 class="drd-hero-title" style="font-size: 48px; font-weight: 700; color: white; margin-bottom: 20px; letter-spacing: 1px; text-shadow: 0 0 20px rgba(255, 255, 255, 0.6), 0 0 40px rgba(255, 255, 255, 0.3); filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));">
                Department of Research and Development
            </h1>
            <p class="drd-hero-subtitle" style="font-size: 20px; color: white; max-width: 800px; margin: 0 auto; line-height: 1.6; text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);">
                Leading innovation and excellence in agricultural research, technology development, and sustainable solutions for Tarlac Agricultural University and beyond.
            </p>
        </div>

        <!-- DRD Overview -->
        <div class="drd-overview" style="margin-bottom: 60px;">
            <div class="row" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                <div class="overview-card" style="background: linear-gradient(135deg, #0f7a2a, #0b3b18); padding: 30px; border-radius: 16px; border-left: 4px solid #0f7a2a; box-shadow: 0 8px 32px rgba(15, 122, 42, 0.25); transition: all 0.3s ease; color: white;">
                    <h3 style="font-size: 22px; font-weight: 600; color: white; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0f7a2a" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                        What is DRD?
                    </h3>
                    <p style="color: rgba(255, 255, 255, 0.9); line-height: 1.6; margin: 0;">
                        The Department of Research and Development (DRD) is the premier research arm of Tarlac Agricultural University, dedicated to advancing agricultural sciences, developing innovative technologies, and creating sustainable solutions for modern agriculture.
                    </p>
                </div>
                
                <div class="overview-card" style="background: linear-gradient(135deg, #0f7a2a, #0b3b18); padding: 30px; border-radius: 16px; border-left: 4px solid #0f7a2a; box-shadow: 0 8px 32px rgba(15, 122, 42, 0.25); transition: all 0.3s ease; color: white;">
                    <h3 style="font-size: 22px; font-weight: 600; color: white; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0f7a2a" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22,4 12,14.01 9,11.01"></polyline>
                        </svg>
                        Our Mission
                    </h3>
                    <p style="color: rgba(255, 255, 255, 0.9); line-height: 1.6; margin: 0;">
                        To conduct cutting-edge research, develop innovative agricultural technologies, and provide scientific solutions that enhance food security, promote sustainable agriculture, and improve the livelihoods of farming communities.
                    </p>
                </div>
                
                <div class="overview-card" style="background: linear-gradient(135deg, #0f7a2a, #0b3b18); padding: 30px; border-radius: 16px; border-left: 4px solid #0f7a2a; box-shadow: 0 8px 32px rgba(15, 122, 42, 0.25); transition: all 0.3s ease; color: white;">
                    <h3 style="font-size: 22px; font-weight: 600; color: white; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#0f7a2a" stroke-width="2">
                            <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                            <path d="M2 17l10 5 10-5"></path>
                            <path d="M2 12l10 5 10-5"></path>
                        </svg>
                        Our Vision
                    </h3>
                    <p style="color: rgba(255, 255, 255, 0.9); line-height: 1.6; margin: 0;">
                        To be a leading center of excellence in agricultural research and development, recognized for innovative solutions that transform agriculture and contribute to global food security and sustainable development.
                    </p>
                </div>
            </div>
        </div>

        <!-- DRD Photo Grid -->
        
        <!-- Key Responsibilities -->
        <div class="drd-responsibilities" style="margin-top: 40px;">
            <h2 style="text-align: center; font-size: 32px; font-weight: 600; color: white; margin-bottom: 40px; text-shadow: 0 0 20px rgba(255, 255, 255, 0.6), 0 0 40px rgba(255, 255, 255, 0.3); filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));">
                Key Responsibilities
            </h2>
            <div class="responsibilities-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                <div class="responsibility-item" style="display: flex; align-items: flex-start; gap: 15px; padding: 20px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border: 1px solid rgba(15, 122, 42, 0.5); border-radius: 12px; border-left: 3px solid #0f7a2a; transition: all 0.3s ease; color: white;">
                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M9 11H3v10h6V11z"></path>
                            <path d="M21 5h-6v16h6V5z"></path>
                            <path d="M15 13h-6v8h6v-8z"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 style="margin: 0 0 8px; font-size: 16px; font-weight: 600; color: white;">Research & Development</h4>
                        <p style="margin: 0; font-size: 14px; color: rgba(255, 255, 255, 0.9); line-height: 1.5;">Conduct cutting-edge agricultural research and develop innovative technologies</p>
                    </div>
                </div>

                <div class="responsibility-item" style="display: flex; align-items: flex-start; gap: 15px; padding: 20px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border: 1px solid rgba(15, 122, 42, 0.5); border-radius: 12px; border-left: 3px solid #0f7a2a; transition: all 0.3s ease; color: white;">
                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 style="margin: 0 0 8px; font-size: 16px; font-weight: 600; color: white;">Extension Services</h4>
                        <p style="margin: 0; font-size: 14px; color: rgba(255, 255, 255, 0.9); line-height: 1.5;">Disseminate research findings and provide training to farmers and stakeholders</p>
                    </div>
                </div>

                <div class="responsibility-item" style="display: flex; align-items: flex-start; gap: 15px; padding: 20px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border: 1px solid rgba(15, 122, 42, 0.5); border-radius: 12px; border-left: 3px solid #0f7a2a; transition: all 0.3s ease; color: white;">
                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                            <path d="M2 17l10 5 10-5"></path>
                            <path d="M2 12l10 5 10-5"></path>
                        </svg>
                    </div>
                    <div>
                        <h4 style="margin: 0 0 8px; font-size: 16px; font-weight: 600; color: white;">Technology Transfer</h4>
                        <p style="margin: 0; font-size: 14px; color: rgba(255, 255, 255, 0.9); line-height: 1.5;">Facilitate adoption of innovative technologies and best practices</p>
                    </div>
                </div>

                <div class="responsibility-item" style="display: flex; align-items: flex-start; gap: 15px; padding: 20px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border: 1px solid rgba(15, 122, 42, 0.5); border-radius: 12px; border-left: 3px solid #0f7a2a; transition: all 0.3s ease; color: white;">
                    <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14,2 14,8 20,8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                        </svg>
                    </div>
                    <div>
                        <h4 style="margin: 0 0 8px; font-size: 16px; font-weight: 600; color: white;">Publication & Documentation</h4>
                        <p style="margin: 0; font-size: 14px; color: rgba(255, 255, 255, 0.9); line-height: 1.5;">Publish research papers and document scientific findings</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Accomplishments Slider -->
<section class="section section--plain" style="background: linear-gradient(135deg, rgba(15, 122, 42, 0.05), rgba(11, 59, 24, 0.1)); padding: 80px 0; position: relative; overflow: hidden;">
    <div class="container">
        <!-- Animated Background Elements -->
        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; overflow: hidden; z-index: 0;">
            <div style="position: absolute; top: 15%; left: 8%; width: 180px; height: 180px; background: radial-gradient(circle, rgba(15, 122, 42, 0.08), transparent); border-radius: 50%; animation: float 7s ease-in-out infinite;"></div>
            <div style="position: absolute; top: 70%; right: 12%; width: 120px; height: 120px; background: radial-gradient(circle, rgba(11, 59, 24, 0.06), transparent); border-radius: 50%; animation: float 9s ease-in-out infinite reverse;"></div>
            <div style="position: absolute; bottom: 25%; left: 20%; width: 80px; height: 80px; background: radial-gradient(circle, rgba(15, 122, 42, 0.04), transparent); border-radius: 50%; animation: float 6s ease-in-out infinite 1s;"></div>
        </div>
        
        <div style="position: relative; z-index: 1;">
            <div class="section-head" style="text-align: center; margin-bottom: 60px;">
                <h2 style="font-size: 42px; font-weight: 700; color: white; margin-bottom: 20px; text-shadow: 0 0 20px rgba(255, 255, 255, 0.6), 0 0 40px rgba(255, 255, 255, 0.3); filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));">
                    🏆 Featured Achievements
                </h2>
                <p style="font-size: 18px; color: white; max-width: 600px; margin: 0 auto; line-height: 1.6; text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);">
                    Celebrating our most impactful accomplishments and breakthrough innovations in agricultural research and development
                </p>
            </div>

            <!-- Featured Accomplishments Slider -->
            <div class="featured-slider-container">
                <div class="slider-wrapper">
                    <div class="slider-track" id="sliderTrack">
                        <?php
                        // Fetch featured accomplishments from database
                        try {
                            $pdo = new PDO('mysql:host=localhost;dbname=drd_website', 'root', 'tau-drd');
                            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                            $stmt = $pdo->query("SELECT * FROM accomplishments WHERE featured = 1 ORDER BY date DESC, created_at DESC");
                            $featured_accomplishments = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            
                            if (empty($featured_accomplishments)) {
                                // Show default achievements if no featured ones exist
                                $featured_accomplishments = [
                                    [
                                        'id' => 1,
                                        'title' => 'Innovative Rice Varieties Development',
                                        'description' => 'Successfully developed and released 3 new high-yield rice varieties resistant to major diseases',
                                        'category' => 'Research Excellence',
                                        'date' => '2024-01-15',
                                        'impact' => '50,000+ farmers benefited',
                                        'image_url' => 'uploads/accomplishments/rice-research.jpg',
                                        'tags' => 'Agriculture, Innovation, Rice'
                                    ],
                                    [
                                        'id' => 2,
                                        'title' => 'Sustainable Farming Training Program',
                                        'description' => 'Conducted comprehensive training programs reaching over 10,000 farmers in sustainable practices',
                                        'category' => 'Extension Services',
                                        'date' => '2024-02-20',
                                        'impact' => '10,000+ farmers trained',
                                        'image_url' => 'uploads/accomplishments/training.jpg',
                                        'tags' => 'Training, Extension, Sustainability'
                                    ]
                                ];
                            }
                            
                            foreach ($featured_accomplishments as $index => $accomplishment):
                        ?>
                            <div class="slide-item" data-index="<?php echo $index; ?>">
                                <div class="slide-content">
                                    <div class="slide-image">
                                        <?php if ($accomplishment['image_url']): ?>
                                            <img src="<?php echo htmlspecialchars($accomplishment['image_url']); ?>" 
                                                 alt="<?php echo htmlspecialchars($accomplishment['title']); ?>"
                                                 loading="lazy">
                                        <?php else: ?>
                                            <div class="no-image-placeholder">
                                                <span style="font-size: 48px;">🏆</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="slide-info">
                                        <div class="slide-category">
                                            <?php echo htmlspecialchars($accomplishment['category']); ?>
                                        </div>
                                        <h3 class="slide-title">
                                            <?php echo htmlspecialchars($accomplishment['title']); ?>
                                        </h3>
                                        <p class="slide-description">
                                            <?php echo htmlspecialchars($accomplishment['description']); ?>
                                        </p>
                                        <div class="slide-meta">
                                            <div class="slide-date">
                                                📅 <?php echo date('F j, Y', strtotime($accomplishment['date'])); ?>
                                            </div>
                                            <div class="slide-impact">
                                                📈 <?php echo htmlspecialchars($accomplishment['impact']); ?>
                                            </div>
                                        </div>
                                        <?php if ($accomplishment['tags']): ?>
                                            <div class="slide-tags">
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
                                        <?php endif; ?>
                                        <div class="slide-actions">
                                            <a href="header_comp/accomplishments.php#accomplishment-<?php echo $accomplishment['id']; ?>" 
                                               class="btn-slide btn-primary">
                                                Learn More
                                            </a>
                                            <button class="btn-slide btn-secondary" onclick="openAccomplishmentModal(<?php echo $accomplishment['id']; ?>)">
                                                View Details
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php 
                            endforeach;
                        } catch (Exception $e) {
                            echo '<div class="error-message">Error loading accomplishments: ' . htmlspecialchars($e->getMessage()) . '</div>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Slider Controls -->
                <div class="slider-controls">
                    <button class="slider-btn slider-prev" id="prevBtn" aria-label="Previous slide">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M15 18l-6-6 6-6"/>
                        </svg>
                    </button>
                    <button class="slider-btn slider-next" id="nextBtn" aria-label="Next slide">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 18l6-6-6-6"/>
                        </svg>
                    </button>
                </div>

                <!-- Slider Indicators -->
                <div class="slider-indicators" id="sliderIndicators">
                    <?php foreach ($featured_accomplishments as $index => $accomplishment): ?>
                        <button class="indicator" data-index="<?php echo $index; ?>" aria-label="Go to slide <?php echo $index + 1; ?>"></button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Accomplishment Details Modal -->
<div id="accomplishmentModal" class="accomplishment-modal">
    <div class="modal-overlay" onclick="closeAccomplishmentModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">Accomplishment Details</h2>
            <button class="modal-close" onclick="closeAccomplishmentModal()" aria-label="Close modal">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="modal-body" id="modalBody">
            <!-- Content will be dynamically loaded here -->
            <div class="loading-spinner">
                <div class="spinner"></div>
                <p>Loading accomplishment details...</p>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" onclick="closeAccomplishmentModal()">Close</button>
            <a href="header_comp/accomplishments.php" class="btn btn-primary">View All Accomplishments</a>
        </div>
    </div>
</div>

<!-- AGRO-BIOSYSTEM Section -->
<section class="section section--plain" style="background: linear-gradient(135deg, rgba(15, 122, 42, 0.03), rgba(11, 59, 24, 0.08)); padding: 80px 0; position: relative; overflow: hidden;">
    <div class="container">
        <!-- Animated Background Elements -->
        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; overflow: hidden; z-index: 0;">
            <div style="position: absolute; top: 10%; left: 5%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(15, 122, 42, 0.1), transparent); border-radius: 50%; animation: float 6s ease-in-out infinite;"></div>
            <div style="position: absolute; top: 60%; right: 10%; width: 150px; height: 150px; background: radial-gradient(circle, rgba(11, 59, 24, 0.08), transparent); border-radius: 50%; animation: float 8s ease-in-out infinite reverse;"></div>
            <div style="position: absolute; bottom: 20%; left: 15%; width: 100px; height: 100px; background: radial-gradient(circle, rgba(15, 122, 42, 0.06), transparent); border-radius: 50%; animation: float 7s ease-in-out infinite 2s;"></div>
        </div>
        
        <div style="position: relative; z-index: 1;">
            <!-- Section Header -->
            <div class="text-center" style="margin-bottom: 60px;">
                <div style="display: inline-flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border-radius: 50%; display: flex; align-items: center; justify-content: center; animation: pulse 2s ease-in-out infinite;">
                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                            <path d="M2 17l10 5 10-5"></path>
                            <path d="M2 12l10 5 10-5"></path>
                        </svg>
                    </div>
                    <div style="text-align: left;">
                        <h2 style="font-size: 42px; font-weight: 700; color: white; margin: 0; text-shadow: 0 0 20px rgba(255, 255, 255, 0.6), 0 0 40px rgba(255, 255, 255, 0.3); filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));">AGRO-BIOSYSTEM</h2>
                        <p style="font-size: 18px; color: white; margin: 5px 0 0; text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);">Innovative Agricultural Solutions</p>
                    </div>
                </div>
            </div>

            <!-- Hero Content -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; margin-bottom: 60px;">
                <div>
                    <h3 style="font-size: 28px; font-weight: 600; color: white; margin-bottom: 20px; text-shadow: 0 0 20px rgba(255, 255, 255, 0.6), 0 0 40px rgba(255, 255, 255, 0.3); filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));">Transforming Agriculture Through Innovation</h3>
                    <p style="font-size: 16px; line-height: 1.8; color: white; margin-bottom: 30px; text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);">
                        Our Agro-Biosystem initiative represents a holistic approach to agricultural research and development, integrating cutting-edge technologies with traditional farming practices. We focus on creating sustainable, efficient, and environmentally friendly solutions that address the challenges of modern agriculture while preserving our natural ecosystems.
                    </p>
                    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 200px;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                        <polyline points="22,4 12,14.01 9,11.01"></polyline>
                                    </svg>
                                </div>
                                <div>
                                    <h4 style="margin: 0; font-size: 16px; font-weight: 600; color: #0f2a0f;">Advanced Research</h4>
                                    <p style="margin: 0; font-size: 14px; color: #666;">State-of-the-art laboratories and facilities</p>
                                </div>
                            </div>
                        </div>
                        <div style="flex: 1; min-width: 200px;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px;">
                                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                        <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                                        <path d="M2 17l10 5 10-5"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 style="margin: 0; font-size: 16px; font-weight: 600; color: #0f2a0f;">Sustainable Practices</h4>
                                    <p style="margin: 0; font-size: 14px; color: #666;">Eco-friendly farming methodologies</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <div style="position: relative; border-radius: 20px; overflow: hidden; box-shadow: 0 20px 40px rgba(15, 122, 42, 0.15); transform: perspective(1000px) rotateY(-5deg); transition: transform 0.3s ease;">
                        <img src="uploads/WEB-BG/AB1.jpg" alt="Agro-Biosystem" style="width: 100%; height: 400px; object-fit: cover;">
                        <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(15, 122, 42, 0.3), rgba(11, 59, 24, 0.1));"></div>
                        <div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 30px; background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent); color: white;">
                            <h4 style="margin: 0 0 10px; font-size: 20px; font-weight: 600;">Innovation Meets Tradition</h4>
                            <p style="margin: 0; font-size: 14px; opacity: 0.9;">Bridging cutting-edge technology with sustainable agricultural practices</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Key Features Grid -->
            <div style="margin-bottom: 50px;">
                <h3 style="font-size: 24px; font-weight: 600; color: white; margin-bottom: 30px; text-align: center; text-shadow: 0 0 20px rgba(255, 255, 255, 0.6), 0 0 40px rgba(255, 255, 255, 0.3); filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));">Key Features & Capabilities</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                    <div style="background: white; border-radius: 16px; padding: 30px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); transition: all 0.3s ease; text-align: center;" 
                         onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 40px rgba(0, 0, 0, 0.15)';" 
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 0, 0, 0.1)';">
                        <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 10px 25px rgba(15, 122, 42, 0.2);">
                            <svg width="35" height="35" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                                <path d="M2 17l10 5 10-5"></path>
                                <path d="M2 12l10 5 10-5"></path>
                            </svg>
                        </div>
                        <h4 style="margin: 0 0 15px; font-size: 18px; font-weight: 600; color: #0f2a0f;">Advanced Research</h4>
                        <p style="margin: 0; font-size: 14px; color: #666; line-height: 1.6;">Cutting-edge laboratories equipped with modern analytical instruments for agricultural research and development.</p>
                    </div>
                    
                    <div style="background: white; border-radius: 16px; padding: 30px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); transition: all 0.3s ease; text-align: center;" 
                         onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 40px rgba(0, 0, 0, 0.15)';" 
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 0, 0, 0.1)';">
                        <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 10px 25px rgba(15, 122, 42, 0.2);">
                            <svg width="35" height="35" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                                <polyline points="22,4 12,14.01 9,11.01"></polyline>
                            </svg>
                        </div>
                        <h4 style="margin: 0 0 15px; font-size: 18px; font-weight: 600; color: #0f2a0f;">Sustainable Practices</h4>
                        <p style="margin: 0; font-size: 14px; color: #666; line-height: 1.6;">Eco-friendly farming methodologies that preserve natural ecosystems while maximizing agricultural productivity.</p>
                    </div>
                    
                    <div style="background: white; border-radius: 16px; padding: 30px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); transition: all 0.3s ease; text-align: center;" 
                         onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 40px rgba(0, 0, 0, 0.15)';" 
                         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 10px 30px rgba(0, 0, 0, 0.1)';">
                        <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 10px 25px rgba(15, 122, 42, 0.2);">
                            <svg width="35" height="35" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="9" y1="9" x2="15" y2="9"></line>
                                <line x1="9" y1="15" x2="15" y2="15"></line>
                            </svg>
                        </div>
                        <h4 style="margin: 0 0 15px; font-size: 18px; font-weight: 600; color: #0f2a0f;">Technology Integration</h4>
                        <p style="margin: 0; font-size: 14px; color: #666; line-height: 1.6;">Precision farming tools and digital solutions that modernize agricultural practices and increase efficiency.</p>
                    </div>
                </div>
            </div>

            <!-- Call to Action -->
            <div style="text-align: center;">
                <a href="agro-bio.php" class="btn" style="background: linear-gradient(135deg, #0f7a2a, #0b3b18); color: white; text-decoration: none; padding: 15px 40px; border-radius: 50px; font-size: 16px; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 8px 25px rgba(15, 122, 42, 0.3); display: inline-flex; align-items: center; gap: 10px;">
                    Explore Complete Agro-Biosystem
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12,5 19,12 12,19"></polyline>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Explore Our Research Facilities Section -->
<section class="section" style="background: linear-gradient(135deg, rgba(15, 122, 42, 0.02), rgba(11, 59, 24, 0.05)); padding: 80px 0; position: relative;">
    <div class="container">
        <div class="drd-photo-section">
            <h2 style="text-align: center; font-size: 32px; font-weight: 600; color: white; margin-bottom: 40px; text-shadow: 0 0 20px rgba(255, 255, 255, 0.6), 0 0 40px rgba(255, 255, 255, 0.3); filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));">
                Explore Our Research Facilities
            </h2>
            <div class="photo-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px;">
                <?php if (!empty($facilities)): ?>
                    <?php foreach ($facilities as $facility): ?>
                        <div class="photo-card" style="position: relative; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15); cursor: pointer; transition: all 0.3s ease; background: linear-gradient(135deg, #0f7a2a, #0b3b18); border: 1px solid rgba(15, 122, 42, 0.5);" onclick="openDRDModal('facility-<?php echo $facility['id']; ?>', '<?php echo htmlspecialchars($facility['title']); ?>', '<?php echo htmlspecialchars($facility['description']); ?>', '<?php echo asset_url($facility['image_url']); ?>');">
                            <img src="<?php echo asset_url($facility['image_url']); ?>" alt="<?php echo htmlspecialchars($facility['title']); ?>" style="width: 100%; height: 200px; object-fit: cover;">
                            <div class="photo-overlay" style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent); padding: 20px; color: white;">
                                <h4 style="margin: 0; font-size: 18px; font-weight: 600;"><?php echo htmlspecialchars($facility['title']); ?></h4>
                                <p style="margin: 5px 0 0; font-size: 14px; opacity: 0.9;"><?php echo htmlspecialchars($facility['subtitle'] ?? 'Advanced research facility'); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Default facilities if database is empty -->
                    <div class="photo-card" style="position: relative; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15); background: linear-gradient(135deg, #0f7a2a, #0b3b18); border: 1px solid rgba(15, 122, 42, 0.5);">
                        <img src="images/default-facility.jpg" alt="Research Facility" style="width: 100%; height: 200px; object-fit: cover;">
                        <div class="photo-overlay" style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent); padding: 20px; color: white;">
                            <h4 style="margin: 0; font-size: 18px; font-weight: 600;">Advanced Research Laboratory</h4>
                            <p style="margin: 5px 0 0; font-size: 14px; opacity: 0.9;">State-of-the-art research facility</p>
                        </div>
                    </div>
                    <div class="photo-card" style="position: relative; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15); background: linear-gradient(135deg, #0f7a2a, #0b3b18); border: 1px solid rgba(15, 122, 42, 0.5);">
                        <img src="images/default-facility.jpg" alt="Research Facility" style="width: 100%; height: 200px; object-fit: cover;">
                        <div class="photo-overlay" style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent); padding: 20px; color: white;">
                            <h4 style="margin: 0; font-size: 18px; font-weight: 600;">Innovation Center</h4>
                            <p style="margin: 5px 0 0; font-size: 14px; opacity: 0.9;">Cutting-edge technology hub</p>
                        </div>
                    </div>
                    <div class="photo-card" style="position: relative; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15); background: linear-gradient(135deg, #0f7a2a, #0b3b18); border: 1px solid rgba(15, 122, 42, 0.5);">
                        <img src="images/default-facility.jpg" alt="Research Facility" style="width: 100%; height: 200px; object-fit: cover;">
                        <div class="photo-overlay" style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent); padding: 20px; color: white;">
                            <h4 style="margin: 0; font-size: 18px; font-weight: 600;">Sustainable Agriculture Lab</h4>
                            <p style="margin: 5px 0 0; font-size: 14px; opacity: 0.9;">Eco-friendly research space</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<style>
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.05); }
}

/* Featured Accomplishments Slider Styles */
.featured-slider-container {
    position: relative;
    max-width: 1200px;
    margin: 0 auto;
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(15, 122, 42, 0.15);
}

.slider-wrapper {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
}

.slider-track {
    display: flex;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.slide-item {
    min-width: 100%;
    padding: 40px;
    background: linear-gradient(135deg, rgba(15, 122, 42, 0.02), rgba(11, 59, 24, 0.05));
}

.slide-content {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 40px;
    align-items: center;
    min-height: 400px;
}

.slide-image {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(15, 122, 42, 0.2);
    aspect-ratio: 16/9;
}

.slide-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.6s ease;
}

.slide-item:hover .slide-image img {
    transform: scale(1.05);
}

.no-image-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 48px;
}

.slide-info {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.slide-category {
    display: inline-block;
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    width: fit-content;
}

.stat-label {
    font-size: 14px;
    font-weight: 600;
    color: white;
    text-transform: uppercase;
    letter-spacing: 1px;
    opacity: 0.9;
}

.slide-title {
    font-size: 32px;
    font-weight: 700;
    color: #0f2a0f;
    margin: 0;
    line-height: 1.2;
}

.slide-description {
    font-size: 16px;
    color: #666;
    line-height: 1.6;
    margin: 0;
}

.slide-meta {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
}

.slide-date,
.slide-impact {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 500;
    color: #0f2a0f;
}

.slide-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.tag {
    background: #e3f2fd;
    color: #1976d2;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
}

.slide-actions {
    display: flex;
    gap: 15px;
    margin-top: 10px;
}

.btn-slide {
    padding: 12px 24px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-primary {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(15, 122, 42, 0.3);
}

.btn-secondary {
    background: #f8f9fa;
    color: #0f2a0f;
    border: 2px solid #e1e5e9;
}

.btn-secondary:hover {
    background: #e1e5e9;
    transform: translateY(-2px);
}

/* Slider Controls */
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
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background: white;
    border: 2px solid #e1e5e9;
    color: #0f2a0f;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    pointer-events: all;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.slider-btn:hover {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(15, 122, 42, 0.3);
}

.slider-btn:active {
    transform: scale(0.95);
}

/* Slider Indicators */
.slider-indicators {
    position: absolute;
    bottom: 20px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 12px;
    padding: 8px 16px;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 20px;
}

.indicator {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #0f7a2a;
    background: transparent;
    cursor: pointer;
    transition: all 0.3s ease;
}

.indicator.active {
    background: #0f7a2a;
    transform: scale(1.2);
}

.indicator:hover {
    background: rgba(15, 122, 42, 0.3);
}

/* Responsive Design */
@media (max-width: 1024px) {
    .slide-content {
        grid-template-columns: 1fr;
        gap: 30px;
        text-align: center;
    }
    
    .slide-image {
        max-width: 400px;
        margin: 0 auto;
    }
    
    .slide-title {
        font-size: 28px;
    }
    
    .slide-meta {
        justify-content: center;
    }
    
    .slide-actions {
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .slide-item {
        padding: 30px 20px;
    }
    
    .slide-title {
        font-size: 24px;
    }
    
    .slide-description {
        font-size: 14px;
    }
    
    .slider-controls {
        padding: 0 10px;
    }
    
    .slider-btn {
        width: 40px;
        height: 40px;
    }
    
    .slide-actions {
        flex-direction: column;
        align-items: center;
    }
    
    .btn-slide {
        width: 100%;
        justify-content: center;
    }
}

/* Accomplishment Modal Styles */
.accomplishment-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 1000;
    animation: fadeIn 0.3s ease;
}

.accomplishment-modal.active {
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(5px);
}

.modal-content {
    position: relative;
    background: white;
    max-width: 1200px;
    width: 95%;
    max-height: 85vh;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
    animation: slideUp 0.3s ease;
    aspect-ratio: 16/9;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 25px 30px;
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
}

.modal-title {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
}

.modal-close {
    width: 40px;
    height: 40px;
    border: none;
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.modal-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: scale(1.1);
}

.modal-body {
    padding: 30px;
    max-height: 60vh;
    overflow-y: auto;
}

.modal-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 30px;
    background: #f8f9fa;
    border-top: 1px solid #e1e5e9;
}

.loading-spinner {
    text-align: center;
    padding: 40px;
}

.spinner {
    width: 40px;
    height: 40px;
    border: 4px solid #f3f3f3;
    border-top: 4px solid #0f7a2a;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin: 0 auto 20px;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from { transform: scale(0.9); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Additional modal centering fixes */
.accomplishment-modal[style*="block"] {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

.accomplishment-modal[style*="block"] .modal-overlay {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    width: 100% !important;
    height: 100% !important;
}

.accomplishment-modal[style*="block"] .modal-content {
    position: relative !important;
    margin: 0 auto !important;
    max-width: 1200px !important;
    width: 95% !important;
    max-height: 85vh !important;
    border-radius: 20px !important;
    aspect-ratio: 16/9 !important;
}
</style>

<!-- Key Responsibilities -->
<section class="section section--plain">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 class="section-title section-title--left" style="color: white; text-shadow: 0 0 20px rgba(255, 255, 255, 0.6), 0 0 40px rgba(255, 255, 255, 0.3); filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));">Latest News</h2>
                <p class="section-subtitle section-subtitle--left" style="color: white; text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);">Stay updated with our latest research activities and achievements</p>
            </div>
            <a class="btn btn-secondary" href="header_comp/news.php">View All</a>
        </div>
        
        <?php if (!empty($latestNews)): ?>
            <div class="news-slider drd-slider" data-items-mobile="1" data-items-tablet="2" data-items-desktop="3" data-gap="24" data-step="1">
                <div class="news-container">
                    <?php foreach ($latestNews as $news): ?>
                        <div class="news-item">
                            <article class="news-card">
                                <a class="news-card-media" href="header_comp/news-detail.php?id=<?php echo $news['id']; ?>">
                                    <?php if (!empty($news['image_url'])): ?>
                                        <img src="<?php echo asset_url($news['image_url']); ?>" alt="<?php echo htmlspecialchars($news['title']); ?>">
                                    <?php else: ?>
                                        <img src="images/default-news.jpg" alt="News">
                                    <?php endif; ?>
                                </a>
                                <div class="news-card-body">
                                    <div class="news-card-meta">
                                        <span class="meta-pill"><?php echo format_date($news['published_date']); ?></span>
                                        <?php if (!empty($news['author'])): ?>
                                            <span class="meta-text"><?php echo htmlspecialchars($news['author']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <h3 class="news-card-title">
                                        <a href="header_comp/news-detail.php?id=<?php echo $news['id']; ?>"><?php echo htmlspecialchars($news['title']); ?></a>
                                    </h3>
                                    <p class="news-card-excerpt"><?php echo truncate_text(strip_tags($news['content']), 130); ?></p>
                                    <div class="news-card-actions">
                                        <button class="btn btn-primary view-news-btn" 
                                                data-title="<?php echo htmlspecialchars($news['title'], ENT_QUOTES); ?>" 
                                                data-date="<?php echo htmlspecialchars(format_date($news['published_date']), ENT_QUOTES); ?>" 
                                                data-content="<?php echo htmlspecialchars($news['content'], ENT_QUOTES); ?>"
                                                data-author="<?php echo htmlspecialchars($news['author'] ?? '', ENT_QUOTES); ?>"
                                                data-image="<?php echo !empty($news['image_url']) ? htmlspecialchars(asset_url($news['image_url']), ENT_QUOTES) : 'images/default-news.jpg'; ?>"
                                                data-news-id="<?php echo $news['id']; ?>">
                                            Preview
                                        </button>
                                        <a href="header_comp/news-detail.php?id=<?php echo $news['id']; ?>" class="btn btn-secondary">Read Full</a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="slider-controls">
                    <button class="slider-control prev">❮</button>
                    <button class="slider-control next">❯</button>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center">
                <p>No news articles available at the moment.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Essential Cards Section -->
<section class="section section--alt">
    <div class="container">
        <h2 class="section-title" style="color: white; text-shadow: 0 0 20px rgba(255, 255, 255, 0.6), 0 0 40px rgba(255, 255, 255, 0.3); filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));">Our Focus Areas</h2>
        <p class="section-subtitle" style="color: white; text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);">Explore our key research and development initiatives</p>
        
        <?php if (!empty($essentialCards)): ?>
            <div class="essential-cards">
                <?php foreach ($essentialCards as $card): ?>
                    <div class="card" data-modal-title="<?php echo htmlspecialchars($card['title'], ENT_QUOTES); ?>" data-modal-body="<?php echo htmlspecialchars('<p>' . $card['description'] . '</p>', ENT_QUOTES); ?>"<?php if (!empty($card['button_url']) && !empty($card['button_text'])): ?> data-modal-link-url="<?php echo htmlspecialchars($card['button_url'], ENT_QUOTES); ?>" data-modal-link-text="<?php echo htmlspecialchars($card['button_text'], ENT_QUOTES); ?>"<?php endif; ?>>
                        <div class="card-icon">
                            <?php if (!empty($card['icon_class'])): ?>
                                <i class="<?php echo htmlspecialchars($card['icon_class']); ?>"></i>
                            <?php else: ?>
                                <span>📊</span>
                            <?php endif; ?>
                        </div>
                        <h3 class="card-title"><?php echo htmlspecialchars($card['title']); ?></h3>
                        <p class="card-description"><?php echo htmlspecialchars($card['description']); ?></p>
                        <?php if (!empty($card['button_text']) && !empty($card['button_url'])): ?>
                            <a href="<?php echo htmlspecialchars($card['button_url']); ?>" class="card-button">
                                <?php echo htmlspecialchars($card['button_text']); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center">
                <p>Focus areas information will be available soon.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Milestones Section -->
<section class="section section--plain">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 class="section-title section-title--left" style="color: white; text-shadow: 0 0 20px rgba(255, 255, 255, 0.6), 0 0 40px rgba(255, 255, 255, 0.3); filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));">Our Milestones</h2>
                <p class="section-subtitle section-subtitle--left" style="color: white; text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);">Celebrating our achievements and key moments</p>
            </div>
        </div>
        
        <?php if (!empty($milestones)): ?>
            <div class="milestones-slider drd-slider" data-items-mobile="1" data-items-tablet="2" data-items-desktop="3" data-gap="20" data-step="1">
                <div class="milestones-container">
                    <?php foreach ($milestones as $milestone): ?>
                        <div class="milestone-item">
                            <div class="milestone-card">
                                <div class="milestone-card-top">
                                    <div class="milestone-badge"><?php echo format_date($milestone['date_achieved'], 'Y'); ?></div>
                                    <div class="milestone-icon">
                                        <?php if (!empty($milestone['icon_class'])): ?>
                                            <i class="<?php echo htmlspecialchars($milestone['icon_class']); ?>"></i>
                                        <?php else: ?>
                                            <span>🏆</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <h3 class="milestone-title"><?php echo htmlspecialchars($milestone['title']); ?></h3>
                                <p class="milestone-description"><?php echo htmlspecialchars($milestone['description']); ?></p>
                                <div class="milestone-date"><?php echo format_date($milestone['date_achieved']); ?></div>
                                <div class="milestone-actions">
                                    <button class="btn btn-primary view-milestone-btn" 
                                            data-title="<?php echo htmlspecialchars($milestone['title'], ENT_QUOTES); ?>" 
                                            data-date="<?php echo htmlspecialchars(format_date($milestone['date_achieved']), ENT_QUOTES); ?>" 
                                            data-content="<?php echo htmlspecialchars($milestone['description'], ENT_QUOTES); ?>"
                                            data-icon="<?php echo !empty($milestone['icon_class']) ? htmlspecialchars($milestone['icon_class']) : '🏆'; ?>">
                                        View Details
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="slider-controls">
                    <button class="slider-control prev">❮</button>
                    <button class="slider-control next">❯</button>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center">
                <p>Milestones information will be available soon.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- DRD Bulletins Section -->
<section class="section section--alt">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 class="section-title section-title--left" style="color: white; text-shadow: 0 0 20px rgba(255, 255, 255, 0.6), 0 0 40px rgba(255, 255, 255, 0.3); filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));">DRD Bulletins</h2>
                <p class="section-subtitle section-subtitle--left" style="color: white; text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);">Official bulletins and announcements</p>
            </div>
        </div>
        
        <?php if (!empty($bulletins)): ?>
            <div class="bulletins-slider drd-slider" data-items-mobile="1" data-items-tablet="2" data-items-desktop="3" data-gap="18" data-step="1">
                <div class="bulletins-container">
                    <?php foreach ($bulletins as $bulletin): ?>
                        <div class="bulletin-item">
                            <div class="bulletin-card">
                                <div class="bulletin-card-top">
                                    <div class="bulletin-date"><?php echo format_date($bulletin['published_date']); ?></div>
                                    <div class="bulletin-tag">Bulletin</div>
                                </div>
                                <h3 class="bulletin-title"><?php echo htmlspecialchars($bulletin['title']); ?></h3>
                                <p class="bulletin-excerpt"><?php echo truncate_text(strip_tags($bulletin['content']), 120); ?></p>
                                <div class="bulletin-actions">
                                    <button class="btn btn-primary view-bulletin-btn" 
                                            data-title="<?php echo htmlspecialchars($bulletin['title'], ENT_QUOTES); ?>" 
                                            data-date="<?php echo htmlspecialchars(format_date($bulletin['published_date']), ENT_QUOTES); ?>" 
                                            data-content="<?php echo htmlspecialchars($bulletin['content'], ENT_QUOTES); ?>"
                                            <?php if (!empty($bulletin['file_url'])): ?> 
                                                data-file-url="<?php echo htmlspecialchars(upload_url($bulletin['file_url']), ENT_QUOTES); ?>" 
                                            <?php endif; ?>>
                                        View Details
                                    </button>
                                    <?php if (!empty($bulletin['file_url'])): ?>
                                        <a href="<?php echo upload_url($bulletin['file_url']); ?>" class="btn btn-secondary" target="_blank">Download PDF</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="slider-controls">
                    <button class="slider-control prev">❮</button>
                    <button class="slider-control next">❯</button>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center">
                <p>No bulletins available at the moment.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- DRD Posters Section -->
<section class="section section--plain">
    <div class="container">
        <div class="section-head">
            <div>
                <h2 class="section-title section-title--left" style="color: white; text-shadow: 0 0 20px rgba(255, 255, 255, 0.6), 0 0 40px rgba(255, 255, 255, 0.3); filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));">DRD Posters</h2>
                <p class="section-subtitle section-subtitle--left" style="color: white; text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);">Event posters and promotional materials</p>
            </div>
        </div>
        
        <?php if (!empty($posters)): ?>
            <div class="posters-slider drd-slider" data-items-mobile="1" data-items-tablet="2" data-items-desktop="4" data-gap="16" data-step="1">
                <div class="posters-container">
                    <?php foreach ($posters as $poster): ?>
                        <div class="poster-item">
                            <div class="poster-card" data-modal-title="<?php echo htmlspecialchars($poster['title'], ENT_QUOTES); ?>" data-modal-body="<?php echo htmlspecialchars('<p>' . (!empty($poster['event_date']) ? '<strong>Event Date:</strong> ' . format_date($poster['event_date']) : '') . '</p>' . (!empty($poster['description']) ? '<p>' . $poster['description'] . '</p>' : ''), ENT_QUOTES); ?>" data-modal-image="<?php echo asset_url(!empty($poster['image_url']) ? $poster['image_url'] : 'images/default-poster.jpg'); ?>">
                                <div class="poster-media">
                                    <?php if (!empty($poster['image_url'])): ?>
                                        <img src="<?php echo asset_url($poster['image_url']); ?>" alt="<?php echo htmlspecialchars($poster['title']); ?>">
                                    <?php else: ?>
                                        <img src="images/default-poster.jpg" alt="Poster">
                                    <?php endif; ?>
                                    <div class="poster-overlay">
                                        <?php if (!empty($poster['event_date'])): ?>
                                            <div class="poster-date"><?php echo format_date($poster['event_date']); ?></div>
                                        <?php endif; ?>
                                        <div class="poster-title"><?php echo htmlspecialchars($poster['title']); ?></div>
                                    </div>
                                </div>
                                <?php if (!empty($poster['description'])): ?>
                                    <div class="poster-body">
                                        <p><?php echo htmlspecialchars($poster['description']); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="slider-controls">
                    <button class="slider-control prev">❮</button>
                    <button class="slider-control next">❯</button>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center">
                <p>No posters available at the moment.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Quick Stats Section -->
<section class="section section--stats">
    <div class="container">
        <h2 class="section-title section-title--light" style="color: white; text-shadow: 0 0 20px rgba(255, 255, 255, 0.6), 0 0 40px rgba(255, 255, 255, 0.3); filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.4));">DRD at a Glance</h2>
        <div class="essential-cards">
            <div class="card card--stat" onclick="openDRDModal('publications', 'Research Publications', 'Explore our extensive collection of research publications covering various fields of agricultural science and technology.')" style="cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 40px rgba(15, 122, 42, 0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(15, 122, 42, 0.2)';">
                <div class="card-icon card-icon--stat">
                    <span>📚</span>
                </div>
                <h3 class="card-title card-title--light">100+</h3>
                <p class="card-description">Research Publications</p>
            </div>
            <div class="card card--stat" onclick="openDRDModal('centers', 'Research Centers', 'Discover our state-of-the-art research facilities and centers dedicated to advancing agricultural innovation and sustainable development.')" style="cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 40px rgba(15, 122, 42, 0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(15, 122, 42, 0.2)';">
                <div class="card-icon card-icon--stat">
                    <span>🏢</span>
                </div>
                <h3 class="card-title card-title--light">5</h3>
                <p class="card-description">Research Centers</p>
            </div>
            <div class="card card--stat" onclick="openDRDModal('researchers', 'Active Researchers', 'Meet our talented team of researchers and scientists working tirelessly to solve agricultural challenges and drive innovation.')" style="cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 40px rgba(15, 122, 42, 0.3)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 8px 24px rgba(15, 122, 42, 0.2)';">
                <div class="card-icon card-icon--stat">
                    <span>👥</span>
                </div>
                <h3 class="card-title card-title--light">50+</h3>
                <p class="card-description">Active Researchers</p>
            </div>
        </div>
    </div>
</section>

<!-- Universal Modal System -->
<div id="universalModal" class="bulletin-modal">
    <div class="modal-overlay" onclick="closeUniversalModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <div class="modal-header-content">
                <div class="modal-icon" id="modalIcon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14,2 14,8 20,8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10,9 9,9 8,9"></polyline>
                    </svg>
                </div>
                <div class="modal-title-section">
                    <h3 class="modal-title" id="modalTitle">Details</h3>
                    <p class="modal-date" id="modalDate">Information</p>
                </div>
            </div>
            <button class="modal-close" onclick="closeUniversalModal()" aria-label="Close modal">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <div class="modal-body">
            <div class="modal-content-text" id="modalContent">
                Content will appear here...
            </div>
            <div class="modal-actions" id="modalActions">
                <!-- Action buttons will be inserted here -->
            </div>
        </div>
    </div>
</div>

<!-- Bulletin Modal Styles -->
<style>
.bulletin-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 9999;
    display: none;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.bulletin-modal.active {
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 1;
    visibility: visible;
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    transition: background 0.3s ease;
}

.modal-content {
    position: relative;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-radius: 16px;
    box-shadow: 0 20px 60px rgba(0, 100, 0, 0.15), 0 8px 20px rgba(0, 0, 0, 0.1);
    max-width: 1200px;
    width: 95%;
    max-height: 85vh;
    overflow: hidden;
    transform: scale(0.9) translateY(20px);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(0, 100, 0, 0.1);
    margin: 0 auto;
    aspect-ratio: 16/9;
}

.bulletin-modal.active .modal-content {
    transform: scale(1) translateY(0);
}

.modal-header {
    background: linear-gradient(135deg, #006400 0%, #228B22 45%, #0f2a0f 100%);
    color: white;
    padding: 24px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}

.modal-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, transparent 50%, rgba(255,255,255,0.05) 100%);
    pointer-events: none;
}

.modal-header-content {
    display: flex;
    align-items: center;
    gap: 16px;
    flex: 1;
}

.modal-icon {
    width: 48px;
    height: 48px;
    background: rgba(255, 255, 255, 0.15);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.modal-icon svg {
    width: 24px;
    height: 24px;
    color: white;
}

.modal-title-section {
    flex: 1;
}

.modal-title {
    font-size: 20px;
    font-weight: 700;
    margin: 0 0 4px 0;
    line-height: 1.3;
}

.modal-date {
    font-size: 14px;
    opacity: 0.9;
    margin: 0;
    font-weight: 400;
}

.modal-close {
    background: rgba(255, 255, 255, 0.15);
    border: none;
    border-radius: 12px;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.modal-close:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: scale(1.05);
}

.modal-close svg {
    width: 18px;
    height: 18px;
    color: white;
}

.modal-body {
    padding: 32px 28px;
    max-height: calc(80vh - 100px);
    overflow-y: auto;
}

.modal-content-text {
    color: #2c3e50;
    line-height: 1.8;
    font-size: 16px;
    margin-bottom: 24px;
    font-weight: 500;
}

.modal-content-text p {
    margin-bottom: 16px;
    color: #34495e;
}

.modal-content-text p:last-child {
    margin-bottom: 0;
}

.modal-actions {
    display: flex;
    gap: 12px;
    flex-wrap: nowrap;
    justify-content: center;
    align-items: center;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid rgba(0, 100, 0, 0.1);
}

.modal-actions .btn {
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
}

.modal-actions .btn-primary {
    background: linear-gradient(135deg, #006400 0%, #228B22 100%);
    color: white;
}

.modal-actions .btn-primary:hover {
    background: linear-gradient(135deg, #005200 0%, #1e7a1e 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 100, 0, 0.3);
}

.modal-actions .btn-secondary {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    color: white;
}

.modal-actions .btn-secondary:hover {
    background: linear-gradient(135deg, #5a6268 0%, #3d4142 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
}

/* Responsive Design */
@media (max-width: 768px) {
    .modal-content {
        width: 95%;
        max-height: 90vh;
    }
    
    .modal-header {
        padding: 20px;
    }
    
    .modal-header-content {
        gap: 12px;
    }
    
    .modal-icon {
        width: 40px;
        height: 40px;
    }
    
    .modal-icon svg {
        width: 20px;
        height: 20px;
    }
    
    .modal-title {
        font-size: 18px;
    }
    
    .modal-date {
        font-size: 13px;
    }
    
    .modal-body {
        padding: 24px 20px;
    }
    
    .modal-content-text {
        font-size: 14px;
    }
    
    .modal-actions {
        flex-direction: column;
    }
    
    .modal-actions .btn {
        width: 100%;
        justify-content: center;
    }
}

/* Smooth scrollbar for modal content */
.modal-body::-webkit-scrollbar {
    width: 6px;
}

.modal-body::-webkit-scrollbar-track {
    background: rgba(0, 100, 0, 0.05);
    border-radius: 3px;
}

.modal-body::-webkit-scrollbar-thumb {
    background: rgba(0, 100, 0, 0.2);
    border-radius: 3px;
}

.modal-body::-webkit-scrollbar-thumb:hover {
    background: rgba(0, 100, 0, 0.3);
}

/* Additional styles for new modal buttons */
.milestone-actions, .news-card-actions {
    margin-top: 16px;
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.milestone-actions .btn, .news-card-actions .btn {
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
}

.milestone-actions .btn-primary, .news-card-actions .btn-primary {
    background: linear-gradient(135deg, #006400 0%, #228B22 100%);
    color: white;
}

.milestone-actions .btn-primary:hover, .news-card-actions .btn-primary:hover {
    background: linear-gradient(135deg, #005200 0%, #1e7a1e 100%);
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0, 100, 0, 0.3);
}

.milestone-actions .btn-secondary, .news-card-actions .btn-secondary {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    color: white;
}

.milestone-actions .btn-secondary:hover, .news-card-actions .btn-secondary:hover {
    background: linear-gradient(135deg, #5a6268 0%, #3d4142 100%);
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(108, 117, 125, 0.3);
}
</style>

<!-- Universal Modal JavaScript -->
<script>
function openUniversalModal(type, title, date, content, additionalData = {}) {
    const modal = document.getElementById('universalModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalDate = document.getElementById('modalDate');
    const modalContent = document.getElementById('modalContent');
    const modalActions = document.getElementById('modalActions');
    const modalIcon = document.getElementById('modalIcon');
    
    // Set modal content based on type
    modalTitle.textContent = title;
    modalContent.innerHTML = '<p>' + content.replace(/\n/g, '</p><p>') + '</p>';
    
    // Configure modal based on type
    let iconSvg, dateLabel, actions = [];
    
    switch(type) {
        case 'bulletin':
            iconSvg = `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14,2 14,8 20,8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
                <polyline points="10,9 9,9 8,9"></polyline>
            </svg>`;
            dateLabel = 'Published: ' + date;
            
            if (additionalData.fileUrl) {
                actions.push({
                    type: 'link',
                    href: additionalData.fileUrl,
                    target: '_blank',
                    class: 'btn btn-primary',
                    text: 'Download PDF',
                    icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7,10 12,15 17,10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>`
                });
            }
            break;
            
        case 'milestone':
            iconSvg = `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="8" r="7"></circle>
                <polyline points="8.21,13.89 7,23 12,20 17,23 15.79,13.88"></polyline>
            </svg>`;
            dateLabel = 'Achieved: ' + date;
            
            if (additionalData.icon && additionalData.icon !== '🏆') {
                iconSvg = `<i class="${additionalData.icon}"></i>`;
            }
            break;
            
        case 'news':
            iconSvg = `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2"></path>
            </svg>`;
            dateLabel = 'Published: ' + date + (additionalData.author ? ' • By ' + additionalData.author : '');
            
            // Add image if available
            if (additionalData.image) {
                modalContent.innerHTML = `
                    <div style="margin-bottom: 20px;">
                        <img src="${additionalData.image}" alt="${title}" style="width: 100%; max-height: 300px; object-fit: cover; border-radius: 8px;">
                    </div>
                    <p>${content.replace(/\n/g, '</p><p>')}</p>
                `;
            }
            
            actions.push({
                type: 'link',
                href: `header_comp/news-detail.php?id=${additionalData.newsId}`,
                class: 'btn btn-primary',
                text: 'Read Full Article',
                icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                    <polyline points="15,3 21,3 21,9"></polyline>
                    <line x1="10" y1="14" x2="21" y2="3"></line>
                </svg>`
            });
            break;
            
        case 'focus-area':
            iconSvg = `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22,4 12,14.01 9,11.01"></polyline>
            </svg>`;
            dateLabel = 'Research Focus Area';
            
            if (additionalData.linkUrl && additionalData.linkText) {
                actions.push({
                    type: 'link',
                    href: additionalData.linkUrl,
                    class: 'btn btn-primary',
                    text: additionalData.linkText,
                    icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15,3 21,3 21,9"></polyline>
                        <line x1="10" y1="14" x2="21" y2="3"></line>
                    </svg>`
                });
            }
            break;
            
        case 'poster':
            iconSvg = `<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                <polyline points="21,15 16,10 5,21"></polyline>
            </svg>`;
            dateLabel = 'Event Poster';
            
            // Add image if available
            if (additionalData.image) {
                modalContent.innerHTML = `
                    <div style="margin-bottom: 20px;">
                        <img src="${additionalData.image}" alt="${title}" style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 12px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);">
                    </div>
                    <p>${content.replace(/\n/g, '</p><p>')}</p>
                `;
            }
            break;
    }
    
    // Set icon and date
    modalIcon.innerHTML = iconSvg;
    modalDate.textContent = dateLabel;
    
    // Add close button
    actions.push({
        type: 'button',
        class: 'btn btn-secondary',
        text: 'Close',
        icon: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
        </svg>`,
        onclick: 'closeUniversalModal()'
    });
    
    // Build action buttons
    modalActions.innerHTML = '';
    actions.forEach(action => {
        if (action.type === 'link') {
            const btn = document.createElement('a');
            btn.href = action.href;
            if (action.target) btn.target = action.target;
            btn.className = action.class;
            btn.innerHTML = `${action.icon} ${action.text}`;
            modalActions.appendChild(btn);
        } else {
            const btn = document.createElement('button');
            btn.className = action.class;
            btn.innerHTML = `${action.icon} ${action.text}`;
            if (action.onclick) btn.onclick = new Function(action.onclick);
            modalActions.appendChild(btn);
        }
    });
    
    // Show modal
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeUniversalModal() {
    const modal = document.getElementById('universalModal');
    modal.classList.remove('active');
    document.body.style.overflow = '';
}

// Add click event listeners to all view buttons
document.addEventListener('DOMContentLoaded', function() {
    // Bulletin buttons
    const bulletinButtons = document.querySelectorAll('.view-bulletin-btn');
    bulletinButtons.forEach(button => {
        button.addEventListener('click', function() {
            openUniversalModal('bulletin', 
                this.getAttribute('data-title'), 
                this.getAttribute('data-date'), 
                this.getAttribute('data-content'),
                { fileUrl: this.getAttribute('data-file-url') }
            );
        });
    });
    
    // Milestone buttons
    const milestoneButtons = document.querySelectorAll('.view-milestone-btn');
    milestoneButtons.forEach(button => {
        button.addEventListener('click', function() {
            openUniversalModal('milestone', 
                this.getAttribute('data-title'), 
                this.getAttribute('data-date'), 
                this.getAttribute('data-content'),
                { icon: this.getAttribute('data-icon') }
            );
        });
    });
    
    // News buttons
    const newsButtons = document.querySelectorAll('.view-news-btn');
    newsButtons.forEach(button => {
        button.addEventListener('click', function() {
            openUniversalModal('news', 
                this.getAttribute('data-title'), 
                this.getAttribute('data-date'), 
                this.getAttribute('data-content'),
                { 
                    author: this.getAttribute('data-author'),
                    image: this.getAttribute('data-image'),
                    newsId: this.getAttribute('data-news-id')
                }
            );
        });
    });
    
    // Close modal on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeUniversalModal();
        }
    });
});

// Add hover effects for photo cards
document.addEventListener('DOMContentLoaded', function() {
    const photoCards = document.querySelectorAll('.photo-card');
    photoCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
            this.style.boxShadow = '0 12px 32px rgba(0, 0, 0, 0.25)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 8px 24px rgba(0, 0, 0, 0.15)';
        });
    });
    
    // Add click handlers for essential cards (Our Focus Areas)
    const essentialCards = document.querySelectorAll('.essential-cards .card');
    essentialCards.forEach(card => {
        card.addEventListener('click', function() {
            const title = this.getAttribute('data-modal-title');
            const body = this.getAttribute('data-modal-body');
            const linkUrl = this.getAttribute('data-modal-link-url');
            const linkText = this.getAttribute('data-modal-link-text');
            
            openUniversalModal('focus-area', title, '', body, {
                linkUrl: linkUrl,
                linkText: linkText
            });
        });
    });
    
    // Add click handlers for poster cards (DRD Posters)
    const posterCards = document.querySelectorAll('.poster-card');
    posterCards.forEach(card => {
        card.addEventListener('click', function() {
            const title = this.getAttribute('data-modal-title');
            const body = this.getAttribute('data-modal-body');
            const image = this.getAttribute('data-modal-image');
            
            openUniversalModal('poster', title, '', body, {
                image: image
            });
        });
    });
    
    // Add click handlers for milestone cards
    const milestoneCards = document.querySelectorAll('.milestone-card');
    milestoneCards.forEach(card => {
        card.addEventListener('click', function() {
            const title = this.getAttribute('data-modal-title');
            const body = this.getAttribute('data-modal-body');
            const date = this.getAttribute('data-modal-date');
            
            openUniversalModal('milestone', title, date, body);
        });
    });
    
    // Add click handlers for bulletin cards
    const bulletinCards = document.querySelectorAll('.bulletin-card');
    bulletinCards.forEach(card => {
        card.addEventListener('click', function() {
            const title = this.getAttribute('data-modal-title');
            const body = this.getAttribute('data-modal-body');
            const date = this.getAttribute('data-modal-date');
            const fileUrl = this.getAttribute('data-modal-file-url');
            
            openUniversalModal('bulletin', title, date, body, {
                fileUrl: fileUrl
            });
        });
    });
    
    // Add click handlers for news cards
    const newsCards = document.querySelectorAll('.news-card');
    newsCards.forEach(card => {
        card.addEventListener('click', function() {
            const title = this.getAttribute('data-modal-title');
            const body = this.getAttribute('data-modal-body');
            const date = this.getAttribute('data-modal-date');
            const author = this.getAttribute('data-modal-author');
            const image = this.getAttribute('data-modal-image');
            const newsId = this.getAttribute('data-modal-news-id');
            
            openUniversalModal('news', title, date, body, {
                author: author,
                image: image,
                newsId: newsId
            });
        });
    });
    
    // Add hover effects for overview cards
    const overviewCards = document.querySelectorAll('.overview-card');
    overviewCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px)';
            this.style.boxShadow = '0 8px 24px rgba(15, 122, 42, 0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 4px 16px rgba(0, 0, 0, 0.08)';
        });
    });
});
</script>

<!-- DRD Modal Structure -->
<div id="universalModal" class="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.8); z-index: 10000; overflow: auto;">
    <div class="modal-content" style="background: white; margin: 5% auto; padding: 0; border-radius: 16px; width: 90%; max-width: 800px; position: relative; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); animation: modalSlideIn 0.3s ease;">
        <div class="modal-header" style="background: linear-gradient(135deg, #0f7a2a, #0b3b18); color: white; padding: 24px 32px; border-radius: 16px 16px 0 0; position: relative;">
            <h2 class="modal-title" style="margin: 0; font-size: 24px; font-weight: 600;"></h2>
            <button class="modal-close" onclick="closeDRDModal()" style="position: absolute; top: 20px; right: 20px; background: rgba(255, 255, 255, 0.2); border: none; color: white; width: 36px; height: 36px; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 20px; transition: all 0.3s ease;">
                ×
            </button>
        </div>
        <div class="modal-body" style="padding: 32px;">
            <img class="modal-image" style="width: 100%; height: 300px; object-fit: cover; border-radius: 8px; margin-bottom: 24px; display: none;">
            <div class="modal-content" style="color: #333; line-height: 1.6;"></div>
        </div>
        <div class="modal-footer" style="padding: 24px 32px; border-top: 1px solid #e9ecef; background: #f8f9fa; border-radius: 0 0 16px 16px;">
            <div class="modal-actions" style="display: flex; gap: 12px; justify-content: flex-end;"></div>
        </div>
    </div>
</div>

<style>
@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-50px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-close:hover {
    background: rgba(255, 255, 255, 0.3) !important;
    transform: scale(1.1);
}

.modal-close:active {
    transform: scale(0.95);
}
</style>

<!-- Featured Accomplishments Slider JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sliderTrack = document.getElementById('sliderTrack');
    const slides = document.querySelectorAll('.slide-item');
    const indicators = document.querySelectorAll('.indicator');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    if (!sliderTrack || slides.length === 0) return;
    
    let currentIndex = 0;
    let autoplayInterval;
    const autoplayDelay = 5000; // 5 seconds
    
    // Initialize slider
    function initSlider() {
        updateSlider();
        startAutoplay();
        addEventListeners();
    }
    
    // Update slider position
    function updateSlider() {
        const offset = -currentIndex * 100;
        sliderTrack.style.transform = `translateX(${offset}%)`;
        updateIndicators();
    }
    
    // Update indicators
    function updateIndicators() {
        indicators.forEach((indicator, index) => {
            indicator.classList.toggle('active', index === currentIndex);
        });
    }
    
    // Go to specific slide
    function goToSlide(index) {
        currentIndex = index;
        updateSlider();
        resetAutoplay();
    }
    
    // Next slide
    function nextSlide() {
        currentIndex = (currentIndex + 1) % slides.length;
        updateSlider();
        resetAutoplay();
    }
    
    // Previous slide
    function prevSlide() {
        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        updateSlider();
        resetAutoplay();
    }
    
    // Start autoplay
    function startAutoplay() {
        autoplayInterval = setInterval(nextSlide, autoplayDelay);
    }
    
    // Stop autoplay
    function stopAutoplay() {
        clearInterval(autoplayInterval);
    }
    
    // Reset autoplay
    function resetAutoplay() {
        stopAutoplay();
        startAutoplay();
    }
    
    // Add event listeners
    function addEventListeners() {
        // Button controls
        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                prevSlide();
            });
        }
        
        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                nextSlide();
            });
        }
        
        // Indicator controls
        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                goToSlide(index);
            });
        });
        
        // Pause autoplay on hover
        const sliderContainer = document.querySelector('.featured-slider-container');
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', stopAutoplay);
            sliderContainer.addEventListener('mouseleave', startAutoplay);
        }
        
        // Touch/swipe support for mobile
        let touchStartX = 0;
        let touchEndX = 0;
        
        sliderTrack.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        });
        
        sliderTrack.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        });
        
        function handleSwipe() {
            const swipeThreshold = 50;
            const diff = touchStartX - touchEndX;
            
            if (Math.abs(diff) > swipeThreshold) {
                if (diff > 0) {
                    nextSlide(); // Swipe left, go to next
                } else {
                    prevSlide(); // Swipe right, go to previous
                }
            }
        }
        
        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                prevSlide();
            } else if (e.key === 'ArrowRight') {
                nextSlide();
            }
        });
        
        // Pause on visibility change (when tab is not active)
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                stopAutoplay();
            } else {
                startAutoplay();
            }
        });
    }
    
    // Initialize the slider
    initSlider();
    
    // Add smooth reveal animation on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe slider elements for animation
    const sliderElements = document.querySelectorAll('.slide-item');
    sliderElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});

// Accomplishment Modal Functions
function openAccomplishmentModal(accomplishmentId) {
    const modal = document.getElementById('accomplishmentModal');
    const modalBody = document.getElementById('modalBody');
    
    // Show modal
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
    
    // Load accomplishment details
    loadAccomplishmentDetails(accomplishmentId);
}

function closeAccomplishmentModal() {
    const modal = document.getElementById('accomplishmentModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
}

function loadAccomplishmentDetails(accomplishmentId) {
    const modalBody = document.getElementById('modalBody');
    
    // Show loading spinner
    modalBody.innerHTML = `
        <div class="loading-spinner">
            <div class="spinner"></div>
            <p>Loading accomplishment details...</p>
        </div>
    `;
    
    // Fetch accomplishment data from database
    fetch('get_accomplishment_details.php?id=' + accomplishmentId)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayAccomplishmentDetails(data.accomplishment);
            } else {
                modalBody.innerHTML = `
                    <div class="error-message">
                        <h3>Error</h3>
                        <p>${data.message || 'Unable to load accomplishment details.'}</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error loading accomplishment:', error);
            modalBody.innerHTML = `
                <div class="error-message">
                    <h3>Error</h3>
                    <p>Unable to load accomplishment details. Please try again later.</p>
                </div>
            `;
        });
}

function displayAccomplishmentDetails(accomplishment) {
    const modalBody = document.getElementById('modalBody');
    
    const tags = accomplishment.tags ? accomplishment.tags.split(',').map(tag => 
        `<span class="tag">${tag.trim()}</span>`
    ).join('') : '';
    
    const featuredBadge = accomplishment.featured ? 
        '<span class="featured-badge">⭐ Featured Achievement</span>' : '';
    
    modalBody.innerHTML = `
        <div class="accomplishment-detail">
            <div class="detail-header">
                <div class="detail-category">
                    <span class="category-icon">🏆</span>
                    ${accomplishment.category}
                </div>
                ${featuredBadge}
            </div>
            
            <h3 class="detail-title">${accomplishment.title}</h3>
            
            <div class="detail-image-container">
                ${accomplishment.image_url ? 
                    `<img src="${accomplishment.image_url}" alt="${accomplishment.title}" class="detail-image">` :
                    `<div class="no-image-placeholder">
                        <div class="placeholder-icon">🏆</div>
                        <div class="placeholder-text">Achievement Image</div>
                    </div>`
                }
            </div>
            
            <div class="detail-content-grid">
                <div class="detail-description">
                    <h4><span class="section-icon">📝</span> Achievement Description</h4>
                    <div class="description-text">${accomplishment.description}</div>
                </div>
                
                <div class="detail-meta-card">
                    <h4><span class="section-icon">📊</span> Achievement Details</h4>
                    <div class="meta-grid">
                        <div class="meta-item">
                            <div class="meta-icon">📅</div>
                            <div class="meta-content">
                                <div class="meta-label">Date</div>
                                <div class="meta-value">${new Date(accomplishment.date).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}</div>
                            </div>
                        </div>
                        <div class="meta-item">
                            <div class="meta-icon">📈</div>
                            <div class="meta-content">
                                <div class="meta-label">Impact</div>
                                <div class="meta-value">${accomplishment.impact}</div>
                            </div>
                        </div>
                        <div class="meta-item">
                            <div class="meta-icon">🏷️</div>
                            <div class="meta-content">
                                <div class="meta-label">Category</div>
                                <div class="meta-value">${accomplishment.category}</div>
                            </div>
                        </div>
                        <div class="meta-item">
                            <div class="meta-icon">⭐</div>
                            <div class="meta-content">
                                <div class="meta-label">Status</div>
                                <div class="meta-value">${accomplishment.featured ? 'Featured Achievement' : 'Standard Achievement'}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            ${tags ? `
                <div class="detail-tags-section">
                    <h4><span class="section-icon">🏷️</span> Tags</h4>
                    <div class="tags-container">${tags}</div>
                </div>
            ` : ''}
            
            <div class="detail-actions">
                <a href="header_comp/accomplishments.php#accomplishment-${accomplishment.id}" class="btn btn-primary">
                    <span class="btn-icon">🔍</span>
                    View Full Page
                </a>
                <button class="btn btn-secondary" onclick="closeAccomplishmentModal()">
                    <span class="btn-icon">✖️</span>
                    Close
                </button>
            </div>
        </div>
    `;
    
    // Add enhanced modal content styles
    const style = document.createElement('style');
    style.textContent = `
        .accomplishment-detail {
            max-width: 100%;
            padding: 10px;
        }
        
        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding: 20px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 12px;
            border-left: 4px solid #0f7a2a;
        }
        
        .detail-category {
            background: linear-gradient(135deg, #0f7a2a, #0b3b18);
            color: white;
            padding: 12px 20px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(15, 122, 42, 0.3);
        }
        
        .category-icon {
            font-size: 18px;
        }
        
        .featured-badge {
            background: linear-gradient(135deg, #ffd700, #ffb300);
            color: #333;
            padding: 10px 18px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 12px rgba(255, 193, 7, 0.4);
        }
        
        .detail-title {
            font-size: 32px;
            font-weight: 800;
            color: #0f2a0f;
            margin: 0 0 30px 0;
            line-height: 1.2;
            text-align: center;
            padding: 20px;
            background: linear-gradient(135deg, #f8f9fa, #ffffff);
            border-radius: 12px;
            border: 2px solid #e1e5e9;
        }
        
        .detail-image-container {
            margin-bottom: 30px;
            text-align: center;
        }
        
        .detail-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 122, 42, 0.2);
            border: 3px solid #0f7a2a;
        }
        
        .no-image-placeholder {
            width: 100%;
            height: 350px;
            background: linear-gradient(135deg, #0f7a2a, #0b3b18);
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            border: 3px solid #0f7a2a;
            box-shadow: 0 10px 30px rgba(15, 122, 42, 0.2);
        }
        
        .placeholder-icon {
            font-size: 64px;
            margin-bottom: 10px;
        }
        
        .placeholder-text {
            font-size: 18px;
            font-weight: 600;
            opacity: 0.9;
        }
        
        .detail-content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .detail-description {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            border: 2px solid #e1e5e9;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .detail-description h4 {
            font-size: 20px;
            font-weight: 700;
            color: #0f2a0f;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-icon {
            font-size: 20px;
        }
        
        .description-text {
            font-size: 16px;
            line-height: 1.8;
            color: #333;
            text-align: justify;
        }
        
        .detail-meta-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            border: 2px solid #e1e5e9;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .detail-meta-card h4 {
            font-size: 20px;
            font-weight: 700;
            color: #0f2a0f;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .meta-grid {
            display: grid;
            gap: 15px;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 3px solid #0f7a2a;
        }
        
        .meta-icon {
            font-size: 20px;
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #0f7a2a, #0b3b18);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .meta-content {
            flex: 1;
        }
        
        .meta-label {
            font-size: 12px;
            font-weight: 600;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }
        
        .meta-value {
            font-size: 14px;
            font-weight: 600;
            color: #0f2a0f;
        }
        
        .detail-tags-section {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            border: 2px solid #e1e5e9;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .detail-tags-section h4 {
            font-size: 20px;
            font-weight: 700;
            color: #0f2a0f;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .tags-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .tag {
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            color: #1976d2;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #90caf9;
            box-shadow: 0 2px 6px rgba(25, 118, 210, 0.2);
        }
        
        .detail-actions {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: nowrap;
            padding: 25px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 12px;
            border: 2px solid #e1e5e9;
        }
        
        .btn {
            padding: 15px 30px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-width: 160px;
            justify-content: center;
        }
        
        .btn-icon {
            font-size: 18px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #0f7a2a, #0b3b18);
            color: white;
            box-shadow: 0 4px 12px rgba(15, 122, 42, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 122, 42, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #495057);
            color: white;
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
        }
        
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(108, 117, 125, 0.4);
        }
        
        .error-message {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
        .error-message h3 {
            color: #dc3545;
            margin-bottom: 10px;
        }
        
        @media (max-width: 768px) {
            .detail-content-grid {
                grid-template-columns: 1fr;
            }
            
            .detail-title {
                font-size: 24px;
            }
            
            .detail-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
            }
        }
        
        /* DRD Modal Styles */
        .drd-modal-content {
            max-width: 100%;
            padding: 20px;
            display: grid;
            grid-template-rows: auto auto 1fr auto;
            height: 100%;
            gap: 20px;
        }
        
        .drd-modal-hero {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #0f7a2a, #0b3b18);
            border-radius: 20px;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .drd-modal-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(255,255,255,0.1) 0%, transparent 50%, rgba(255,255,255,0.05) 100%);
            pointer-events: none;
        }
        
        .drd-modal-icon {
            font-size: 64px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        
        .drd-modal-hero h3 {
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 15px;
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .drd-modal-hero p {
            font-size: 16px;
            line-height: 1.6;
            opacity: 0.95;
            position: relative;
            z-index: 1;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .drd-modal-stats {
            display: flex;
            justify-content: space-between;
            align-items: stretch;
            gap: 15px;
            margin-bottom: 10px;
        }
        
        .stat-item {
            flex: 1;
            text-align: center;
            padding: 30px 15px;
            background: linear-gradient(135deg, #ffffff, #f8f9fa);
            border-radius: 20px;
            border: 2px solid rgba(15, 122, 42, 0.1);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            min-height: 140px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .stat-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0f7a2a, #0b3b18);
        }
        
        .stat-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.12);
        }
        
        .stat-number {
            display: block;
            font-size: 42px;
            font-weight: 900;
            color: #0f7a2a;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(15, 122, 42, 0.2);
            line-height: 1;
        }
        
        .stat-label {
            font-size: 14px;
            font-weight: 700;
            color: #2c3e50;
            text-transform: uppercase;
            letter-spacing: 1px;
            line-height: 1.3;
        }
        
        .drd-modal-description {
            background: white;
            padding: 30px;
            border-radius: 16px;
            border: 2px solid rgba(15, 122, 42, 0.1);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            overflow-y: auto;
            max-height: 320px;
        }
        
        .drd-modal-description h4 {
            font-size: 20px;
            font-weight: 800;
            color: #0f2a0f;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #0f7a2a;
        }
        
        .drd-modal-description p {
            font-size: 16px;
            line-height: 1.8;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        
        .drd-modal-description ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .drd-modal-description li {
            padding: 12px 0;
            border-bottom: 1px solid #e1e5e9;
            position: relative;
            padding-left: 35px;
            font-size: 15px;
            color: #34495e;
            transition: all 0.3s ease;
        }
        
        .drd-modal-description li:hover {
            background: linear-gradient(90deg, rgba(15, 122, 42, 0.05), transparent);
            padding-left: 40px;
        }
        
        .drd-modal-description li:before {
            content: "🌱";
            position: absolute;
            left: 0;
            font-size: 18px;
        }
        
        .drd-modal-actions {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: nowrap;
            padding: 25px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 16px;
            border: 2px solid rgba(15, 122, 42, 0.1);
        }
        
        @media (max-width: 768px) {
            .drd-modal-stats {
                flex-direction: column;
                gap: 15px;
            }
            
            .stat-item {
                min-height: 120px;
                padding: 25px 15px;
            }
            
            .stat-number {
                font-size: 36px;
            }
            
            .drd-modal-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
            }
        }
    `;
    
    if (!document.querySelector('#modal-content-styles')) {
        style.id = 'modal-content-styles';
        document.head.appendChild(style);
    }
}

// DRD Modal Functions
function openDRDModal(type, title, description) {
    const modal = document.getElementById('universalModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalContent = document.getElementById('modalContent');
    
    modalTitle.textContent = title;
    
    let content = '';
    
    if (type === 'publications') {
        content = `
            <div class="drd-modal-content">
                <div class="drd-modal-hero">
                    <div class="drd-modal-icon">📚</div>
                    <h3>Research Publications</h3>
                    <p>Explore our extensive collection of research publications covering various fields of agricultural science and technology.</p>
                </div>
                <div class="drd-modal-stats">
                    <div class="stat-item">
                        <span class="stat-number">100+</span>
                        <span class="stat-label">Publications</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">25+</span>
                        <span class="stat-label">Journals</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">15+</span>
                        <span class="stat-label">Conferences</span>
                    </div>
                </div>
                <div class="drd-modal-description">
                    <h4>Research Excellence</h4>
                    <p>Our department has produced over 100 research publications in peer-reviewed journals, conference proceedings, and books. These publications cover a wide range of topics including sustainable agriculture, crop improvement, soil science, agricultural economics, and environmental management.</p>
                    <h4>Key Research Areas</h4>
                    <ul>
                        <li>Crop Science and Improvement</li>
                        <li>Soil Health and Management</li>
                        <li>Agricultural Economics</li>
                        <li>Environmental Sustainability</li>
                        <li>Food Security</li>
                        <li>Agricultural Technology</li>
                    </ul>
                </div>
                <div class="drd-modal-actions">
                    <a href="research-publications.php" class="btn btn-primary">View All Publications</a>
                    <button class="btn btn-secondary" onclick="closeUniversalModal()">Close</button>
                </div>
            </div>
        `;
    } else if (type === 'centers') {
        content = `
            <div class="drd-modal-content">
                <div class="drd-modal-hero">
                    <div class="drd-modal-icon">🏢</div>
                    <h3>Research Centers</h3>
                    <p>Discover our state-of-the-art research facilities and centers dedicated to advancing agricultural innovation and sustainable development.</p>
                </div>
                <div class="drd-modal-stats">
                    <div class="stat-item">
                        <span class="stat-number">5</span>
                        <span class="stat-label">Centers</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Labs</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">100+</span>
                        <span class="stat-label">Projects</span>
                    </div>
                </div>
                <div class="drd-modal-description">
                    <h4>Our Research Facilities</h4>
                    <p>We operate 5 specialized research centers equipped with state-of-the-art facilities and equipment to support cutting-edge agricultural research and development.</p>
                    <h4>Research Centers</h4>
                    <ul>
                        <li>Agricultural Biotechnology Center</li>
                        <li>Crop Science Research Center</li>
                        <li>Soil and Water Research Center</li>
                        <li>Agricultural Economics Center</li>
                        <li>Environmental Sustainability Center</li>
                    </ul>
                </div>
                <div class="drd-modal-actions">
                    <a href="research-centers.php" class="btn btn-primary">Explore Centers</a>
                    <button class="btn btn-secondary" onclick="closeUniversalModal()">Close</button>
                </div>
            </div>
        `;
    } else if (type === 'researchers') {
        content = `
            <div class="drd-modal-content">
                <div class="drd-modal-hero">
                    <div class="drd-modal-icon">👥</div>
                    <h3>Active Researchers</h3>
                    <p>Meet our talented team of researchers and scientists working tirelessly to solve agricultural challenges and drive innovation.</p>
                </div>
                <div class="drd-modal-stats">
                    <div class="stat-item">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Researchers</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">15+</span>
                        <span class="stat-label">PhD Holders</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">20+</span>
                        <span class="stat-label">Specializations</span>
                    </div>
                </div>
                <div class="drd-modal-description">
                    <h4>Our Research Team</h4>
                    <p>Our team consists of over 50 dedicated researchers, scientists, and support staff with diverse expertise in various fields of agricultural science. Our team includes PhD holders, postdoctoral researchers, and graduate students working together to address the most pressing challenges in agriculture.</p>
                    <h4>Expertise Areas</h4>
                    <ul>
                        <li>Plant Breeding and Genetics</li>
                        <li>Soil Science and Management</li>
                        <li>Agricultural Economics</li>
                        <li>Environmental Science</li>
                        <li>Food Science and Technology</li>
                        <li>Agricultural Engineering</li>
                    </ul>
                </div>
                <div class="drd-modal-actions">
                    <a href="researchers.php" class="btn btn-primary">Meet Our Team</a>
                    <button class="btn btn-secondary" onclick="closeUniversalModal()">Close</button>
                </div>
            </div>
        `;
    }
    
    modalContent.innerHTML = content;
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

// Close Universal Modal function
function closeUniversalModal() {
    const modal = document.getElementById('universalModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('accomplishmentModal');
    if (event.target === modal) {
        closeAccomplishmentModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeAccomplishmentModal();
    }
});
</script>

<?php include 'footer.php'; ?>
