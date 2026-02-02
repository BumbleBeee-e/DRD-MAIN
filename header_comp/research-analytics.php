<?php include '../header.php'; ?>

<link rel="stylesheet" href="analytics-styles.css">

<div class="analytics-page">
    <!-- Banner Section -->
    <div class="analytics-banner">
        <div class="banner-content">
            <h1 class="banner-title">📊 Research Analytics Dashboard</h1>
            <p class="banner-subtitle">Advanced analytics and insights for research performance and impact metrics</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="analytics-content">
        <!-- Analytics Overview -->
        <div class="analytics-overview-card">
            <div class="card-header">
                <h2 class="card-title">📈 Research Analytics Overview</h2>
                <div class="time-filter">
                    <select id="timeRange" class="time-select">
                        <option value="month">Last Month</option>
                        <option value="quarter" selected>Last Quarter</option>
                        <option value="year">Last Year</option>
                        <option value="all">All Time</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div class="analytics-grid">
                    <div class="analytics-card">
                        <div class="analytics-icon">📚</div>
                        <div class="analytics-info">
                            <div class="analytics-value">1,247</div>
                            <div class="analytics-label">Total Publications</div>
                            <div class="analytics-trend positive">+18.5%</div>
                        </div>
                    </div>
                    <div class="analytics-card">
                        <div class="analytics-icon">👥</div>
                        <div class="analytics-info">
                            <div class="analytics-value">89</div>
                            <div class="analytics-label">Active Researchers</div>
                            <div class="analytics-trend positive">+12.3%</div>
                        </div>
                    </div>
                    <div class="analytics-card">
                        <div class="analytics-icon">🔬</div>
                        <div class="analytics-info">
                            <div class="analytics-value">156</div>
                            <div class="analytics-label">Research Projects</div>
                            <div class="analytics-trend positive">+22.7%</div>
                        </div>
                    </div>
                    <div class="analytics-card">
                        <div class="analytics-icon">⭐</div>
                        <div class="analytics-info">
                            <div class="analytics-value">4.2</div>
                            <div class="analytics-label">Avg Impact Factor</div>
                            <div class="analytics-trend positive">+0.8</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-section">
            <div class="chart-row">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3>Research Categories Distribution</h3>
                        <div class="chart-actions">
                            <button class="chart-action-btn" onclick="exportChart('researchCategories')">
                                📥 Export
                            </button>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="researchCategoriesChart" width="400" height="300"></canvas>
                    </div>
                </div>
                <div class="chart-card">
                    <div class="chart-header">
                        <h3>Publication Trends</h3>
                        <div class="chart-actions">
                            <button class="chart-action-btn" onclick="exportChart('publicationTrends')">
                                📥 Export
                            </button>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="publicationTrendsChart" width="400" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Analytics -->
        <div class="detailed-analytics">
            <div class="analytics-tabs">
                <button class="tab-btn active" onclick="switchTab('performance')">Performance Metrics</button>
                <button class="tab-btn" onclick="switchTab('collaboration')">Collaboration Network</button>
                <button class="tab-btn" onclick="switchTab('quality')">Quality Indicators</button>
            </div>
            
            <div class="tab-content" id="performance-tab">
                <div class="performance-grid">
                    <div class="performance-card">
                        <h4>Research Output by Category</h4>
                        <div class="performance-list">
                            <div class="performance-item">
                                <span class="sdg-label">🌾 Agricultural Sciences</span>
                                <span class="sdg-value">342 publications</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 87%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="sdg-label">🧬 Biotechnology</span>
                                <span class="sdg-value">267 publications</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 92%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="sdg-label">🌍 Environmental Science</span>
                                <span class="sdg-value">198 publications</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 78%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="performance-card">
                        <h4>Impact Factor Analysis</h4>
                        <div class="impact-score-chart">
                            <canvas id="impactFactorChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-content" id="collaboration-tab" style="display: none;">
                <div class="performance-grid">
                    <div class="performance-card">
                        <h4>International Collaboration</h4>
                        <div class="performance-list">
                            <div class="performance-item">
                                <span class="sdg-label">🤝 Partner Institutions</span>
                                <span class="sdg-value">47 partners</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 85%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="sdg-label">🌍 Countries</span>
                                <span class="sdg-value">23 countries</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 72%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="sdg-label">📚 Joint Publications</span>
                                <span class="sdg-value">134 publications</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 94%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="performance-card">
                        <h4>Funding & Grants</h4>
                        <div class="performance-list">
                            <div class="performance-item">
                                <span class="sdg-label">💰 Total Funding</span>
                                <span class="sdg-value">₱12.5M</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 88%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="sdg-label">📄 Active Grants</span>
                                <span class="sdg-value">28 grants</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 76%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="sdg-label">✅ Success Rate</span>
                                <span class="sdg-value">82%</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 82%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-content" id="quality-tab" style="display: none;">
                <div class="performance-grid">
                    <div class="performance-card">
                        <h4>Quality Metrics</h4>
                        <div class="performance-list">
                            <div class="performance-item">
                                <span class="sdg-label">👨‍💼 Peer Review Success</span>
                                <span class="sdg-value">89%</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 89%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="sdg-label">⭐ Citation Impact</span>
                                <span class="sdg-value">4.2 avg</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 95%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="sdg-label">🏆 Quality Score</span>
                                <span class="sdg-value">95%</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 95%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="performance-card">
                        <h4>Research Excellence Indicators</h4>
                        <div class="performance-list">
                            <div class="performance-item">
                                <span class="sdg-label">📈 Growth Rate</span>
                                <span class="sdg-value">+18.5%</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 92%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="sdg-label">🎯 Target Achievement</span>
                                <span class="sdg-value">87%</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 87%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="sdg-label">🚀 Innovation Index</span>
                                <span class="sdg-value">78%</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 78%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.analytics-banner {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    padding: 60px 20px;
    text-align: center;
    margin-bottom: 40px;
}

.banner-content {
    max-width: 800px;
    margin: 0 auto;
}

.banner-title {
    font-size: 48px;
    font-weight: 800;
    margin-bottom: 16px;
    text-shadow: 0 2px 4px rgba(0,0,0,0.3);
}

.banner-subtitle {
    font-size: 18px;
    opacity: 0.9;
    line-height: 1.6;
}

.analytics-content {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 20px;
}

.time-filter {
    display: flex;
    align-items: center;
}

.time-select {
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: white;
    font-size: 14px;
    cursor: pointer;
}

.charts-section {
    margin-bottom: 32px;
}

.chart-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
    gap: 24px;
}

.chart-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.chart-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
}

.chart-action-btn {
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 12px;
    cursor: pointer;
    font-size: 12px;
    transition: all 0.2s ease;
}

.chart-action-btn:hover {
    background: #e2e8f0;
}

.chart-body {
    position: relative;
    height: 300px;
    background: #f8fafc;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    font-style: italic;
}

.chart-body::before {
    content: "📊 Chart visualization would appear here";
    font-size: 14px;
}

.detailed-analytics {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.analytics-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 24px;
    border-bottom: 1px solid #e2e8f0;
}

.tab-btn {
    background: none;
    border: none;
    padding: 12px 16px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    color: #64748b;
    border-bottom: 2px solid transparent;
    transition: all 0.2s ease;
}

.tab-btn.active {
    color: #0f7a2a;
    border-bottom-color: #0f7a2a;
}

.tab-btn:hover {
    color: #0f7a2a;
}

.tab-content {
    animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.performance-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 24px;
}

.performance-card {
    background: #f8fafc;
    border-radius: 12px;
    padding: 20px;
    border: 1px solid #e2e8f0;
}

.performance-card h4 {
    margin: 0 0 16px 0;
    font-size: 16px;
    font-weight: 600;
    color: #1e293b;
}

.performance-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.performance-item {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.sdg-label {
    font-size: 14px;
    font-weight: 500;
    color: #374151;
}

.sdg-value {
    font-size: 12px;
    color: #64748b;
    font-weight: 600;
}

.progress-bar {
    width: 100%;
    height: 8px;
    background: #e2e8f0;
    border-radius: 4px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #0f7a2a, #22c55e);
    border-radius: 4px;
    transition: width 1.5s ease-out;
}

.impact-score-chart {
    height: 200px;
    background: #f8fafc;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
    font-style: italic;
}

.impact-score-chart::before {
    content: "📈 Impact score chart would appear here";
    font-size: 14px;
}
</style>

<script>
// Tab switching functionality
function switchTab(tabName) {
    // Hide all tab contents
    const tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(content => {
        content.style.display = 'none';
    });
    
    // Remove active class from all tab buttons
    const tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(btn => {
        btn.classList.remove('active');
    });
    
    // Show selected tab content
    document.getElementById(tabName + '-tab').style.display = 'block';
    
    // Add active class to clicked button
    event.target.classList.add('active');
}

// Export chart functionality
function exportChart(chartName) {
    alert(`Exporting ${chartName} chart...`);
}

// Interactive effects
document.addEventListener('DOMContentLoaded', function() {
    // Animate progress bars on scroll
    const progressBars = document.querySelectorAll('.progress-fill');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const width = entry.target.style.width;
                entry.target.style.width = '0%';
                setTimeout(() => {
                    entry.target.style.transition = 'width 1.5s ease-out';
                    entry.target.style.width = width;
                }, 100);
            }
        });
    });

    progressBars.forEach(bar => observer.observe(bar));

    // Add hover effects to cards
    const cards = document.querySelectorAll('.analytics-card, .performance-card, .chart-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 4px 12px rgba(0,0,0,0.1)';
        });
    });
});
</script>

<?php include '../footer.php'; ?>
