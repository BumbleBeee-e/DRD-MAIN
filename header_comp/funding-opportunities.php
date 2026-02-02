<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🔍 Funding Opportunities - DRD</title>
    <link rel="icon" type="image/png" href="../uploads/LOGO/drd-logo.png">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="analytics-styles.css">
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
        
        .opportunities-container {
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
        
        .opportunities-container::before {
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
        
        .opportunities-header {
            background: linear-gradient(135deg, #052e16 0%, #14532d 50%, #166534 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .opportunities-header::before {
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
        
        .opportunities-header h1 {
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
        
        .opportunities-header p {
            font-size: 18px;
            opacity: 0.9;
            margin: 0;
            position: relative;
            z-index: 1;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }
        
        .opportunities-content {
            padding: 40px;
        }
        
        .filter-section {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(240, 253, 244, 0.9));
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            margin-bottom: 30px;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }
        
        .filter-section h3 {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 20px 0;
            display: flex;
            align-items: center;
            gap: 12px;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }
        
        .filter-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(21, 128, 61, 0.3));
            border: 1px solid rgba(34, 197, 94, 0.4);
            color: #ffffff;
            padding: 12px 20px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(5px);
            position: relative;
            overflow: hidden;
        }
        
        .filter-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .filter-btn:hover::before {
            left: 100%;
        }
        
        .filter-btn:hover, .filter-btn.active {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-color: #22c55e;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(34, 197, 94, 0.4);
        }
        
        .opportunities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
            gap: 30px;
        }
        
        .opportunity-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95), rgba(240, 253, 244, 0.9));
            backdrop-filter: blur(15px);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(34, 197, 94, 0.3);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }
        
        .opportunity-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #22c55e, #16a34a, #15803d, #0f7a2a);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .opportunity-card:hover::before {
            opacity: 1;
        }
        
        .opportunity-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25);
            border-color: rgba(34, 197, 94, 0.5);
        }
        
        .opportunity-header {
            padding: 24px;
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(21, 128, 61, 0.15));
            border-bottom: 1px solid rgba(34, 197, 94, 0.2);
        }
        
        .opportunity-header h3 {
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
            margin: 0 0 8px 0;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }
        
        .opportunity-meta {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }
        
        .opportunity-tag {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.3), rgba(21, 128, 61, 0.4));
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            border: 1px solid rgba(34, 197, 94, 0.4);
        }
        
        .opportunity-body {
            padding: 24px;
        }
        
        .opportunity-description {
            color: rgba(255, 255, 255, 0.9);
            font-size: 15px;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        
        .opportunity-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }
        
        .detail-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .detail-icon {
            font-size: 16px;
            color: #22c55e;
        }
        
        .detail-text {
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
        }
        
        .opportunity-footer {
            padding: 20px 24px;
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.05), rgba(21, 128, 61, 0.1));
            border-top: 1px solid rgba(34, 197, 94, 0.2);
        }
        
        .opportunity-actions {
            display: flex;
            gap: 12px;
        }
        
        .btn-apply {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            flex: 1;
            position: relative;
            overflow: hidden;
        }
        
        .btn-apply::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .btn-apply:hover::before {
            left: 100%;
        }
        
        .btn-apply:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(34, 197, 94, 0.4);
        }
        
        .btn-details {
            background: transparent;
            color: #22c55e;
            border: 2px solid #22c55e;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .btn-details:hover {
            background: #22c55e;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(34, 197, 94, 0.4);
        }
        
        .opportunity-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(34, 197, 94, 0.3);
            border-color: #22c55e;
        }
        
        .opportunity-header {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: white;
            padding: 15px 20px;
        }
        
        .opportunity-title {
            font-size: 18px;
            font-weight: 600;
            margin: 0 0 5px 0;
        }
        
        .opportunity-source {
            font-size: 14px;
            opacity: 0.9;
            margin: 0;
        }
        
        .opportunity-body {
            padding: 20px;
        }
        
        .opportunity-amount {
            font-size: 24px;
            font-weight: 700;
            color: #22c55e;
            margin: 0 0 15px 0;
        }
        
        .opportunity-details {
            margin-bottom: 15px;
        }
        
        .opportunity-details p {
            margin: 5px 0;
            font-size: 14px;
            color: #64748b;
        }
        
        .opportunity-details strong {
            color: #1e293b;
        }
        
        .opportunity-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }
        
        .opportunity-tag {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.3), rgba(21, 128, 61, 0.4));
            color: #ffffff;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            border: 1px solid rgba(34, 197, 94, 0.4);
        }
        
        .opportunity-deadline {
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(21, 128, 61, 0.3));
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 14px;
            color: #ffffff;
            text-align: center;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }
        
        .apply-btn {
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .apply-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(34, 197, 94, 0.3);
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
        
        .urgent-badge {
            background: #ef4444;
            color: white;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: 600;
            margin-left: 8px;
        }
    </style>
</head>
<body>
    <?php include '../header.php'; ?>
    
    <div class="opportunities-container">
        <div class="opportunities-header">
            <h1>🔍 Funding Opportunities</h1>
            <p>Discover and apply for available research funding opportunities</p>
        </div>
        
        <div class="opportunities-content">
            <button class="back-button" onclick="window.close()">
                ← Back to Overview
            </button>
            
            <div class="filter-section">
                <h3>🎯 Filter Opportunities</h3>
                <div class="filter-buttons">
                    <button class="filter-btn active">All</button>
                    <button class="filter-btn">DOST</button>
                    <button class="filter-btn">University</button>
                    <button class="filter-btn">Private</button>
                    <button class="filter-btn">International</button>
                    <button class="filter-btn">Agriculture</button>
                    <button class="filter-btn">Technology</button>
                    <button class="filter-btn">Health</button>
                </div>
            </div>
            
            <div class="opportunities-grid">
                <div class="opportunity-card">
                    <div class="opportunity-header">
                        <h3 class="opportunity-title">Innovative Agricultural Solutions</h3>
                        <p class="opportunity-source">🏛️ DOST Grants</p>
                    </div>
                    <div class="opportunity-body">
                        <p class="opportunity-amount">₱5.0M</p>
                        <div class="opportunity-details">
                            <p><strong>Duration:</strong> 24 months</p>
                            <p><strong>Eligibility:</strong> Research institutions, universities</p>
                            <p><strong>Focus:</strong> Sustainable agriculture, food security</p>
                        </div>
                        <div class="opportunity-tags">
                            <span class="opportunity-tag">Agriculture</span>
                            <span class="opportunity-tag">Sustainability</span>
                            <span class="opportunity-tag">Innovation</span>
                        </div>
                        <div class="opportunity-deadline">
                            ⏰ <strong>Deadline:</strong> March 15, 2025
                        </div>
                        <button class="apply-btn" onclick="alert('Application form would open here')">
                            Apply Now
                        </button>
                    </div>
                </div>
                
                <div class="opportunity-card">
                    <div class="opportunity-header">
                        <h3 class="opportunity-title">AI and Machine Learning Research</h3>
                        <p class="opportunity-source">🏢 Private Sector</p>
                    </div>
                    <div class="opportunity-body">
                        <p class="opportunity-amount">₱3.5M</p>
                        <div class="opportunity-details">
                            <p><strong>Duration:</strong> 18 months</p>
                            <p><strong>Eligibility:</strong> Tech companies, research labs</p>
                            <p><strong>Focus:</strong> AI applications, machine learning</p>
                        </div>
                        <div class="opportunity-tags">
                            <span class="opportunity-tag">Technology</span>
                            <span class="opportunity-tag">AI</span>
                            <span class="opportunity-tag">Innovation</span>
                        </div>
                        <div class="opportunity-deadline">
                            ⏰ <strong>Deadline:</strong> February 28, 2025 <span class="urgent-badge">URGENT</span>
                        </div>
                        <button class="apply-btn" onclick="alert('Application form would open here')">
                            Apply Now
                        </button>
                    </div>
                </div>
                
                <div class="opportunity-card">
                    <div class="opportunity-header">
                        <h3 class="opportunity-title">Healthcare Innovation Grant</h3>
                        <p class="opportunity-source">🌍 International Grants</p>
                    </div>
                    <div class="opportunity-body">
                        <p class="opportunity-amount">₱4.2M</p>
                        <div class="opportunity-details">
                            <p><strong>Duration:</strong> 30 months</p>
                            <p><strong>Eligibility:</strong> Medical institutions, universities</p>
                            <p><strong>Focus:</strong> Healthcare technology, medical research</p>
                        </div>
                        <div class="opportunity-tags">
                            <span class="opportunity-tag">Health</span>
                            <span class="opportunity-tag">Medical</span>
                            <span class="opportunity-tag">Technology</span>
                        </div>
                        <div class="opportunity-deadline">
                            ⏰ <strong>Deadline:</strong> April 10, 2025
                        </div>
                        <button class="apply-btn" onclick="alert('Application form would open here')">
                            Apply Now
                        </button>
                    </div>
                </div>
                
                <div class="opportunity-card">
                    <div class="opportunity-header">
                        <h3 class="opportunity-title">Climate Change Research</h3>
                        <p class="opportunity-source">🎓 University Research Fund</p>
                    </div>
                    <div class="opportunity-body">
                        <p class="opportunity-amount">₱2.8M</p>
                        <div class="opportunity-details">
                            <p><strong>Duration:</strong> 24 months</p>
                            <p><strong>Eligibility:</strong> Faculty members, researchers</p>
                            <p><strong>Focus:</strong> Climate adaptation, environmental studies</p>
                        </div>
                        <div class="opportunity-tags">
                            <span class="opportunity-tag">Environment</span>
                            <span class="opportunity-tag">Climate</span>
                            <span class="opportunity-tag">Research</span>
                        </div>
                        <div class="opportunity-deadline">
                            ⏰ <strong>Deadline:</strong> March 30, 2025
                        </div>
                        <button class="apply-btn" onclick="alert('Application form would open here')">
                            Apply Now
                        </button>
                    </div>
                </div>
                
                <div class="opportunity-card">
                    <div class="opportunity-header">
                        <h3 class="opportunity-title">Educational Technology Enhancement</h3>
                        <p class="opportunity-source">🏛️ DOST Grants</p>
                    </div>
                    <div class="opportunity-body">
                        <p class="opportunity-amount">₱1.5M</p>
                        <div class="opportunity-details">
                            <p><strong>Duration:</strong> 12 months</p>
                            <p><strong>Eligibility:</strong> Educational institutions</p>
                            <p><strong>Focus:</strong> EdTech, digital learning solutions</p>
                        </div>
                        <div class="opportunity-tags">
                            <span class="opportunity-tag">Education</span>
                            <span class="opportunity-tag">Technology</span>
                            <span class="opportunity-tag">Innovation</span>
                        </div>
                        <div class="opportunity-deadline">
                            ⏰ <strong>Deadline:</strong> March 25, 2025
                        </div>
                        <button class="apply-btn" onclick="alert('Application form would open here')">
                            Apply Now
                        </button>
                    </div>
                </div>
                
                <div class="opportunity-card">
                    <div class="opportunity-header">
                        <h3 class="opportunity-title">Renewable Energy Solutions</h3>
                        <p class="opportunity-source">🌍 International Grants</p>
                    </div>
                    <div class="opportunity-body">
                        <p class="opportunity-amount">₱6.0M</p>
                        <div class="opportunity-details">
                            <p><strong>Duration:</strong> 36 months</p>
                            <p><strong>Eligibility:</strong> Research institutions, NGOs</p>
                            <p><strong>Focus:</strong> Renewable energy, sustainability</p>
                        </div>
                        <div class="opportunity-tags">
                            <span class="opportunity-tag">Energy</span>
                            <span class="opportunity-tag">Renewable</span>
                            <span class="opportunity-tag">Sustainability</span>
                        </div>
                        <div class="opportunity-deadline">
                            ⏰ <strong>Deadline:</strong> April 20, 2025
                        </div>
                        <button class="apply-btn" onclick="alert('Application form would open here')">
                            Apply Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
