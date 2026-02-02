<?php include '../header.php'; ?>

<link rel="stylesheet" href="analytics-styles.css">

<div class="analytics-page">
    <!-- Banner Section -->
    <div class="analytics-banner">
        <div class="banner-content">
            <h1 class="banner-title">📊 SDG Analytics Dashboard</h1>
            <p class="banner-subtitle">Advanced analytics and insights for Sustainable Development Goals</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="analytics-content">
        <!-- Analytics Overview -->
        <div class="analytics-overview-card">
            <div class="card-header">
                <h2 class="card-title">📈 Analytics Overview</h2>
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
                        <div class="analytics-icon">🎯</div>
                        <div class="analytics-info">
                            <div class="analytics-value">873</div>
                            <div class="analytics-label">Total SDG Research</div>
                            <div class="analytics-trend positive">+12.5%</div>
                        </div>
                    </div>
                    <div class="analytics-card">
                        <div class="analytics-icon">📊</div>
                        <div class="analytics-info">
                            <div class="analytics-value">17</div>
                            <div class="analytics-label">SDGs Covered</div>
                            <div class="analytics-trend positive">100%</div>
                        </div>
                    </div>
                    <div class="analytics-card">
                        <div class="analytics-icon">📈</div>
                        <div class="analytics-info">
                            <div class="analytics-value">73%</div>
                            <div class="analytics-label">Alignment Rate</div>
                            <div class="analytics-trend positive">+5.2%</div>
                        </div>
                    </div>
                    <div class="analytics-card">
                        <div class="analytics-icon">🌍</div>
                        <div class="analytics-info">
                            <div class="analytics-value">156</div>
                            <div class="analytics-label">Global Impact</div>
                            <div class="analytics-trend positive">+18.7%</div>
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
                        <h3>SDG Distribution</h3>
                        <div class="chart-actions">
                            <button class="chart-action-btn" onclick="exportChart('sdgDistribution')">
                                📥 Export
                            </button>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="sdgDistributionChart" width="400" height="300"></canvas>
                    </div>
                </div>
                <div class="chart-card">
                    <div class="chart-header">
                        <h3>Research Trends</h3>
                        <div class="chart-actions">
                            <button class="chart-action-btn" onclick="exportChart('researchTrends')">
                                📥 Export
                            </button>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="researchTrendsChart" width="400" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Analytics -->
        <div class="detailed-analytics">
            <div class="analytics-tabs">
                <button class="tab-btn active" onclick="switchTab('performance')">Performance Metrics</button>
                <button class="tab-btn" onclick="switchTab('comparison')">Comparative Analysis</button>
                <button class="tab-btn" onclick="switchTab('predictions')">Predictions</button>
            </div>
            
            <div class="tab-content" id="performance-tab">
                <div class="performance-grid">
                    <div class="performance-card">
                        <h4>Research Output by SDG</h4>
                        <div class="performance-list">
                            <div class="performance-item">
                                <span class="sdg-label">SDG 3 - Good Health</span>
                                <span class="sdg-value">67 projects</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 78%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="sdg-label">SDG 9 - Industry Innovation</span>
                                <span class="sdg-value">58 projects</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 67%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="sdg-label">SDG 11 - Sustainable Cities</span>
                                <span class="sdg-value">52 projects</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 60%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="performance-card">
                        <h4>Impact Score Analysis</h4>
                        <div class="impact-score-chart">
                            <canvas id="impactScoreChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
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

.chart-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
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

.sdg-label {
    flex: 1;
    font-size: 13px;
    color: #64748b;
}

.sdg-value {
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

.impact-score-chart {
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// SDG Distribution Chart
const sdgCtx = document.getElementById('sdgDistributionChart');
if (sdgCtx) {
    new Chart(sdgCtx, {
        type: 'doughnut',
        data: {
            labels: ['SDG 1', 'SDG 2', 'SDG 3', 'SDG 4', 'SDG 5', 'SDG 6', 'SDG 7', 'SDG 8', 'SDG 9', 'SDG 10', 'SDG 11', 'SDG 12', 'SDG 13', 'SDG 14', 'SDG 15', 'SDG 16', 'SDG 17'],
            datasets: [{
                data: [42, 38, 67, 55, 41, 36, 35, 44, 58, 31, 52, 27, 73, 39, 48, 33, 46],
                backgroundColor: [
                    '#E5243B', '#DDA63A', '#4C9F38', '#C5192D', '#FF3A21', '#26BDE2',
                    '#FCC30B', '#A21942', '#FD6925', '#DD1367', '#FD9D24', '#BF8B2E',
                    '#3F7E44', '#0A97D9', '#56C02B', '#00689D', '#19486A'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

// Research Trends Chart
const trendsCtx = document.getElementById('researchTrendsChart');
if (trendsCtx) {
    new Chart(trendsCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Research Output',
                data: [45, 52, 48, 61, 58, 67, 72, 69, 75, 82, 78, 87],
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

// Impact Score Chart
const impactCtx = document.getElementById('impactScoreChart');
if (impactCtx) {
    new Chart(impactCtx, {
        type: 'bar',
        data: {
            labels: ['SDG 1', 'SDG 2', 'SDG 3', 'SDG 4', 'SDG 5'],
            datasets: [{
                label: 'Impact Score',
                data: [85, 92, 94, 78, 88],
                backgroundColor: '#10b981'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100
                }
            }
        }
    });
}

function switchTab(tabName) {
    // Remove active class from all tabs
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    
    // Add active class to clicked tab
    event.target.classList.add('active');
    
    // Here you would typically show/hide different tab content
    console.log('Switched to tab:', tabName);
}

function exportChart(chartName) {
    console.log('Exporting chart:', chartName);
    // Implementation for chart export
}
</script>

<?php include '../footer.php'; ?>
