<?php include '../header.php'; ?>

<link rel="stylesheet" href="analytics-styles.css">

<div class="analytics-page">
    <!-- Banner Section -->
    <div class="analytics-banner">
        <div class="banner-content">
            <h1 class="banner-title">📊 Completion Analytics</h1>
            <p class="banner-subtitle">Advanced analytics and insights for completed research projects</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="analytics-content">
        <!-- Analytics Overview -->
        <div class="analytics-overview-card">
            <div class="card-header">
                <h2 class="card-title">📈 Completion Analytics Overview</h2>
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
                        <div class="analytics-icon">✅</div>
                        <div class="analytics-info">
                            <div class="analytics-value">892</div>
                            <div class="analytics-label">Total Completed</div>
                            <div class="analytics-trend positive">+23.5%</div>
                        </div>
                    </div>
                    <div class="analytics-card">
                        <div class="analytics-icon">📊</div>
                        <div class="analytics-info">
                            <div class="analytics-value">71.5%</div>
                            <div class="analytics-label">Success Rate</div>
                            <div class="analytics-trend positive">+5.2%</div>
                        </div>
                    </div>
                    <div class="analytics-card">
                        <div class="analytics-icon">🏆</div>
                        <div class="analytics-info">
                            <div class="analytics-value">42</div>
                            <div class="analytics-label">Award Winning</div>
                            <div class="analytics-trend positive">+18.7%</div>
                        </div>
                    </div>
                    <div class="analytics-card">
                        <div class="analytics-icon">📈</div>
                        <div class="analytics-info">
                            <div class="analytics-value">156</div>
                            <div class="analytics-label">This Year</div>
                            <div class="analytics-trend positive">+42.1%</div>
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
                        <h3>Completion Trends</h3>
                        <div class="chart-actions">
                            <button class="chart-action-btn" onclick="exportChart('completionTrends')">
                                📥 Export
                            </button>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="completionTrendsChart" width="400" height="300"></canvas>
                    </div>
                </div>
                <div class="chart-card">
                    <div class="chart-header">
                        <h3>Success Rate by SDG</h3>
                        <div class="chart-actions">
                            <button class="chart-action-btn" onclick="exportChart('successRateBySDG')">
                                📥 Export
                            </button>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="successRateBySDGChart" width="400" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Analytics -->
        <div class="detailed-analytics">
            <div class="analytics-tabs">
                <button class="tab-btn active" onclick="switchTab('performance')">Performance Metrics</button>
                <button class="tab-btn" onclick="switchTab('timeline')">Timeline Analysis</button>
                <button class="tab-btn" onclick="switchTab('comparison')">Comparative Analysis</button>
                <button class="tab-btn" onclick="switchTab('predictions')">Predictions</button>
            </div>
            
            <div class="tab-content" id="performance-tab">
                <div class="performance-grid">
                    <div class="performance-card">
                        <h4>Completion Performance by Department</h4>
                        <div class="performance-list">
                            <div class="performance-item">
                                <span class="dept-label">Agriculture</span>
                                <span class="dept-value">89.2%</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 89.2%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="dept-label">Engineering</span>
                                <span class="dept-value">76.8%</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 76.8%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="dept-label">Health Sciences</span>
                                <span class="dept-value">82.4%</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 82.4%"></div>
                                </div>
                            </div>
                            <div class="performance-item">
                                <span class="dept-label">Environmental Science</span>
                                <span class="dept-value">71.3%</span>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: 71.3%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="performance-card">
                        <h4>Time to Completion Analysis</h4>
                        <div class="time-analysis-chart">
                            <canvas id="timeToCompletionChart" width="400" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-content" id="timeline-tab" style="display: none;">
                <div class="timeline-analytics">
                    <div class="timeline-card">
                        <h4>Monthly Completion Trends</h4>
                        <canvas id="monthlyTrendsChart" width="800" height="300"></canvas>
                    </div>
                </div>
            </div>

            <div class="tab-content" id="comparison-tab" style="display: none;">
                <div class="comparison-analytics">
                    <div class="comparison-card">
                        <h4>Year-over-Year Comparison</h4>
                        <canvas id="yearComparisonChart" width="800" height="300"></canvas>
                    </div>
                </div>
            </div>

            <div class="tab-content" id="predictions-tab" style="display: none;">
                <div class="predictions-analytics">
                    <div class="prediction-card">
                        <h4>Completion Predictions</h4>
                        <canvas id="predictionsChart" width="800" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Key Insights -->
        <div class="insights-section">
            <h2 class="section-title">💡 Key Insights</h2>
            <div class="insights-grid">
                <div class="insight-card">
                    <div class="insight-icon">📈</div>
                    <div class="insight-content">
                        <h4>Completion Rate Improvement</h4>
                        <p>Research completion rate has improved by 23.5% over the past year, indicating better project management and resource allocation.</p>
                        <div class="insight-metric">+23.5% YoY Growth</div>
                    </div>
                </div>
                <div class="insight-card">
                    <div class="insight-icon">🏆</div>
                    <div class="insight-content">
                        <h4>Award Recognition Increase</h4>
                        <p>Award-winning projects have increased by 42.1%, showing enhanced research quality and impact.</p>
                        <div class="insight-metric">42 Award-Winning Projects</div>
                    </div>
                </div>
                <div class="insight-card">
                    <div class="insight-icon">⚡</div>
                    <div class="insight-content">
                        <h4>Faster Completion Times</h4>
                        <p>Average time to completion has reduced by 18%, improving research efficiency and output.</p>
                        <div class="insight-metric">-18% Time Reduction</div>
                    </div>
                </div>
                <div class="insight-card">
                    <div class="insight-icon">🌍</div>
                    <div class="insight-content">
                        <h4>SDG Alignment Success</h4>
                        <p>Projects with strong SDG alignment show 35% higher completion rates and greater impact.</p>
                        <div class="insight-metric">35% Higher Success Rate</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.analytics-content {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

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

.dept-label {
    flex: 1;
    font-size: 13px;
    color: #64748b;
}

.dept-value {
    font-size: 13px;
    font-weight: 600;
    color: #10b981;
    min-width: 50px;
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

.time-analysis-chart {
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.insights-section {
    margin-top: 40px;
}

.section-title {
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 24px;
    text-align: center;
}

.insights-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.insight-card {
    background: white;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    display: flex;
    gap: 16px;
    align-items: flex-start;
}

.insight-icon {
    font-size: 32px;
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(16, 185, 129, 0.1);
    border-radius: 12px;
    flex-shrink: 0;
}

.insight-content h4 {
    font-size: 16px;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 8px 0;
}

.insight-content p {
    font-size: 13px;
    color: #64748b;
    margin: 0 0 12px 0;
    line-height: 1.6;
}

.insight-metric {
    font-size: 14px;
    font-weight: 600;
    color: #10b981;
    background: rgba(16, 185, 129, 0.1);
    padding: 4px 8px;
    border-radius: 4px;
    display: inline-block;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Completion Trends Chart
const completionTrendsCtx = document.getElementById('completionTrendsChart');
if (completionTrendsCtx) {
    new Chart(completionTrendsCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Completed Projects',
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

// Success Rate by SDG Chart
const successRateCtx = document.getElementById('successRateBySDGChart');
if (successRateCtx) {
    new Chart(successRateCtx, {
        type: 'bar',
        data: {
            labels: ['SDG 1', 'SDG 2', 'SDG 3', 'SDG 4', 'SDG 5', 'SDG 6', 'SDG 7', 'SDG 8'],
            datasets: [{
                label: 'Success Rate (%)',
                data: [85, 92, 94, 78, 88, 76, 82, 79],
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

// Time to Completion Chart
const timeCompletionCtx = document.getElementById('timeToCompletionChart');
if (timeCompletionCtx) {
    new Chart(timeCompletionCtx, {
        type: 'doughnut',
        data: {
            labels: ['< 6 months', '6-12 months', '1-2 years', '> 2 years'],
            datasets: [{
                data: [25, 45, 20, 10],
                backgroundColor: ['#10b981', '#059669', '#047857', '#065f46']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

function switchTab(tabName) {
    // Hide all tab contents
    document.querySelectorAll('.tab-content').forEach(tab => tab.style.display = 'none');
    
    // Remove active class from all tabs
    document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
    
    // Show selected tab content
    document.getElementById(tabName + '-tab').style.display = 'block';
    
    // Add active class to clicked tab
    event.target.classList.add('active');
    
    console.log('Switched to tab:', tabName);
}

function exportChart(chartName) {
    console.log('Exporting chart:', chartName);
    // Implementation for chart export
}
</script>

<?php include '../footer.php'; ?>
