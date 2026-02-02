<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📊 Funding Analytics - DRD</title>
    <link rel="icon" type="image/png" href="../uploads/LOGO/drd-logo.png">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="analytics-styles.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: linear-gradient(135deg, #052e16 0%, #14532d 25%, #166534 50%, #15803d 75%, #166534 100%);
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            margin: 0;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(34, 197, 94, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(21, 128, 61, 0.1) 0%, transparent 50%),
                        radial-gradient(circle at 40% 40%, rgba(34, 197, 94, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: 1;
        }
        
        .funding-analytics-container {
            max-width: 1400px;
            margin: 0 auto;
            background: linear-gradient(135deg, rgba(5, 46, 22, 0.95), rgba(20, 83, 45, 0.9));
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(34, 197, 94, 0.3);
            border: 1px solid rgba(34, 197, 94, 0.4);
            overflow: hidden;
            position: relative;
            z-index: 2;
        }
        
        .funding-analytics-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #22c55e, #16a34a, #15803d, #0f7a2a, #22c55e);
            animation: shimmer 3s ease-in-out infinite;
        }
        
        @keyframes shimmer {
            0%, 100% { opacity: 0.8; }
            50% { opacity: 1; }
        }
        
        .analytics-header {
            background: linear-gradient(135deg, #052e16 0%, #14532d 50%, #166534 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .analytics-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(34, 197, 94, 0.1) 0%, transparent 70%);
            animation: rotate 30s linear infinite;
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .analytics-header h1 {
            font-size: 36px;
            font-weight: 800;
            margin: 0 0 12px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }
        
        .analytics-header p {
            font-size: 18px;
            opacity: 0.9;
            margin: 0;
            position: relative;
            z-index: 1;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }
        
        .analytics-content {
            padding: 30px;
        }
        
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .chart-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .chart-card h3 {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
            margin: 0 0 20px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .chart-container {
            height: 300px;
            position: relative;
        }
        
        .insights-section {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .insights-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .insight-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(240, 253, 244, 0.9));
            backdrop-filter: blur(10px);
            border-radius: 8px;
            padding: 16px;
            text-align: center;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }
        
        .insight-card .icon {
            font-size: 24px;
            margin-bottom: 8px;
        }
        
        .insight-card .value {
            font-size: 20px;
            font-weight: 700;
            color: #22c55e;
            margin: 0 0 4px 0;
        }
        
        .insight-card .label {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.8);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .back-button {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
        }
        
        .back-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(34, 197, 94, 0.3);
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="funding-analytics-container">
        <div class="analytics-header">
            <h1>📊 Funding Analytics</h1>
            <p>Comprehensive analysis of research funding trends and patterns</p>
        </div>
        
        <div class="analytics-content">
            <button class="back-button" onclick="window.close()">
                ← Back to Overview
            </button>
            
            <div class="insights-section">
                <h3 style="margin: 0 0 20px 0; color: #1e293b;">📈 Key Insights</h3>
                <div class="insights-grid">
                    <div class="insight-card">
                        <div class="icon">🏆</div>
                        <p class="value">₱18.5M</p>
                        <p class="label">Top Source</p>
                    </div>
                    <div class="insight-card">
                        <div class="icon">📈</div>
                        <p class="value">+23%</p>
                        <p class="label">Growth Rate</p>
                    </div>
                    <div class="insight-card">
                        <div class="icon">🎯</div>
                        <p class="value">87%</p>
                        <p class="label">Success Rate</p>
                    </div>
                    <div class="insight-card">
                        <div class="icon">🔄</div>
                        <p class="value">127</p>
                        <p class="label">Active Projects</p>
                    </div>
                </div>
            </div>
            
            <div class="charts-grid">
                <div class="chart-card">
                    <h3>💰 Funding Distribution</h3>
                    <div class="chart-container">
                        <canvas id="fundingDistributionChart"></canvas>
                    </div>
                </div>
                
                <div class="chart-card">
                    <h3>📅 Monthly Trends</h3>
                    <div class="chart-container">
                        <canvas id="monthlyTrendsChart"></canvas>
                    </div>
                </div>
                
                <div class="chart-card">
                    <h3>🎯 Success Rate by Source</h3>
                    <div class="chart-container">
                        <canvas id="successRateChart"></canvas>
                    </div>
                </div>
                
                <div class="chart-card">
                    <h3>📊 Project Categories</h3>
                    <div class="chart-container">
                        <canvas id="categoriesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Funding Distribution Chart
        const fundingCtx = document.getElementById('fundingDistributionChart').getContext('2d');
        new Chart(fundingCtx, {
            type: 'doughnut',
            data: {
                labels: ['DOST Grants', 'University Fund', 'Private Sector', 'International'],
                datasets: [{
                    data: [18.5, 12.3, 8.7, 5.7],
                    backgroundColor: ['#22c55e', '#16a34a', '#15803d', '#0f7a2a'],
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
        
        // Monthly Trends Chart
        const trendsCtx = document.getElementById('monthlyTrendsChart').getContext('2d');
        new Chart(trendsCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Funding (Million ₱)',
                    data: [3.2, 4.1, 5.8, 7.2, 8.5, 9.3],
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        
        // Success Rate Chart
        const successCtx = document.getElementById('successRateChart').getContext('2d');
        new Chart(successCtx, {
            type: 'bar',
            data: {
                labels: ['DOST', 'University', 'Private', 'International'],
                datasets: [{
                    label: 'Success Rate (%)',
                    data: [92, 85, 78, 88],
                    backgroundColor: ['#22c55e', '#16a34a', '#15803d', '#0f7a2a']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
        
        // Categories Chart
        const categoriesCtx = document.getElementById('categoriesChart').getContext('2d');
        new Chart(categoriesCtx, {
            type: 'polarArea',
            data: {
                labels: ['Agriculture', 'Technology', 'Health', 'Environment', 'Education'],
                datasets: [{
                    data: [35, 28, 20, 12, 5],
                    backgroundColor: [
                        'rgba(245, 158, 11, 0.8)',
                        'rgba(217, 119, 6, 0.8)',
                        'rgba(180, 83, 9, 0.8)',
                        'rgba(146, 64, 14, 0.8)',
                        'rgba(120, 53, 15, 0.8)'
                    ]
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
    </script>
</body>
</html>
