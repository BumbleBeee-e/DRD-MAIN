<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>💰 Funding Database - DRD</title>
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
        
        .funding-database-container {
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
        
        .funding-database-container::before {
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
        
        .funding-header {
            background: linear-gradient(135deg, #052e16 0%, #14532d 50%, #166534 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .funding-header::before {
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
        
        .funding-header h1 {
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
        
        .funding-header p {
            font-size: 18px;
            opacity: 0.9;
            margin: 0;
            position: relative;
            z-index: 1;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }
        
        .funding-header p {
            font-size: 16px;
            opacity: 0.9;
            margin: 0;
        }
        
        .funding-content {
            padding: 30px;
        }
        
        .funding-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .funding-stat-card {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(251, 191, 36, 0.3);
            transition: all 0.3s ease;
        }
        
        .funding-stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(251, 191, 36, 0.4);
        }
        
        .funding-stat-card h3 {
            font-size: 14px;
            opacity: 0.9;
            margin: 0 0 8px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .funding-stat-card .value {
            font-size: 28px;
            font-weight: 700;
            margin: 0;
        }
        
        .funding-table-section {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .funding-table-section h2 {
            font-size: 20px;
            font-weight: 600;
            color: #1e293b;
            margin: 0 0 20px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .funding-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .funding-table th {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border: none;
        }
        
        .funding-table td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .funding-table tr:hover {
            background: #fef3c7;
        }
        
        .back-button {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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
            box-shadow: 0 8px 25px rgba(251, 191, 36, 0.3);
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="funding-database-container">
        <div class="funding-header">
            <h1>💰 Funding Database</h1>
            <p>Comprehensive database of all research funding sources and allocations</p>
        </div>
        
        <div class="funding-content">
            <button class="back-button" onclick="window.close()">
                ← Back to Overview
            </button>
            
            <div class="funding-stats-grid">
                <div class="funding-stat-card">
                    <h3>Total Funding</h3>
                    <p class="value">₱45.2M</p>
                </div>
                <div class="funding-stat-card">
                    <h3>Active Projects</h3>
                    <p class="value">127</p>
                </div>
                <div class="funding-stat-card">
                    <h3>Funding Sources</h3>
                    <p class="value">4</p>
                </div>
                <div class="funding-stat-card">
                    <h3>Success Rate</h3>
                    <p class="value">87%</p>
                </div>
            </div>
            
            <div class="funding-table-section">
                <h2>📊 Funding Breakdown</h2>
                <table class="funding-table">
                    <thead>
                        <tr>
                            <th>Funding Source</th>
                            <th>Amount</th>
                            <th>Projects</th>
                            <th>Percentage</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>🏛️ DOST Grants</td>
                            <td>₱18.5M</td>
                            <td>45</td>
                            <td>41%</td>
                            <td><span style="color: #10b981;">✅ Active</span></td>
                        </tr>
                        <tr>
                            <td>🎓 University Research Fund</td>
                            <td>₱12.3M</td>
                            <td>38</td>
                            <td>27%</td>
                            <td><span style="color: #10b981;">✅ Active</span></td>
                        </tr>
                        <tr>
                            <td>🏢 Private Sector</td>
                            <td>₱8.7M</td>
                            <td>28</td>
                            <td>19%</td>
                            <td><span style="color: #10b981;">✅ Active</span></td>
                        </tr>
                        <tr>
                            <td>🌍 International Grants</td>
                            <td>₱5.7M</td>
                            <td>16</td>
                            <td>13%</td>
                            <td><span style="color: #10b981;">✅ Active</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
