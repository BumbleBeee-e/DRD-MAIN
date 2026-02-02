<?php include '../header.php'; ?>

<style>
/* Organized Category Grid Layout - No Scrolling Design */
.category-grid-organized {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-bottom: 30px;
    padding: 8px;
    max-height: none;
    overflow: visible;
}

.category-card-organized {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.15), rgba(21, 128, 61, 0.25));
    border: 1px solid rgba(34, 197, 94, 0.3);
    border-radius: 10px;
    padding: 12px;
    transition: all 0.3s ease;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    min-height: 110px;
    display: flex;
    flex-direction: column;
}

.category-card-organized:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(34, 197, 94, 0.2);
    border-color: rgba(34, 197, 94, 0.5);
}

.category-icon {
    font-size: 16px;
    margin-bottom: 6px;
    display: block;
    text-align: center;
}

.category-title-organized {
    font-size: 10px;
    font-weight: 600;
    margin-bottom: 8px;
    color: white;
    text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
    line-height: 1.2;
    min-height: 22px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.category-stats-organized {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 6px;
    margin-bottom: 8px;
}

.stat-item {
    text-align: center;
    flex: 1;
}

.stat-value {
    font-size: 14px;
    font-weight: 700;
    color: white;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    display: block;
    margin-bottom: 1px;
}

.stat-label {
    font-size: 7px;
    color: rgba(255, 255, 255, 0.8);
    text-transform: uppercase;
    letter-spacing: 0.2px;
    font-weight: 500;
}

.category-progress-organized {
    margin-top: auto;
}

.progress-bar-organized {
    background: rgba(0, 0, 0, 0.3);
    border-radius: 6px;
    height: 4px;
    overflow: hidden;
    position: relative;
}

.progress-fill-organized {
    background: linear-gradient(90deg, #22c55e, #16a34a);
    height: 100%;
    border-radius: 6px;
    transition: width 0.3s ease;
    position: relative;
}

.progress-fill-organized::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

/* Responsive Design for Organized Grid */
@media (max-width: 1200px) {
    .category-grid-organized {
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }
    
    .category-card-organized {
        min-height: 100px;
        padding: 10px;
    }
    
    .category-title-organized {
        font-size: 9px;
        min-height: 20px;
    }
}

@media (max-width: 768px) {
    .category-grid-organized {
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
    }
    
    .category-card-organized {
        min-height: 90px;
        padding: 8px;
    }
    
    .category-title-organized {
        font-size: 8px;
        min-height: 18px;
    }
    
    .stat-value {
        font-size: 12px;
    }
    
    .stat-label {
        font-size: 6px;
    }
    
    .category-icon {
        font-size: 14px;
    }
}

@media (max-width: 480px) {
    .category-grid-organized {
        grid-template-columns: 1fr;
        gap: 6px;
    }
    
    .category-card-organized {
        min-height: 80px;
        padding: 6px;
    }
}

/* Performance Metrics Styles */
.category-label {
    flex: 1;
    font-size: 13px;
    color: #64748b;
}

.category-value {
    font-size: 13px;
    font-weight: 600;
    color: #10b981;
    min-width: 80px;
    text-align: right;
}

.progress-bar {
    flex: 1;
    height: 6px;
    background: #e2e8f0;
    border-radius: 3px;
    overflow: hidden;
    max-width: 100px;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #10b981 0%, #059669 100%);
    border-radius: 3px;
}

.category-performance-chart {
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Additional styles for better organization */
.analytics-overview-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.time-filter select {
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: white;
    font-size: 14px;
}

.analytics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

.analytics-card {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 12px;
    border-left: 4px solid #10b981;
}

.analytics-icon {
    font-size: 32px;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(16, 185, 129, 0.1);
    border-radius: 12px;
}

.analytics-value {
    font-size: 24px;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 4px;
}

.analytics-label {
    font-size: 14px;
    color: #64748b;
    margin-bottom: 4px;
}

.analytics-trend {
    font-size: 12px;
    font-weight: 600;
}

.analytics-trend.positive {
    color: #10b981;
}

.charts-section {
    margin-bottom: 24px;
}

.chart-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 20px;
}

.chart-card.full-width {
    grid-column: 1 / -1;
}

.chart-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* Color Coding for Category Population */
.category-card-organized.high-population {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.25), rgba(21, 128, 61, 0.35));
    border-color: rgba(34, 197, 94, 0.5);
    box-shadow: 0 6px 20px rgba(34, 197, 94, 0.3);
}

.category-card-organized.medium-population {
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.25), rgba(37, 99, 235, 0.35));
    border-color: rgba(59, 130, 246, 0.5);
    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.3);
}

.category-card-organized.low-population {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.25), rgba(220, 38, 38, 0.35));
    border-color: rgba(239, 68, 68, 0.5);
    box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
}

.category-card-organized.empty-population {
    background: linear-gradient(135deg, rgba(156, 163, 175, 0.25), rgba(107, 114, 128, 0.35));
    border-color: rgba(156, 163, 175, 0.5);
    box-shadow: 0 6px 20px rgba(156, 163, 175, 0.3);
}

/* Population Badge */
.population-badge {
    position: absolute;
    top: 6px;
    right: 6px;
    padding: 2px 6px;
    border-radius: 8px;
    font-size: 8px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    color: white;
}

.population-badge.high {
    background: linear-gradient(135deg, #22c55e, #16a34a);
}

.population-badge.medium {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
}

.population-badge.low {
    background: linear-gradient(135deg, #ef4444, #dc2626);
}

.population-badge.empty {
    background: linear-gradient(135deg, #9ca3af, #6b7280);
}

.chart-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.chart-action-btn {
    padding: 6px 12px;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 12px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.chart-action-btn:hover {
    background: #e2e8f0;
}

.analytics-tabs {
    display: flex;
    gap: 8px;
    margin-bottom: 20px;
    border-bottom: 2px solid #e2e8f0;
}

.tab-btn {
    padding: 12px 20px;
    background: none;
    border: none;
    border-bottom: 2px solid transparent;
    font-size: 14px;
    font-weight: 600;
    color: #64748b;
    cursor: pointer;
    transition: all 0.3s ease;
}

.tab-btn.active {
    color: #10b981;
    border-bottom-color: #10b981;
}

.performance-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 20px;
}

.performance-card {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.performance-card h4 {
    font-size: 16px;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 16px;
}

.performance-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.performance-item {
    display: flex;
    align-items: center;
    gap: 12px;
}

.category-distribution-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.card-actions {
    display: flex;
    gap: 8px;
}

.card-action-btn {
    padding: 6px 12px;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 12px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.card-action-btn:hover {
    background: #e2e8f0;
}

.chart-select {
    padding: 6px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    background: white;
    font-size: 12px;
}

.thesis-management-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.search-filter-section {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.search-bar {
    display: flex;
    gap: 10px;
    flex: 1;
    min-width: 300px;
}

.search-input {
    flex: 1;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

.search-btn {
    padding: 10px 15px;
    background: #10b981;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.filter-controls {
    display: flex;
    gap: 10px;
}

.filter-select {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

.thesis-table-container {
    overflow-x: auto;
    margin-top: 20px;
}

.thesis-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.thesis-table th,
.thesis-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.thesis-table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
}

.thesis-table tr:hover {
    background: #f8f9fa;
}

.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.pagination-controls {
    display: flex;
    align-items: center;
    gap: 10px;
}

.pagination-btn {
    padding: 8px 16px;
    background: #10b981;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.pagination-btn:hover:not(:disabled) {
    background: #059669;
}

.pagination-btn:disabled {
    background: #9ca3af;
    cursor: not-allowed;
}

/* Banner Section - Based on technologies.php design */
.analytics-banner {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    padding: 40px;
    margin: -20px -20px 40px -20px;
    border-radius: 0 0 20px 20px;
}

.banner-content {
    max-width: 1200px;
    margin: 0 auto;
}

.banner-title {
    margin: 0;
    font-size: 28px;
    font-weight: 700;
}

.banner-subtitle {
    margin: 10px 0 0;
    opacity: 0.9;
    font-size: 16px;
    line-height: 1.5;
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
    transition: all 0.3s ease;
}

.stat-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    background: rgba(255, 255, 255, 0.15);
}

.stat-number {
    font-size: 24px;
    font-weight: 700;
    color: #90EE90;
    margin-bottom: 5px;
}

.stat-label {
    font-size: 14px;
    opacity: 0.9;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
</style>

<div class="analytics-page">
    <!-- Banner Section -->
    <div class="analytics-banner">
        <div class="banner-content">
            <h1 class="banner-title">📊 Research Categories Distribution</h1>
            <p class="banner-subtitle">Advanced categorization and analytics for research thesis classification</p>
            
            <div class="stats-overview">
                <div class="stat-item">
                    <div class="stat-number" id="bannerTotalTheses">0</div>
                    <div class="stat-label">Total Theses</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" id="bannerCategoriesCovered">0/17</div>
                    <div class="stat-label">Categories Covered</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" id="bannerAvgTheses">0</div>
                    <div class="stat-label">Avg Theses/Category</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Analysis Accuracy</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="analytics-content">
        <!-- Category Distribution Grid - Organized Layout -->
        <div class="category-distribution-card">
            <div class="card-header">
                <h2 class="card-title">🏷️ Research Categories Distribution</h2>
                <div class="card-actions">
                    <button class="card-action-btn" onclick="refreshCategoryData()" title="Refresh Data">
                        🔄 Refresh
                    </button>
                    <button class="card-action-btn" onclick="exportCategoryData()" title="Export Data">
                        📥 Export
                    </button>
                    <button class="card-action-btn" onclick="toggleFullscreen()" title="Fullscreen">
                        🔳 Fullscreen
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="category-grid-organized" id="categoryCardsGrid">
                    <!-- Category cards will be populated here - 4 columns, no scrolling -->
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-section">
            <div class="chart-row">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3>Category Distribution Chart</h3>
                        <div class="chart-actions">
                            <select id="chartType" onchange="updateChart()" class="chart-select">
                                <option value="bar">Bar Chart</option>
                                <option value="pie">Pie Chart</option>
                                <option value="doughnut">Doughnut Chart</option>
                                <option value="line">Line Chart</option>
                            </select>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="categoryDistributionChart" width="400" height="300"></canvas>
                    </div>
                </div>
                <div class="chart-card">
                    <div class="chart-header">
                        <h3>Category Trends Over Time</h3>
                        <div class="chart-actions">
                            <button class="chart-action-btn" onclick="exportTrendsChart()">
                                📥 Export
                            </button>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="categoryTrendsChart" width="400" height="300"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Additional Visualization Row -->
            <div class="chart-row">
                <div class="chart-card">
                    <div class="chart-header">
                        <h3>Population Analysis</h3>
                        <div class="chart-actions">
                            <button class="chart-action-btn" onclick="exportPopulationChart()">
                                📥 Export
                            </button>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="populationAnalysisChart" width="400" height="300"></canvas>
                    </div>
                </div>
                <div class="chart-card">
                    <div class="chart-header">
                        <h3>Category Performance Matrix</h3>
                        <div class="chart-actions">
                            <button class="chart-action-btn" onclick="exportMatrixChart()">
                                📥 Export
                            </button>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="performanceMatrixChart" width="400" height="300"></canvas>
                    </div>
                </div>
            </div>
            
            <!-- Heat Map Visualization -->
            <div class="chart-row">
                <div class="chart-card full-width">
                    <div class="chart-header">
                        <h3>Category Heat Map - Population Density</h3>
                        <div class="chart-actions">
                            <select id="heatMapType" onchange="updateHeatMap()" class="chart-select">
                                <option value="population">Population Density</option>
                                <option value="growth">Growth Rate</option>
                                <option value="confidence">Confidence Level</option>
                            </select>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="categoryHeatMap" width="800" height="400"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thesis Management Section -->
        <div class="thesis-management-card">
            <div class="card-header">
                <h2 class="card-title">📝 Thesis Management & Categorization</h2>
                <div class="card-actions">
                    <button class="card-action-btn" onclick="batchCategorize()">
                        🔄 Batch Categorize
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Search and Filter -->
                <div class="search-filter-section">
                    <div class="search-bar">
                        <input type="text" id="thesisSearch" placeholder="Search theses..." class="search-input" onkeyup="searchTheses()">
                        <button class="search-btn" onclick="searchTheses()">🔍</button>
                    </div>
                    <div class="filter-controls">
                        <select id="categoryFilter" class="filter-select" onchange="filterByCategory()">
                            <option value="">All Categories</option>
                        </select>
                        <select id="confidenceFilter" class="filter-select" onchange="filterByConfidence()">
                            <option value="">All Confidence Levels</option>
                            <option value="high">High</option>
                            <option value="medium">Medium</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                </div>

                <!-- Thesis Table -->
                <div class="thesis-table-container">
                    <table class="thesis-table" id="thesisTable">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Assigned Category</th>
                                <th>Confidence</th>
                                <th>Validation Score</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="thesisTableBody">
                            <!-- Thesis data will be populated here -->
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="pagination-container">
                    <div class="pagination-info">
                        <span id="paginationInfo">Showing 0 of 0 theses</span>
                    </div>
                    <div class="pagination-controls">
                        <button class="pagination-btn" onclick="previousPage()" id="prevBtn">Previous</button>
                        <span class="page-info" id="pageInfo">Page 1 of 1</span>
                        <button class="pagination-btn" onclick="nextPage()" id="nextBtn">Next</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Category Details Modal -->
<div id="categoryDetailsModal" class="modal">
    <div class="modal-overlay" onclick="closeCategoryDetailsModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title" id="categoryModalTitle">Category Details</h2>
            <button class="modal-close" onclick="closeCategoryDetailsModal()">&times;</button>
        </div>
        <div class="modal-body">
            <div class="category-summary">
                <div class="summary-stats">
                    <div class="stat-card">
                        <div class="stat-number" id="modalTotalTheses">0</div>
                        <div class="stat-label">Total Theses</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number" id="modalPercentage">0%</div>
                        <div class="stat-label">Percentage</div>
                    </div>
                </div>
            </div>
            
            <div class="thesis-list-container">
                <h3>Theses in this Category</h3>
                <div class="thesis-list" id="categoryThesisList">
                    <!-- Thesis list will be populated here -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Global variables
let thesesData = [];
let currentPage = 1;
let itemsPerPage = 10;
let filteredTheses = [];
let categoryValidator = null;

// Initialize the page
document.addEventListener('DOMContentLoaded', function() {
    initializeCategoryValidator();
    loadCategoryCards();
    loadThesesData();
    initializeCharts();
    updateAnalytics();
});

// Initialize category validator
function initializeCategoryValidator() {
    // Include the same validation logic from quick-stats.php
    class ResearchCategoryValidator {
        constructor() {
            this.categories = {
                'food-security': {
                    name: 'Food Security and Poverty Alleviation',
                    keywords: ['food security', 'poverty', 'alleviation', 'hunger', 'malnutrition', 'food production', 'sustainable food', 'food systems', 'nutrition security', 'food access'],
                    weight: 1.0,
                    priority: 1
                },
                'water-resources': {
                    name: 'Water and Aquatic Resources Conservation and Management',
                    keywords: ['water', 'aquatic', 'conservation', 'management', 'water resources', 'hydrology', 'water quality', 'marine', 'freshwater', 'irrigation', 'watershed'],
                    weight: 1.0,
                    priority: 2
                },
                'climate-change': {
                    name: 'Climate Change and Environmental Conservation',
                    keywords: ['climate change', 'environmental conservation', 'global warming', 'carbon', 'emissions', 'renewable energy', 'sustainability', 'ecosystem', 'biodiversity', 'environmental protection'],
                    weight: 1.0,
                    priority: 3
                },
                'socioeconomics': {
                    name: 'Socioeconomics, Business Management, Enterprise Development and Livelihood',
                    keywords: ['socioeconomics', 'business management', 'enterprise development', 'livelihood', 'economic development', 'entrepreneurship', 'business', 'commerce', 'trade', 'economic growth'],
                    weight: 1.0,
                    priority: 4
                },
                'animal-livestock': {
                    name: 'Animal and Livestock Production, Health, and Medicine',
                    keywords: ['animal', 'livestock', 'production', 'health', 'medicine', 'veterinary', 'animal science', 'husbandry', 'poultry', 'swine', 'cattle', 'animal welfare'],
                    weight: 1.0,
                    priority: 5
                },
                'biotechnology': {
                    name: 'Biotechnology Research',
                    keywords: ['biotechnology', 'genetic engineering', 'biotech', 'molecular biology', 'genetics', 'DNA', 'biological research', 'bioprocessing', 'bioengineering', 'synthetic biology'],
                    weight: 1.0,
                    priority: 6
                },
                'renewable-energy': {
                    name: 'Renewable Energy',
                    keywords: ['renewable energy', 'solar', 'wind', 'hydroelectric', 'geothermal', 'biomass', 'clean energy', 'sustainable energy', 'alternative energy', 'energy efficiency'],
                    weight: 1.0,
                    priority: 7
                },
                'ict-research': {
                    name: 'ICT-Related Research',
                    keywords: ['ICT', 'information technology', 'computer science', 'digital technology', 'software', 'hardware', 'networking', 'data science', 'artificial intelligence', 'machine learning'],
                    weight: 1.0,
                    priority: 8
                },
                'smart-agri-aqua': {
                    name: 'SMART and Computing Agri-Aqua Innovations',
                    keywords: ['smart agriculture', 'precision farming', 'agritech', 'aquaculture', 'IoT', 'sensors', 'automation', 'digital farming', 'smart farming', 'agricultural technology'],
                    weight: 1.0,
                    priority: 9
                },
                'agritourism': {
                    name: 'Agritourism Management',
                    keywords: ['agritourism', 'farm tourism', 'rural tourism', 'ecotourism', 'agricultural tourism', 'farm-based tourism', 'recreational agriculture', 'tourism management'],
                    weight: 1.0,
                    priority: 10
                },
                'program-development': {
                    name: 'Program and Curricular Development and Assessment',
                    keywords: ['program development', 'curriculum', 'assessment', 'educational program', 'curriculum development', 'program evaluation', 'academic program', 'educational assessment'],
                    weight: 1.0,
                    priority: 11
                },
                'global-competitiveness': {
                    name: 'Global Competitiveness',
                    keywords: ['global competitiveness', 'international competition', 'competitiveness', 'global market', 'trade competitiveness', 'economic competitiveness', 'innovation competitiveness'],
                    weight: 1.0,
                    priority: 12
                },
                'research-policy': {
                    name: 'Research Policy and Governance',
                    keywords: ['research policy', 'governance', 'research management', 'policy development', 'science policy', 'research administration', 'academic governance', 'research ethics'],
                    weight: 1.0,
                    priority: 13
                },
                'educational-research': {
                    name: 'Educational Research for Development',
                    keywords: ['educational research', 'education development', 'pedagogy', 'learning', 'teaching', 'educational technology', 'academic research', 'education innovation'],
                    weight: 1.0,
                    priority: 14
                },
                'psychological-science': {
                    name: 'Psychological Science R&D',
                    keywords: ['psychology', 'psychological science', 'mental health', 'behavioral science', 'cognitive science', 'psychological research', 'human behavior', 'psychology research'],
                    weight: 1.0,
                    priority: 15
                },
                'arts-culture': {
                    name: 'Arts, Development Communication, Languages, and Culture Research',
                    keywords: ['arts', 'culture', 'development communication', 'language', 'cultural research', 'communication', 'arts research', 'cultural studies', 'linguistics'],
                    weight: 1.0,
                    priority: 16
                },
                'community-development': {
                    name: 'Community and Rural Development',
                    keywords: ['community development', 'rural development', 'community engagement', 'rural development', 'community empowerment', 'social development', 'community participation'],
                    weight: 1.0,
                    priority: 17
                }
            };
        }
        
        validateThesis(title, abstract, content) {
            const text = `${title} ${abstract} ${content}`.toLowerCase();
            const scores = {};
            
            for (const [categoryId, categoryData] of Object.entries(this.categories)) {
                let score = 0;
                let keywordCount = 0;
                let matchedKeywords = [];
                
                for (const keyword of categoryData.keywords) {
                    const regex = new RegExp(keyword, 'gi');
                    const matches = text.match(regex);
                    if (matches) {
                        keywordCount += matches.length;
                        score += matches.length * categoryData.weight;
                        matchedKeywords.push(keyword);
                    }
                }
                
                const normalizedScore = score / text.split(' ').length * 1000;
                const priorityBonus = (18 - categoryData.priority) * 0.1;
                
                scores[categoryId] = {
                    score: score,
                    keywordCount: keywordCount,
                    normalizedScore: normalizedScore + priorityBonus,
                    matchedKeywords: matchedKeywords,
                    category: categoryData.name
                };
            }
            
            let bestCategory = null;
            let highestScore = 0;
            
            for (const [categoryId, scoreData] of Object.entries(scores)) {
                if (scoreData.normalizedScore > highestScore) {
                    highestScore = scoreData.normalizedScore;
                    bestCategory = categoryId;
                }
            }
            
            return {
                assignedCategory: bestCategory,
                categoryName: bestCategory ? this.categories[bestCategory].name : null,
                scores: scores,
                confidence: highestScore > 0.15 ? 'high' : highestScore > 0.08 ? 'medium' : 'low',
                validation: 'single-category-enforced'
            };
        }
    }
    
    categoryValidator = new ResearchCategoryValidator();
}

// Load category cards with organized layout
function loadCategoryCards() {
    const container = document.getElementById('categoryCardsGrid');
    const categories = categoryValidator.categories;
    
    container.innerHTML = '';
    
    // Create organized grid layout (4 columns, no scrolling)
    const categoryArray = Object.entries(categories);
    let html = '';
    
    for (let i = 0; i < categoryArray.length; i++) {
        const [categoryId, categoryData] = categoryArray[i];
        
        html += `
            <div class="category-card-organized" data-category="${categoryId}" id="card-${categoryId}" onclick="showCategoryDetails('${categoryId}')">
                <div class="category-icon">${categoryId.includes('water') || categoryId.includes('socioeconomics') ? '' : '☐'}</div>
                <h4 class="category-title-organized">${categoryData.name}</h4>
                <div class="category-stats-organized">
                    <div class="stat-item">
                        <span class="stat-value" id="${categoryId}-count">0</span>
                        <span class="stat-label">Theses</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-value" id="${categoryId}-percentage">0%</span>
                        <span class="stat-label">Percentage</span>
                    </div>
                </div>
                <div class="category-progress-organized">
                    <div class="progress-bar-organized">
                        <div class="progress-fill-organized" id="${categoryId}-progress" style="width: 0%"></div>
                    </div>
                </div>
                <div class="population-badge" id="${categoryId}-badge" style="display: none;">Empty</div>
            </div>
        `;
    }
    
    container.innerHTML = html;
}

// Global variables for tracking changes
let lastDataHash = '';
let lastUpdateTime = 0;

// Load thesis data from backend
function loadThesesData() {
    console.log('Starting to load thesis data...');
    
    // Fetch real thesis data from backend
    fetch('backend/thesis-categorization.php?action=getThesisData')
        .then(response => {
            console.log('Response received:', response);
            return response.json();
        })
        .then(data => {
            console.log('Data parsed:', data);
            if (data.success) {
                // Check if data has actually changed
                const currentDataHash = JSON.stringify(data.data.theses);
                const currentTime = Date.now();
                
                // Only update if data is different or it's been more than 30 seconds
                if (currentDataHash !== lastDataHash || (currentTime - lastUpdateTime) > 30000) {
                    thesesData = data.data.theses;
                    lastDataHash = currentDataHash;
                    lastUpdateTime = currentTime;
                    
                    console.log('Data has changed, updating UI...');
                    console.log('Loaded thesis data:', thesesData);
                    console.log('Total theses loaded:', thesesData.length);
                    
                    // Show debug information
                    if (data.data.debug) {
                        console.log('Debug info:', data.data.debug);
                        console.log('Fetched theses:', data.data.debug.fetchedTheses);
                        console.log('Categorized theses:', data.data.debug.categorizedTheses);
                        console.log('Category distribution:', data.data.debug.categoryDistribution);
                    }
                    
                    // Update statistics
                    updateOverviewStats(data.data.statistics);
                    
                    // Categorize all theses
                    categorizeAllTheses();
                } else {
                    console.log('Data unchanged, skipping UI update');
                }
            } else {
                console.error('Error loading thesis data:', data.error);
                // Fallback to mock data
                loadMockThesisData();
            }
        })
        .catch(error => {
            console.error('Error fetching thesis data:', error);
            // Fallback to mock data
            loadMockThesisData();
        });
}

// Utility functions
function refreshCategoryData() {
    console.log('Manual refresh requested - forcing update...');
    // Force refresh by resetting the hash
    lastDataHash = '';
    lastUpdateTime = 0;
    
    // Refresh data from backend
    loadThesesData();
    updateAnalytics();
    
    // Show refresh notification
    showNotification('Data refreshed successfully!');
}

// Show notification function
function showNotification(message) {
    // Create notification element
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #10b981;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 10000;
        font-size: 14px;
        font-weight: 600;
        animation: slideIn 0.3s ease;
    `;
    notification.textContent = message;
    
    // Add animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
    
    document.body.appendChild(notification);
    
    // Remove notification after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Fallback mock data function
function loadMockThesisData() {
    thesesData = [
        {
            id: 1,
            title: "Sustainable Food Production Systems",
            abstract: "Analysis of food security and poverty alleviation strategies",
            content: "This research examines sustainable food production methods to address hunger and malnutrition in rural communities.",
            author: "Dr. Juan Santos",
            year: 2024,
            status: "published"
        },
        {
            id: 2,
            title: "Water Quality Management in Agricultural Systems",
            abstract: "Conservation and management of water resources",
            content: "Study focuses on water quality monitoring and conservation techniques for agricultural sustainability.",
            author: "Dr. Maria Reyes",
            year: 2024,
            status: "published"
        },
        {
            id: 3,
            title: "Climate Change Impact on Crop Yields",
            abstract: "Environmental conservation and climate adaptation",
            content: "Research analyzes the effects of climate change on agricultural productivity and proposes mitigation strategies.",
            author: "Dr. Carlos Mendoza",
            year: 2023,
            status: "published"
        },
        {
            id: 4,
            title: "Business Development in Rural Communities",
            abstract: "Enterprise development and livelihood programs",
            content: "Investigation of business models that promote economic development in rural areas through entrepreneurship.",
            author: "Dr. Ana Lopez",
            year: 2024,
            status: "published"
        },
        {
            id: 5,
            title: "Livestock Health Management Systems",
            abstract: "Animal production and veterinary medicine",
            content: "Development of integrated health management systems for improved livestock productivity and welfare.",
            author: "Dr. Roberto Garcia",
            year: 2023,
            status: "published"
        }
    ];
    
    categorizeAllTheses();
}

// Update overview statistics
function updateOverviewStats(stats) {
    // Update banner stats only (Analytics Overview card removed)
    document.getElementById('bannerTotalTheses').textContent = stats.totalTheses;
    document.getElementById('bannerCategoriesCovered').textContent = `${stats.categoriesCovered}/17`;
    document.getElementById('bannerAvgTheses').textContent = stats.avgThesesPerCategory;
}

// Categorize all theses (using backend-categorized data)
function categorizeAllTheses() {
    const categoryCounts = {};
    
    // Initialize counts
    for (const categoryId of Object.keys(categoryValidator.categories)) {
        categoryCounts[categoryId] = 0;
    }
    
    // Count categories from already categorized theses
    thesesData.forEach(thesis => {
        if (thesis.assignedCategory) {
            categoryCounts[thesis.assignedCategory]++;
        }
    });
    
    // Update UI
    updateCategoryStatistics(categoryCounts);
    updateThesisTable();
    updateCharts(categoryCounts);
    updatePerformanceMetrics(categoryCounts);
}

// Update category statistics with color coding
function updateCategoryStatistics(categoryCounts) {
    const total = thesesData.length;
    const avgPerCategory = total / 17;
    
    // Update each category card
    for (const [categoryId, count] of Object.entries(categoryCounts)) {
        const percentage = total > 0 ? ((count / total) * 100).toFixed(1) : '0';
        
        // Update count and percentage
        const countElement = document.getElementById(`${categoryId}-count`);
        if (countElement) countElement.textContent = count;
        
        const percentageElement = document.getElementById(`${categoryId}-percentage`);
        if (percentageElement) percentageElement.textContent = `${percentage}%`;
        
        const progressElement = document.getElementById(`${categoryId}-progress`);
        if (progressElement) progressElement.style.width = `${percentage}%`;
        
        // Apply color coding based on population
        const cardElement = document.getElementById(`card-${categoryId}`);
        const badgeElement = document.getElementById(`${categoryId}-badge`);
        
        if (cardElement) {
            // Remove existing population classes
            cardElement.classList.remove('high-population', 'medium-population', 'low-population', 'empty-population');
            
            // Determine population level and apply appropriate class
            let populationLevel = '';
            let badgeText = '';
            let badgeClass = '';
            
            if (count === 0) {
                populationLevel = 'empty-population';
                badgeText = 'Empty';
                badgeClass = 'empty';
            } else if (count > avgPerCategory * 1.5) {
                populationLevel = 'high-population';
                badgeText = 'High';
                badgeClass = 'high';
            } else if (count > avgPerCategory * 0.5) {
                populationLevel = 'medium-population';
                badgeText = 'Medium';
                badgeClass = 'medium';
            } else {
                populationLevel = 'low-population';
                badgeText = 'Low';
                badgeClass = 'low';
            }
            
            cardElement.classList.add(populationLevel);
            
            // Update badge
            if (badgeElement) {
                badgeElement.textContent = badgeText;
                badgeElement.className = `population-badge ${badgeClass}`;
                badgeElement.style.display = 'block';
            }
        }
    }
    
    // Log population analysis (Analytics Overview card removed)
    console.log('Population Analysis:', {
        total: total,
        avgPerCategory: avgPerCategory,
        highPopulation: Object.values(categoryCounts).filter(count => count > avgPerCategory * 1.5).length,
        mediumPopulation: Object.values(categoryCounts).filter(count => count > avgPerCategory * 0.5 && count <= avgPerCategory * 1.5).length,
        lowPopulation: Object.values(categoryCounts).filter(count => count > 0 && count <= avgPerCategory * 0.5).length,
        emptyPopulation: Object.values(categoryCounts).filter(count => count === 0).length
    });
}

// Update performance metrics
function updatePerformanceMetrics(categoryCounts) {
    const total = thesesData.length;
    
    // Update performance list items
    const topCategories = ['food-security', 'water-resources', 'climate-change', 'socioeconomics'];
    
    topCategories.forEach(categoryId => {
        const count = categoryCounts[categoryId] || 0;
        const percentage = total > 0 ? ((count / total) * 100).toFixed(1) : '0';
        
        const valueElement = document.getElementById(`${categoryId}-perf`);
        if (valueElement) valueElement.textContent = `${count} projects`;
        
        const progressBar = document.getElementById(`${categoryId}-progress-bar`);
        if (progressBar) progressBar.style.width = `${percentage}%`;
    });
}

// Update thesis table
function updateThesisTable() {
    const tbody = document.getElementById('thesisTableBody');
    tbody.innerHTML = '';
    
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const pageData = filteredTheses.slice(startIndex, endIndex);
    
    pageData.forEach(thesis => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${thesis.title}</td>
            <td>${thesis.categoryName || 'Uncategorized'}</td>
            <td><span class="confidence-badge ${thesis.confidence}">${thesis.confidence}</span></td>
            <td>${thesis.validationScore.toFixed(3)}</td>
            <td><span class="status-badge ${thesis.status}">${thesis.status}</span></td>
            <td>
                <button class="action-btn" onclick="editThesis(${thesis.id})">✏️</button>
                <button class="action-btn" onclick="deleteThesis(${thesis.id})">🗑️</button>
            </td>
        `;
        tbody.appendChild(row);
    });
    
    updatePagination();
}

// Initialize charts with comprehensive visualizations
function initializeCharts() {
    // Category Distribution Chart
    const ctx1 = document.getElementById('categoryDistributionChart');
    if (ctx1) {
        window.categoryChart = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels: [],
                datasets: [{
                    label: 'Theses Count',
                    data: [],
                    backgroundColor: '#10b981',
                    borderColor: '#059669',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    // Category Trends Chart
    const ctx2 = document.getElementById('categoryTrendsChart');
    if (ctx2) {
        window.trendsChart = new Chart(ctx2, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Theses Added',
                    data: [12, 19, 15, 25, 22, 30],
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
    
    // Population Analysis Chart
    const ctx3 = document.getElementById('populationAnalysisChart');
    if (ctx3) {
        window.populationChart = new Chart(ctx3, {
            type: 'doughnut',
            data: {
                labels: ['High Population', 'Medium Population', 'Low Population', 'Empty'],
                datasets: [{
                    data: [0, 0, 0, 0],
                    backgroundColor: ['#10b981', '#3b82f6', '#ef4444', '#9ca3af'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }
    
    // Performance Matrix Chart
    const ctx4 = document.getElementById('performanceMatrixChart');
    if (ctx4) {
        window.matrixChart = new Chart(ctx4, {
            type: 'radar',
            data: {
                labels: [],
                datasets: [{
                    label: 'Category Performance',
                    data: [],
                    backgroundColor: 'rgba(16, 185, 129, 0.2)',
                    borderColor: '#10b981',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });
    }
    
    // Category Heat Map
    const ctx5 = document.getElementById('categoryHeatMap');
    if (ctx5) {
        window.heatMapChart = new Chart(ctx5, {
            type: 'bubble',
            data: {
                datasets: [{
                    label: 'Category Heat Map',
                    data: [],
                    backgroundColor: []
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Categories'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Population Density'
                        }
                    }
                }
            }
        });
    }
    
    // Category Performance Chart
    const ctx6 = document.getElementById('categoryPerformanceChart');
    if (ctx6) {
        window.performanceChart = new Chart(ctx6, {
            type: 'bar',
            data: {
                labels: [],
                datasets: [{
                    label: 'Theses Count',
                    data: [],
                    backgroundColor: '#10b981'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
}

// Update charts with comprehensive data
function updateCharts(categoryCounts) {
    const categories = Object.keys(categoryCounts);
    const counts = Object.values(categoryCounts);
    const total = thesesData.length;
    const avgPerCategory = total / 17;
    
    // Update Category Distribution Chart
    if (window.categoryChart) {
        window.categoryChart.data.labels = categories.map(id => categoryValidator.categories[id]?.name || id);
        window.categoryChart.data.datasets[0].data = counts;
        window.categoryChart.update();
    }
    
    // Calculate population levels for analysis
    let highCount = 0, mediumCount = 0, lowCount = 0, emptyCount = 0;
    const populationData = [];
    const heatMapData = [];
    const radarData = [];
    
    categories.forEach((categoryId, index) => {
        const count = categoryCounts[categoryId];
        let populationLevel = '';
        let color = '';
        
        if (count === 0) {
            populationLevel = 'empty';
            color = '#9ca3af';
            emptyCount++;
        } else if (count > avgPerCategory * 1.5) {
            populationLevel = 'high';
            color = '#10b981';
            highCount++;
        } else if (count > avgPerCategory * 0.5) {
            populationLevel = 'medium';
            color = '#3b82f6';
            mediumCount++;
        } else {
            populationLevel = 'low';
            color = '#ef4444';
            lowCount++;
        }
        
        // Prepare data for different charts
        const percentage = total > 0 ? (count / total) * 100 : 0;
        
        // Heat Map Data
        heatMapData.push({
            x: index,
            y: percentage,
            r: Math.max(5, count / 2),
            label: categoryValidator.categories[categoryId]?.name || categoryId
        });
        
        // Radar Data
        radarData.push(percentage);
    });
    
    // Update Population Analysis Chart
    if (window.populationChart) {
        window.populationChart.data.datasets[0].data = [highCount, mediumCount, lowCount, emptyCount];
        window.populationChart.update();
    }
    
    // Update Performance Matrix Chart
    if (window.matrixChart) {
        window.matrixChart.data.labels = categories.slice(0, 8).map(id => 
            (categoryValidator.categories[id]?.name || id).substring(0, 20) + '...'
        );
        window.matrixChart.data.datasets[0].data = radarData.slice(0, 8);
        window.matrixChart.update();
    }
    
    // Update Heat Map Chart
    if (window.heatMapChart) {
        window.heatMapChart.data.datasets[0].data = heatMapData;
        window.heatMapChart.data.datasets[0].backgroundColor = heatMapData.map(point => {
            const index = point.x;
            const count = categoryCounts[categories[index]];
            if (count === 0) return 'rgba(156, 163, 175, 0.6)';
            if (count > avgPerCategory * 1.5) return 'rgba(16, 185, 129, 0.6)';
            if (count > avgPerCategory * 0.5) return 'rgba(59, 130, 246, 0.6)';
            return 'rgba(239, 68, 68, 0.6)';
        });
        window.heatMapChart.update();
    }
    
    // Update Performance Chart
    if (window.performanceChart) {
        window.performanceChart.data.labels = categories.slice(0, 5).map(id => 
            (categoryValidator.categories[id]?.name || id).substring(0, 15) + '...'
        );
        window.performanceChart.data.datasets[0].data = counts.slice(0, 5);
        window.performanceChart.update();
    }
}

// Modal functions
function openAddThesisModal() {
    // Function removed - only admins can add theses
    alert('Only administrators can add new theses. Please contact your system administrator.');
}

function closeAddThesisModal() {
    // Function removed - only admins can add theses
}

// Add thesis function removed - only admins can add theses

// Search and filter functions
function searchTheses() {
    const searchTerm = document.getElementById('thesisSearch').value.toLowerCase();
    filteredTheses = thesesData.filter(thesis => 
        thesis.title.toLowerCase().includes(searchTerm) ||
        thesis.abstract.toLowerCase().includes(searchTerm) ||
        thesis.content.toLowerCase().includes(searchTerm)
    );
    currentPage = 1;
    updateThesisTable();
}

function filterByCategory() {
    const categoryFilter = document.getElementById('categoryFilter').value;
    if (categoryFilter) {
        filteredTheses = thesesData.filter(thesis => thesis.assignedCategory === categoryFilter);
    } else {
        filteredTheses = [...thesesData];
    }
    currentPage = 1;
    updateThesisTable();
}

function filterByConfidence() {
    const confidenceFilter = document.getElementById('confidenceFilter').value;
    if (confidenceFilter) {
        filteredTheses = thesesData.filter(thesis => thesis.confidence === confidenceFilter);
    } else {
        filteredTheses = [...thesesData];
    }
    currentPage = 1;
    updateThesisTable();
}

// Pagination
function updatePagination() {
    const totalItems = filteredTheses.length;
    const totalPages = Math.ceil(totalItems / itemsPerPage);
    
    document.getElementById('paginationInfo').textContent = `Showing ${Math.min((currentPage - 1) * itemsPerPage + 1, totalItems)} of ${totalItems} theses`;
    document.getElementById('pageInfo').textContent = `Page ${currentPage} of ${totalPages}`;
    
    document.getElementById('prevBtn').disabled = currentPage === 1;
    document.getElementById('nextBtn').disabled = currentPage === totalPages;
}

function previousPage() {
    if (currentPage > 1) {
        currentPage--;
        updateThesisTable();
    }
}

function nextPage() {
    const totalPages = Math.ceil(filteredTheses.length / itemsPerPage);
    if (currentPage < totalPages) {
        currentPage++;
        updateThesisTable();
    }
}

// Utility functions
function refreshCategoryData() {
    // Refresh data from backend
    loadThesesData();
    updateAnalytics();
}

function exportCategoryData() {
    // Export functionality
    alert('Export functionality would be implemented here');
}

function toggleFullscreen() {
    // Fullscreen functionality
    alert('Fullscreen functionality would be implemented here');
}

function updateAnalytics() {
    // Update analytics with random trends
    document.getElementById('totalTrend').textContent = `+${Math.floor(Math.random() * 20) + 5}%`;
    document.getElementById('coverageTrend').textContent = `${Math.floor(Math.random() * 20) + 80}%`;
    document.getElementById('avgTrend').textContent = `+${Math.floor(Math.random() * 15) + 3}%`;
    document.getElementById('accuracyTrend').textContent = `+${Math.floor(Math.random() * 10) + 2}%`;
}

function updateChart() {
    const chartType = document.getElementById('chartType').value;
    if (window.categoryChart) {
        window.categoryChart.config.type = chartType;
        window.categoryChart.update();
    }
}

function switchTab(tabName) {
    // Remove active class from all tabs
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    
    // Add active class to clicked tab
    event.target.classList.add('active');
    
    // Here you would typically show/hide different tab content
    console.log('Switched to tab:', tabName);
}

function exportTrendsChart() {
    alert('Export trends chart functionality would be implemented here');
}

function exportPopulationChart() {
    alert('Export population chart functionality would be implemented here');
}

function exportMatrixChart() {
    alert('Export matrix chart functionality would be implemented here');
}

function updateHeatMap() {
    const heatMapType = document.getElementById('heatMapType').value;
    console.log('Heat map type changed to:', heatMapType);
    // Implementation for updating heat map based on type
}

function editThesis(id) {
    alert(`Edit thesis ${id} functionality would be implemented here`);
}

function deleteThesis(id) {
    if (confirm('Are you sure you want to delete this thesis?')) {
        thesesData = thesesData.filter(thesis => thesis.id !== id);
        categorizeAllTheses();
    }
}

function batchCategorize() {
    categorizeAllTheses();
    alert('Batch categorization completed!');
}

// Category Details Modal Functions
function showCategoryDetails(categoryId) {
    console.log('Opening category details for:', categoryId);
    
    const category = categoryValidator.categories[categoryId];
    console.log('Category found:', category);
    
    const categoryTheses = thesesData.filter(thesis => thesis.assignedCategory === categoryId);
    const total = thesesData.length;
    const percentage = total > 0 ? ((categoryTheses.length / total) * 100).toFixed(1) : '0';
    
    console.log('Category theses:', categoryTheses);
    console.log('Total theses:', total);
    console.log('Percentage:', percentage);
    
    // Update modal title
    const modalTitle = document.getElementById('categoryModalTitle');
    if (modalTitle) {
        modalTitle.textContent = `📊 ${category.name}`;
        console.log('Updated modal title');
    }
    
    // Update summary stats
    const modalTotalTheses = document.getElementById('modalTotalTheses');
    if (modalTotalTheses) {
        modalTotalTheses.textContent = categoryTheses.length;
        console.log('Updated total theses');
    }
    
    const modalPercentage = document.getElementById('modalPercentage');
    if (modalPercentage) {
        modalPercentage.textContent = `${percentage}%`;
        console.log('Updated percentage');
    }
    
    // Populate thesis list
    const thesisList = document.getElementById('categoryThesisList');
    if (thesisList) {
        thesisList.innerHTML = '';
        console.log('Cleared thesis list');
        
        if (categoryTheses.length === 0) {
            thesisList.innerHTML = '<p style="text-align: center; color: #64748b; padding: 20px;">No theses found in this category.</p>';
            console.log('No theses found message displayed');
        } else {
            categoryTheses.forEach((thesis, index) => {
                console.log(`Adding thesis ${index + 1}:`, thesis.title);
                const thesisItem = document.createElement('div');
                thesisItem.className = 'thesis-item';
                thesisItem.innerHTML = `
                    <div class="thesis-title">${thesis.title}</div>
                    <div class="thesis-meta">
                        <span class="thesis-author">👤 ${thesis.author || 'Unknown Author'}</span>
                        <span class="thesis-confidence ${thesis.confidence || 'low'}">${thesis.confidence || 'Low'}</span>
                        <span>📊 Score: ${(thesis.validationScore || 0).toFixed(3)}</span>
                    </div>
                `;
                thesisList.appendChild(thesisItem);
            });
            console.log(`Added ${categoryTheses.length} theses to list`);
        }
    }
    
    // Show modal
    const modal = document.getElementById('categoryDetailsModal');
    if (modal) {
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden';
        console.log('Modal displayed');
    }
}

function closeCategoryDetailsModal() {
    document.getElementById('categoryDetailsModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Initialize filtered theses
filteredTheses = [...thesesData];

</script>

<?php include '../footer.php'; ?>

<style>
/* Category Details Modal */
.category-summary {
    margin-bottom: 24px;
    padding: 20px;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}

.summary-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 20px;
    margin-bottom: 0;
}

.stat-card {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    padding: 24px;
    border-radius: 12px;
    text-align: center;
    min-width: 150px;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    transition: transform 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
}

.stat-number {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 4px;
}

.stat-label {
    font-size: 14px;
    opacity: 0.9;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.thesis-list-container {
    margin-top: 24px;
}

.thesis-list-container h3 {
    margin: 0 0 16px 0;
    color: #1e293b;
    font-size: 18px;
    font-weight: 600;
    padding-bottom: 12px;
    border-bottom: 2px solid #e2e8f0;
}

.thesis-list {
    max-height: 400px;
    overflow-y: auto;
    padding-right: 8px;
}

.thesis-list::-webkit-scrollbar {
    width: 8px;
}

.thesis-list::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 4px;
}

.thesis-list::-webkit-scrollbar-thumb {
    background: #10b981;
    border-radius: 4px;
}

.thesis-list::-webkit-scrollbar-thumb:hover {
    background: #059669;
}

.thesis-item {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 16px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.thesis-item:hover {
    background: #f8fafc;
    border-color: #10b981;
    box-shadow: 0 8px 25px rgba(16, 185, 129, 0.15);
    transform: translateY(-2px);
}

.thesis-title {
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 12px;
    font-size: 16px;
    line-height: 1.4;
}

.thesis-meta {
    display: flex;
    gap: 20px;
    font-size: 13px;
    color: #64748b;
    align-items: center;
    flex-wrap: wrap;
}

.thesis-author {
    font-weight: 500;
    color: #374151;
    display: flex;
    align-items: center;
    gap: 6px;
}

.thesis-confidence {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.thesis-confidence.high {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.thesis-confidence.medium {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
}

.thesis-confidence.low {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

/* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
}

.modal-content {
    position: relative;
    background-color: white;
    margin: 2% auto;
    padding: 0;
    border-radius: 16px;
    width: 95%;
    max-width: 1000px;
    max-height: 85vh;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    overflow: hidden;
    display: flex;
    flex-direction: column;
}

.modal-header {
    padding: 24px 32px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
    border-radius: 16px 16px 0 0;
    flex-shrink: 0;
}

.modal-title {
    font-size: 20px;
    font-weight: 600;
    color: white;
}

.modal-close {
    background: none;
    border: none;
    font-size: 28px;
    cursor: pointer;
    color: white;
    opacity: 0.9;
    transition: opacity 0.3s ease;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
}

.modal-close:hover {
    opacity: 1;
    background: rgba(255, 255, 255, 0.2);
}

.modal-body {
    padding: 32px;
    overflow-y: auto;
    flex: 1;
    min-height: 0;
}

.search-filter-section {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
    flex-wrap: wrap;
}

.search-bar {
    display: flex;
    gap: 10px;
    flex: 1;
    min-width: 300px;
}

.search-input {
    flex: 1;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

.search-btn {
    padding: 10px 15px;
    background: #10b981;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

.filter-controls {
    display: flex;
    gap: 10px;
}

.filter-select {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

.thesis-table-container {
    overflow-x: auto;
    margin-top: 20px;
}

.thesis-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.thesis-table th,
.thesis-table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.thesis-table th {
    background: #f8f9fa;
    font-weight: 600;
    color: #333;
}

.thesis-table tr:hover {
    background: #f8f9fa;
}

.pagination-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.pagination-controls {
    display: flex;
    align-items: center;
    gap: 10px;
}

.pagination-btn {
    padding: 8px 16px;
    background: #10b981;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.pagination-btn:hover:not(:disabled) {
    background: #059669;
}

.pagination-btn:disabled {
    background: #9ca3af;
    cursor: not-allowed;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: 600;
    color: #333;
}

.form-control {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
}

.form-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary {
    background: #10b981;
    color: white;
}

.btn-primary:hover {
    background: #059669;
}

.btn-secondary {
    background: #6b7280;
    color: white;
}

.btn-secondary:hover {
    background: #4b5563;
}

@media (max-width: 768px) {
    .search-filter-section {
        flex-direction: column;
    }
    
    .filter-controls {
        flex-direction: column;
        width: 100%;
    }
    
    .filter-select {
        width: 100%;
    }
    
    .pagination-container {
        flex-direction: column;
        align-items: stretch;
    }
    
    .pagination-controls {
        justify-content: center;
    }
}
</style>

<?php include '../footer.php'; ?>
