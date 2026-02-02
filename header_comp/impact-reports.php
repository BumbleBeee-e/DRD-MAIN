<?php include '../header.php'; ?>

<link rel="stylesheet" href="analytics-styles.css">

<div class="analytics-page">
    <!-- Banner Section -->
    <div class="analytics-banner">
        <div class="banner-content">
            <h1 class="banner-title">🌍 SDG Impact Reports</h1>
            <p class="banner-subtitle">Comprehensive analysis of research impact on Sustainable Development Goals</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="analytics-content">
        <!-- Impact Overview -->
        <div class="impact-overview-card">
            <div class="card-header">
                <h2 class="card-title">📊 Overall Impact Summary</h2>
                <div class="card-period">Academic Year 2024-2025</div>
            </div>
            <div class="card-body">
                <div class="impact-stats-grid">
                    <div class="impact-stat">
                        <div class="stat-value">873</div>
                        <div class="stat-label">SDG-Aligned Research</div>
                        <div class="stat-change positive">+15.3%</div>
                    </div>
                    <div class="impact-stat">
                        <div class="stat-value">17</div>
                        <div class="stat-label">SDGs Addressed</div>
                        <div class="stat-change positive">100% Coverage</div>
                    </div>
                    <div class="impact-stat">
                        <div class="stat-value">42</div>
                        <div class="stat-label">High-Impact Publications</div>
                        <div class="stat-change positive">+8.7%</div>
                    </div>
                    <div class="impact-stat">
                        <div class="stat-value">156</div>
                        <div class="stat-label">Community Partnerships</div>
                        <div class="stat-change positive">+23.1%</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SDG Impact Breakdown -->
        <div class="sdg-impact-grid">
            <div class="sdg-impact-card">
                <div class="sdg-header">
                    <img src="../uploads/SDG/SDG 1 NO POVERTY.jpg" alt="SDG 1" class="sdg-icon">
                    <div class="sdg-info">
                        <h3>No Poverty</h3>
                        <div class="sdg-number">SDG 1</div>
                    </div>
                </div>
                <div class="impact-metrics">
                    <div class="metric">
                        <span class="metric-value">42</span>
                        <span class="metric-label">Research Projects</span>
                    </div>
                    <div class="metric">
                        <span class="metric-value">18</span>
                        <span class="metric-label">Publications</span>
                    </div>
                    <div class="metric">
                        <span class="metric-value">85%</span>
                        <span class="metric-label">Impact Score</span>
                    </div>
                </div>
                <div class="impact-progress">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 85%"></div>
                    </div>
                </div>
            </div>

            <div class="sdg-impact-card">
                <div class="sdg-header">
                    <img src="../uploads/SDG/SDG 2 ZERO HUNGER.jpg" alt="SDG 2" class="sdg-icon">
                    <div class="sdg-info">
                        <h3>Zero Hunger</h3>
                        <div class="sdg-number">SDG 2</div>
                    </div>
                </div>
                <div class="impact-metrics">
                    <div class="metric">
                        <span class="metric-value">38</span>
                        <span class="metric-label">Research Projects</span>
                    </div>
                    <div class="metric">
                        <span class="metric-value">22</span>
                        <span class="metric-label">Publications</span>
                    </div>
                    <div class="metric">
                        <span class="metric-value">92%</span>
                        <span class="metric-label">Impact Score</span>
                    </div>
                </div>
                <div class="impact-progress">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 92%"></div>
                    </div>
                </div>
            </div>

            <div class="sdg-impact-card">
                <div class="sdg-header">
                    <img src="../uploads/SDG/SDG 3 GOOD HEALTH AND WELL-BEING.jpg" alt="SDG 3" class="sdg-icon">
                    <div class="sdg-info">
                        <h3>Good Health</h3>
                        <div class="sdg-number">SDG 3</div>
                    </div>
                </div>
                <div class="impact-metrics">
                    <div class="metric">
                        <span class="metric-value">67</span>
                        <span class="metric-label">Research Projects</span>
                    </div>
                    <div class="metric">
                        <span class="metric-value">45</span>
                        <span class="metric-label">Publications</span>
                    </div>
                    <div class="metric">
                        <span class="metric-value">94%</span>
                        <span class="metric-label">Impact Score</span>
                    </div>
                </div>
                <div class="impact-progress">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: 94%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Impact Trends -->
        <div class="impact-trends-card">
            <div class="card-header">
                <h2 class="card-title">📈 Impact Trends</h2>
                <div class="trend-period">Last 12 Months</div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="impactTrendsChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.impact-overview-card {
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

.card-title {
    font-size: 20px;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

.card-period {
    font-size: 14px;
    color: #64748b;
    background: #f1f5f9;
    padding: 6px 12px;
    border-radius: 8px;
}

.impact-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.impact-stat {
    text-align: center;
    padding: 20px;
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    border-radius: 12px;
    border-left: 4px solid #10b981;
}

.stat-value {
    font-size: 32px;
    font-weight: 800;
    color: #1e293b;
    margin-bottom: 4px;
}

.stat-label {
    font-size: 14px;
    color: #64748b;
    margin-bottom: 8px;
}

.stat-change {
    font-size: 12px;
    font-weight: 600;
}

.stat-change.positive {
    color: #10b981;
}

.sdg-impact-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 24px;
}

.sdg-impact-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.sdg-impact-card:hover {
    transform: translateY(-2px);
}

.sdg-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 16px;
}

.sdg-icon {
    width: 48px;
    height: 48px;
    border-radius: 8px;
    object-fit: cover;
}

.sdg-info h3 {
    font-size: 16px;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 4px 0;
}

.sdg-number {
    font-size: 12px;
    color: #64748b;
    background: #f1f5f9;
    padding: 2px 8px;
    border-radius: 4px;
    display: inline-block;
}

.impact-metrics {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 16px;
}

.metric {
    text-align: center;
}

.metric-value {
    display: block;
    font-size: 18px;
    font-weight: 700;
    color: #10b981;
    margin-bottom: 4px;
}

.metric-label {
    font-size: 11px;
    color: #64748b;
}

.impact-progress {
    margin-top: 12px;
}

.progress-bar {
    height: 6px;
    background: #e2e8f0;
    border-radius: 3px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #10b981 0%, #059669 100%);
    border-radius: 3px;
    transition: width 0.3s ease;
}

.impact-trends-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.trend-period {
    font-size: 14px;
    color: #64748b;
    background: #f1f5f9;
    padding: 6px 12px;
    border-radius: 8px;
}

.chart-container {
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8fafc;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Create impact trends chart
const ctx = document.getElementById('impactTrendsChart');
if (ctx) {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'SDG Research Output',
                data: [45, 52, 48, 61, 58, 67, 72, 69, 75, 82, 78, 87],
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}
</script>

<?php include '../footer.php'; ?>
