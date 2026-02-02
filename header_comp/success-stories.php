<?php include '../header.php'; ?>

<link rel="stylesheet" href="analytics-styles.css">

<div class="analytics-page">
    <!-- Banner Section -->
    <div class="analytics-banner">
        <div class="banner-content">
            <h1 class="banner-title">🏆 Success Stories</h1>
            <p class="banner-subtitle">Celebrating excellence and impact in completed research projects</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="success-content">
        <!-- Featured Success Story -->
        <div class="featured-story">
            <div class="featured-header">
                <h2>🌟 Featured Success Story</h2>
                <div class="featured-badge">Project of the Year 2024</div>
            </div>
            <div class="featured-content">
                <div class="featured-image">
                    <img src="../uploads/COMPONENTS/RND.jpg" alt="Featured Research" style="width: 100%; height: 300px; object-fit: cover; border-radius: 12px;">
                </div>
                <div class="featured-details">
                    <h3>Agricultural Innovation for Food Security</h3>
                    <p class="featured-authors">Dr. Maria Santos, Prof. John Chen, Dr. Robert Kim</p>
                    <p class="featured-description">
                        This groundbreaking research project developed drought-resistant crop varieties that have transformed agricultural practices in vulnerable regions. The project has directly benefited over 50,000 farmers and contributed significantly to SDG 2 (Zero Hunger) and SDG 1 (No Poverty).
                    </p>
                    <div class="featured-achievements">
                        <div class="achievement-item">
                            <span class="achievement-icon">🏆</span>
                            <span class="achievement-text">National Research Excellence Award</span>
                        </div>
                        <div class="achievement-item">
                            <span class="achievement-icon">📈</span>
                            <span class="achievement-text">85% Increase in Crop Yield</span>
                        </div>
                        <div class="achievement-item">
                            <span class="achievement-icon">🌍</span>
                            <span class="achievement-text">50,000+ Farmers Benefited</span>
                        </div>
                        <div class="achievement-item">
                            <span class="achievement-icon">📄</span>
                            <span class="achievement-text">12 Peer-Reviewed Publications</span>
                        </div>
                    </div>
                    <div class="featured-sdgs">
                        <img src="../uploads/SDG/SDG 2 ZERO HUNGER.jpg" alt="SDG 2" title="SDG 2">
                        <img src="../uploads/SDG/SDG 1 NO POVERTY.jpg" alt="SDG 1" title="SDG 1">
                    </div>
                </div>
            </div>
        </div>

        <!-- Success Stories Grid -->
        <div class="success-stories-section">
            <div class="section-header">
                <h2>🎯 Award-Winning Projects</h2>
                <div class="filter-options">
                    <select id="awardFilter" onchange="filterStories()">
                        <option value="all">All Awards</option>
                        <option value="national">National Awards</option>
                        <option value="international">International Awards</option>
                        <option value="institutional">Institutional Awards</option>
                    </select>
                    <select id="sdgFilter" onchange="filterStories()">
                        <option value="all">All SDGs</option>
                        <option value="1">SDG 1</option>
                        <option value="2">SDG 2</option>
                        <option value="3">SDG 3</option>
                        <option value="4">SDG 4</option>
                        <option value="5">SDG 5</option>
                        <option value="6">SDG 6</option>
                        <option value="7">SDG 7</option>
                        <option value="8">SDG 8</option>
                        <option value="9">SDG 9</option>
                        <option value="10">SDG 10</option>
                        <option value="11">SDG 11</option>
                        <option value="12">SDG 12</option>
                        <option value="13">SDG 13</option>
                        <option value="14">SDG 14</option>
                        <option value="15">SDG 15</option>
                        <option value="16">SDG 16</option>
                        <option value="17">SDG 17</option>
                    </select>
                </div>
            </div>

            <div class="stories-grid">
                <div class="story-card">
                    <div class="story-header">
                        <div class="award-badge national">National Innovation Award</div>
                        <div class="completion-date">Dec 2024</div>
                    </div>
                    <div class="story-body">
                        <h3>Renewable Energy Systems Development</h3>
                        <p class="story-authors">Dr. Robert Kim, Dr. Sarah Johnson</p>
                        <p class="story-description">
                            Developed innovative solar energy solutions that have been implemented in 15 communities, providing clean energy to over 10,000 households and reducing carbon emissions by 40%.
                        </p>
                        <div class="story-impact">
                            <div class="impact-stat">
                                <span class="impact-value">10,000+</span>
                                <span class="impact-label">Households Powered</span>
                            </div>
                            <div class="impact-stat">
                                <span class="impact-value">40%</span>
                                <span class="impact-label">Carbon Reduction</span>
                            </div>
                            <div class="impact-stat">
                                <span class="impact-value">15</span>
                                <span class="impact-label">Communities Served</span>
                            </div>
                        </div>
                        <div class="story-sdgs">
                            <img src="../uploads/SDG/SDG 7 AFFORDABLE AND CLEAN ENERGY.jpg" alt="SDG 7" title="SDG 7">
                            <img src="../uploads/SDG/SDG 9 INDUSTRY, INNOVATION AND INFRASTRUCTURE.jpg" alt="SDG 9" title="SDG 9">
                        </div>
                    </div>
                    <div class="story-actions">
                        <button class="action-btn primary">Read Full Story</button>
                        <button class="action-btn secondary">View Research</button>
                    </div>
                </div>

                <div class="story-card">
                    <div class="story-header">
                        <div class="award-badge international">International Excellence Award</div>
                        <div class="completion-date">Nov 2024</div>
                    </div>
                    <div class="story-body">
                        <h3>Community Health Intervention Program</h3>
                        <p class="story-authors">Dr. Elena Rodriguez, Prof. Ahmed Hassan</p>
                        <p class="story-description">
                            Implemented mobile health clinics that have provided healthcare access to over 25,000 underserved community members, resulting in a 60% improvement in health outcomes.
                        </p>
                        <div class="story-impact">
                            <div class="impact-stat">
                                <span class="impact-value">25,000+</span>
                                <span class="impact-label">People Served</span>
                            </div>
                            <div class="impact-stat">
                                <span class="impact-value">60%</span>
                                <span class="impact-label">Health Improvement</span>
                            </div>
                            <div class="impact-stat">
                                <span class="impact-value">12</span>
                                <span class="impact-label">Mobile Clinics</span>
                            </div>
                        </div>
                        <div class="story-sdgs">
                            <img src="../uploads/SDG/SDG 3 GOOD HEALTH AND WELL-BEING.jpg" alt="SDG 3" title="SDG 3">
                            <img src="../uploads/SDG/SDG 1 NO POVERTY.jpg" alt="SDG 1" title="SDG 1">
                        </div>
                    </div>
                    <div class="story-actions">
                        <button class="action-btn primary">Read Full Story</button>
                        <button class="action-btn secondary">View Research</button>
                    </div>
                </div>

                <div class="story-card">
                    <div class="story-header">
                        <div class="award-badge institutional">Research Excellence Award</div>
                        <div class="completion-date">Oct 2024</div>
                    </div>
                    <div class="story-body">
                        <h3>Sustainable Urban Development Initiative</h3>
                        <p class="story-authors">Prof. John Chen, Dr. Sarah Johnson</p>
                        <p class="story-description">
                            Created comprehensive urban planning models that have been adopted by 8 cities, improving waste management by 70% and increasing green spaces by 45%.
                        </p>
                        <div class="story-impact">
                            <div class="impact-stat">
                                <span class="impact-value">8</span>
                                <span class="impact-label">Cities Adopted</span>
                            </div>
                            <div class="impact-stat">
                                <span class="impact-value">70%</span>
                                <span class="impact-label">Waste Reduction</span>
                            </div>
                            <div class="impact-stat">
                                <span class="impact-value">45%</span>
                                <span class="impact-label">Green Space Increase</span>
                            </div>
                        </div>
                        <div class="story-sdgs">
                            <img src="../uploads/SDG/SDG 11 SUSTAINABLE CITIES AND COMMUNITIES.jpg" alt="SDG 11" title="SDG 11">
                            <img src="../uploads/SDG/SDG 9 INDUSTRY, INNOVATION AND INFRASTRUCTURE.jpg" alt="SDG 9" title="SDG 9">
                        </div>
                    </div>
                    <div class="story-actions">
                        <button class="action-btn primary">Read Full Story</button>
                        <button class="action-btn secondary">View Research</button>
                    </div>
                </div>

                <div class="story-card">
                    <div class="story-header">
                        <div class="award-badge national">Environmental Impact Award</div>
                        <div class="completion-date">Sep 2024</div>
                    </div>
                    <div class="story-body">
                        <h3>Marine Conservation and Biodiversity</h3>
                        <p class="story-authors">Dr. Lisa Park, Dr. Michael Torres</p>
                        <p class="story-description">
                            Led marine conservation efforts that restored 5 coral reef ecosystems and protected endangered marine species, increasing biodiversity by 80% in protected areas.
                        </p>
                        <div class="story-impact">
                            <div class="impact-stat">
                                <span class="impact-value">5</span>
                                <span class="impact-label">Reefs Restored</span>
                            </div>
                            <div class="impact-stat">
                                <span class="impact-value">80%</span>
                                <span class="impact-label">Biodiversity Increase</span>
                            </div>
                            <div class="impact-stat">
                                <span class="impact-value">25</span>
                                <span class="impact-label">Species Protected</span>
                            </div>
                        </div>
                        <div class="story-sdgs">
                            <img src="../uploads/SDG/SDG 14 LIFE BELOW WATER.jpg" alt="SDG 14" title="SDG 14">
                            <img src="../uploads/SDG/SDG 15 LIFE ON LAND.jpg" alt="SDG 15" title="SDG 15">
                        </div>
                    </div>
                    <div class="story-actions">
                        <button class="action-btn primary">Read Full Story</button>
                        <button class="action-btn secondary">View Research</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Impact Statistics -->
        <div class="impact-stats-section">
            <h2 class="section-title">📊 Overall Impact</h2>
            <div class="impact-stats-grid">
                <div class="impact-stat-card">
                    <div class="stat-icon">🏆</div>
                    <div class="stat-content">
                        <div class="stat-number">42</div>
                        <div class="stat-label">Award-Winning Projects</div>
                        <div class="stat-description">Recognized for excellence and innovation</div>
                    </div>
                </div>
                <div class="impact-stat-card">
                    <div class="stat-icon">🌍</div>
                    <div class="stat-content">
                        <div class="stat-number">250K+</div>
                        <div class="stat-label">Lives Impacted</div>
                        <div class="stat-description">Direct beneficiaries of research outcomes</div>
                    </div>
                </div>
                <div class="impact-stat-card">
                    <div class="stat-icon">📈</div>
                    <div class="stat-content">
                        <div class="stat-number">85%</div>
                        <div class="stat-label">Success Rate</div>
                        <div class="stat-description">Projects achieving intended outcomes</div>
                    </div>
                </div>
                <div class="impact-stat-card">
                    <div class="stat-icon">🌱</div>
                    <div class="stat-content">
                        <div class="stat-number">17</div>
                        <div class="stat-label">SDGs Addressed</div>
                        <div class="stat-description">Comprehensive sustainable development coverage</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.success-content {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.featured-story {
    background: white;
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.featured-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.featured-header h2 {
    font-size: 28px;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

.featured-badge {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
}

.featured-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    align-items: start;
}

.featured-details h3 {
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 8px 0;
}

.featured-authors {
    font-size: 16px;
    color: #64748b;
    margin-bottom: 16px;
}

.featured-description {
    font-size: 15px;
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 20px;
}

.featured-achievements {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin-bottom: 20px;
}

.achievement-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.achievement-icon {
    font-size: 18px;
}

.achievement-text {
    font-size: 14px;
    color: #64748b;
}

.featured-sdgs {
    display: flex;
    gap: 8px;
}

.featured-sdgs img {
    width: 40px;
    height: 40px;
    border-radius: 8px;
    object-fit: cover;
}

.success-stories-section {
    background: white;
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.section-header h2 {
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

.filter-options {
    display: flex;
    gap: 12px;
}

.filter-options select {
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
    background: white;
}

.stories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 24px;
}

.story-card {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 24px;
    transition: all 0.3s ease;
}

.story-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.story-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.award-badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
    color: white;
}

.award-badge.national {
    background: #10b981;
}

.award-badge.international {
    background: #3b82f6;
}

.award-badge.institutional {
    background: #f59e0b;
}

.completion-date {
    font-size: 12px;
    color: #64748b;
    background: #f1f5f9;
    padding: 4px 8px;
    border-radius: 4px;
}

.story-body h3 {
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 8px 0;
}

.story-authors {
    font-size: 14px;
    color: #64748b;
    margin-bottom: 12px;
}

.story-description {
    font-size: 14px;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 16px;
}

.story-impact {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 16px;
}

.impact-stat {
    text-align: center;
    padding: 12px;
    background: #f8fafc;
    border-radius: 8px;
}

.impact-value {
    display: block;
    font-size: 18px;
    font-weight: 700;
    color: #10b981;
    margin-bottom: 4px;
}

.impact-label {
    font-size: 11px;
    color: #64748b;
}

.story-sdgs {
    display: flex;
    gap: 6px;
    margin-bottom: 16px;
}

.story-sdgs img {
    width: 24px;
    height: 24px;
    border-radius: 4px;
    object-fit: cover;
}

.story-actions {
    display: flex;
    gap: 8px;
}

.action-btn {
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.action-btn.primary {
    background: #10b981;
    color: white;
}

.action-btn.secondary {
    background: #f1f5f9;
    color: #64748b;
    border: 1px solid #e2e8f0;
}

.impact-stats-section {
    background: white;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.section-title {
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 24px;
    text-align: center;
}

.impact-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.impact-stat-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 24px;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 12px;
    border-left: 4px solid #10b981;
}

.stat-icon {
    font-size: 32px;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(16, 185, 129, 0.1);
    border-radius: 12px;
}

.stat-number {
    font-size: 28px;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 4px;
}

.stat-label {
    font-size: 14px;
    color: #64748b;
    margin-bottom: 4px;
}

.stat-description {
    font-size: 12px;
    color: #94a3b8;
}
</style>

<script>
function filterStories() {
    const awardFilter = document.getElementById('awardFilter').value;
    const sdgFilter = document.getElementById('sdgFilter').value;
    console.log('Filtering stories:', { award: awardFilter, sdg: sdgFilter });
    // Implementation for filtering stories
}
</script>

<?php include '../footer.php'; ?>
