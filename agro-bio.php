<?php
require_once 'header.php';
require_once 'functions.php';

// Get all facilities for agro-biosystem
$facilities = getFacilities();

// Set banner data
$banner_title = 'Agro-Biosystem Management';
$banner_description = 'Advanced agricultural and biological research facilities management system featuring state-of-the-art technology, real-time monitoring, and comprehensive analytics for sustainable development and innovation excellence.';
$banner_stats = [
    ['number' => count($facilities), 'label' => 'Total Facilities', 'icon' => '🏛️'],
    ['number' => '85%', 'label' => 'Active Rate', 'icon' => '✅'],
    ['number' => '12', 'label' => 'New Facilities', 'icon' => '🆕'],
    ['number' => '100%', 'label' => 'Quality Standard', 'icon' => '🏆']
];
?>

<!-- Professional Admin Banner Design -->
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    line-height: 1.6;
    color: #1a1a1a;
    background: linear-gradient(135deg, #f8fafb 0%, #f1f5f9 50%, #e2e8f0 100%);
    overflow-x: hidden;
}

/* Professional Banner Styles */
.agro-bio-header {
    background: linear-gradient(135deg, #0f7a2a 0%, #0b3b18 50%, #064e3b 100%);
    color: white;
    padding: 60px 40px;
    margin: -20px -20px 60px -20px;
    border-radius: 0 0 24px 24px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(15, 122, 42, 0.3);
}

.agro-bio-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('uploads/WEB-BG/BG4.jpg') center/cover no-repeat;
    opacity: 0.1;
    z-index: 1;
}

.agro-bio-header::after {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle at 30% 20%, rgba(34, 197, 94, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 70% 80%, rgba(21, 128, 61, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 40% 60%, rgba(15, 122, 42, 0.05) 0%, transparent 50%);
    animation: floatAnimation 20s ease-in-out infinite;
    z-index: 2;
}

@keyframes floatAnimation {
    0%, 100% { transform: translate(0, 0) rotate(0deg); }
    33% { transform: translate(-20px, -10px) rotate(1deg); }
    66% { transform: translate(20px, 10px) rotate(-1deg); }
}

.agro-bio-header h1 {
    margin: 0 0 20px 0;
    font-size: 48px;
    font-weight: 800;
    text-align: center;
    position: relative;
    z-index: 3;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 50%, #dcfce7 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.agro-bio-header p {
    margin: 0 auto 40px auto;
    font-size: 18px;
    line-height: 1.8;
    text-align: center;
    opacity: 0.95;
    max-width: 800px;
    position: relative;
    z-index: 3;
    text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.stats-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 24px;
    margin-top: 40px;
    position: relative;
    z-index: 3;
}

.stat-item {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: 16px;
    padding: 30px 20px;
    text-align: center;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    overflow: hidden;
}

.stat-item::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
    border-radius: 16px;
    z-index: 1;
}

.stat-item:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(15, 122, 42, 0.3);
    border-color: rgba(255, 255, 255, 0.5);
}

.stat-icon {
    font-size: 32px;
    margin-bottom: 12px;
    display: block;
    filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.2));
}

.stat-number {
    font-size: 36px;
    font-weight: 800;
    color: #90EE90;
    margin-bottom: 8px;
    text-shadow: 0 2px 10px rgba(144, 238, 144, 0.3);
}

.stat-label {
    font-size: 16px;
    font-weight: 600;
    opacity: 0.95;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    position: relative;
    z-index: 2;
}

/* Professional Container Styles */
.container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 20px 60px 20px;
    position: relative;
}

.page-content {
    margin-top: 20px;
}

/* Professional Quick Actions Section */
.quick-actions {
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 50%, #f1f5f9 100%);
    border-radius: 24px;
    padding: 40px;
    margin-bottom: 50px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(15, 122, 42, 0.1);
    position: relative;
    overflow: hidden;
}

.quick-actions::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #0f7a2a, #22c55e, #0f7a2a);
}

.quick-actions h2 {
    color: #0f7a2a;
    font-size: 32px;
    font-weight: 800;
    margin-bottom: 30px;
    text-align: center;
    position: relative;
}

.quick-actions h2::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #0f7a2a, #22c55e);
    border-radius: 2px;
}

.action-buttons {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 20px;
}

.action-btn {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    border: none;
    padding: 18px 24px;
    border-radius: 16px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    position: relative;
    overflow: hidden;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.action-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.6s ease;
}

.action-btn:hover::before {
    left: 100%;
}

.action-btn:hover {
    transform: translateY(-4px) scale(1.05);
    box-shadow: 0 15px 35px rgba(15, 122, 42, 0.4);
}

.action-btn.secondary {
    background: linear-gradient(135deg, #64748b, #475569);
}

.action-btn.secondary:hover {
    box-shadow: 0 15px 35px rgba(100, 116, 139, 0.3);
}

.btn-icon {
    font-size: 16px;
    font-weight: 600;
    display: inline-block;
    width: 20px;
    text-align: center;
}

/* Statistics Dashboard Styles */
.stats-dashboard {
    background: white;
    border-radius: 24px;
    padding: 40px;
    margin-bottom: 50px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(15, 122, 42, 0.1);
    position: relative;
    overflow: hidden;
}

.stats-dashboard::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #0f7a2a, #22c55e, #0f7a2a);
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 24px;
    margin-bottom: 30px;
}

.stat-card {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border-radius: 16px;
    padding: 25px;
    text-align: center;
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
    position: relative;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.stat-card-icon {
    font-size: 28px;
    margin-bottom: 12px;
    display: block;
    filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.2));
}

.stat-card-value {
    font-size: 32px;
    font-weight: 800;
    color: #0f7a2a;
    margin-bottom: 8px;
    text-shadow: 0 2px 10px rgba(15, 122, 42, 0.3);
}

.stat-card-label {
    font-size: 16px;
    font-weight: 600;
    color: #475569;
    margin-top: 5px;
}

/* Filter Section Styles */
.filter-section {
    background: white;
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    border: 1px solid rgba(15, 122, 42, 0.1);
    position: relative;
    overflow: hidden;
}

.filter-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e2e8f0;
}

.filter-title {
    font-size: 20px;
    font-weight: 700;
    color: #1e293b;
}

.filter-controls {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.filter-label {
    font-size: 14px;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 5px;
}

.filter-select {
    padding: 10px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
    background: white;
    min-width: 150px;
}

/* Search Section Styles */
.search-section {
    background: linear-gradient(135deg, #ffffff, #f8fafc);
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.search-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.search-title {
    font-size: 20px;
    font-weight: 700;
    color: #1e293b;
}

.search-controls {
    display: flex;
    gap: 12px;
    align-items: center;
}

.search-input {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
    background: white;
    transition: all 0.3s ease;
}

.search-input:focus {
    outline: none;
    border-color: #0f7a2a;
    box-shadow: 0 0 0 3px rgba(15, 22, 42, 0.2);
}

.search-btn {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    border: none;
    padding: 12px 16px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.search-btn:hover {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.search-btn:hover {
    transform: translateY(-1px);
}

/* Enhanced Facility Card Styles */
.facility-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    border: 1px solid rgba(15, 122, 42, 0.1);
}

.facility-card:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 20px 50px rgba(15, 122, 42, 0.25);
    border-color: rgba(15, 122, 42, 0.3);
}

.facility-image {
    width: 100%;
    height: 240px;
    overflow: hidden;
    position: relative;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
}

.facility-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.facility-card:hover .facility-image img {
    transform: scale(1.1);
}

.placeholder-image {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 64px;
    background: linear-gradient(135deg, #f0fdf4, #dcfce7);
    color: #0f7a2a;
}

.facility-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(15, 122, 42, 0.95);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    z-index: 2;
}

.facility-content {
    padding: 30px;
    position: relative;
    z-index: 2;
}

.facility-content h3 {
    margin: 0 0 16px 0;
    font-size: 22px;
    font-weight: 700;
    color: #1e293b;
    line-height: 1.3;
}

.facility-content p {
    margin: 0 0 20px 0;
    color: #64748b;
    line-height: 1.7;
    font-size: 15px;
}

.facility-meta {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}

.status {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.status.active {
    background: linear-gradient(135deg, #dcfce7, #bbf7d0);
    color: #166534;
}

.status.inactive {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #dc2626;
}

.capacity {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    color: #475569;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.facility-actions {
    display: flex;
    gap: 12px;
}

.facility-btn {
    flex: 1;
    padding: 12px 20px;
    border: none;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.facility-btn.primary {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    box-shadow: 0 4px 12px rgba(15, 122, 42, 0.3);
}

.facility-btn.secondary {
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    color: #475569;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.facility-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

/* Quick Actions Navigation Bar Styles */
.quick-actions-nav {
    background: #FFFFFF;
    border-bottom: 1px solid #ddd;
    position: relative;
    z-index: 2090;
    margin: -20px 0 30px 0;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.quick-actions-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 15px;
}

.quick-actions-list {
    list-style: none;
    display: flex;
    margin: 0;
    padding: 0;
    flex-wrap: nowrap;
    overflow-x: auto;
}

.quick-actions-list li {
    border-right: 1px solid #ddd;
    flex-shrink: 0;
}

.quick-actions-list li:last-child {
    border-right: none;
}

.quick-action-link {
    display: block;
    padding: 8px 12px;
    color: #333;
    text-decoration: none;
    transition: background-color 0.2s ease;
    font-size: 12px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

.quick-action-link:hover {
    background: #F0F8F0;
    color: #006400;
}

.action-icon {
    font-size: 14px;
    font-weight: 600;
    color: #0f7a2a;
}

/* Responsive Design */
@media (max-width: 768px) {
    .quick-actions-list {
        flex-direction: column;
    }
    
    .quick-actions-list li {
        border-right: none;
        border-bottom: 1px solid #ddd;
    }
    
    .agro-bio-header {
        padding: 40px 20px;
    }
    
    .agro-bio-header h1 {
        font-size: 36px;
    }
    
    .agro-bio-header p {
        font-size: 16px;
    }
    
    .stats-overview {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
    }
    
    .facilities-grid {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        grid-template-columns: 1fr;
    }
    
    .featured-stats {
        flex-direction: column;
        gap: 20px;
    }
    
    .featured-stat {
        min-width: auto;
    }
    
    .facilities-section h2 {
        font-size: 28px;
    }
    
    .quick-actions h2 {
        font-size: 24px;
    }
    
    .search-section {
        padding: 20px;
    }
    
    .search-controls {
        flex-direction: column;
        gap: 10px;
    }
    
    .search-input {
        width: 100%;
    }
    
    .search-controls {
        flex-direction: column;
    }
    
    .search-btn {
        width: 100%;
    }
    
    .filter-controls {
        flex-direction: column;
        gap: 10px;
    }
    
    .filter-select {
        width: 100%;
    }
}

/* Professional Featured Carousel */
.featured-carousel {
    background: white;
    border-radius: 24px;
    padding: 40px;
    margin-bottom: 50px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(15, 122, 42, 0.1);
    position: relative;
    overflow: hidden;
}

.featured-carousel::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #0f7a2a, #22c55e, #0f7a2a);
}

.carousel-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e2e8f0;
}

.carousel-title {
    font-size: 28px;
    font-weight: 800;
    color: #1e293b;
    display: flex;
    align-items: center;
    gap: 12px;
}

.carousel-title::before {
    content: '⭐';
    font-size: 24px;
}

.carousel-controls {
    display: flex;
    gap: 12px;
}

.carousel-btn {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 18px;
    color: #64748b;
}

.carousel-btn:hover {
    background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
    border-color: #cbd5e1;
    transform: scale(1.1);
}

.carousel-container {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
}

.carousel-track {
    display: flex;
    transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.carousel-slide {
    min-width: 100%;
    padding: 30px;
}

.featured-card {
    background: linear-gradient(135deg, #f0fdf4, #dcfce7);
    border-radius: 20px;
    padding: 40px;
    text-align: center;
    border: 2px solid #bbf7d0;
    position: relative;
    overflow: hidden;
    transition: all 0.4s ease;
}

.featured-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
    z-index: 1;
}

.featured-card:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(15, 122, 42, 0.2);
    border-color: #86efac;
}

.featured-icon {
    font-size: 64px;
    margin-bottom: 20px;
    filter: drop-shadow(0 4px 12px rgba(15, 122, 42, 0.3));
    animation: iconFloat 3s ease-in-out infinite;
}

@keyframes iconFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.featured-title {
    font-size: 24px;
    font-weight: 800;
    color: #166534;
    margin-bottom: 16px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.featured-description {
    color: #374151;
    line-height: 1.7;
    margin-bottom: 30px;
    font-size: 16px;
    position: relative;
    z-index: 2;
}

.featured-stats {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
    position: relative;
    z-index: 2;
}

.featured-stat {
    text-align: center;
    background: rgba(255, 255, 255, 0.8);
    border-radius: 16px;
    padding: 20px 25px;
    min-width: 120px;
    transition: all 0.3s ease;
}

.featured-stat:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(15, 122, 42, 0.2);
}

.featured-stat-number {
    font-size: 32px;
    font-weight: 900;
    color: #0f7a2a;
    margin-bottom: 8px;
    text-shadow: 0 2px 8px rgba(15, 122, 42, 0.3);
}

.featured-stat-label {
    font-size: 14px;
    font-weight: 600;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Professional Facilities Section */
.facilities-section {
    margin-bottom: 60px;
}

.facilities-section h2 {
    color: #0f7a2a;
    font-size: 36px;
    font-weight: 800;
    margin-bottom: 20px;
    text-align: center;
    text-shadow: 0 2px 10px rgba(15, 122, 42, 0.2);
}

.facilities-section p {
    text-align: center;
    color: #64748b;
    font-size: 18px;
    margin-bottom: 50px;
    max-width: 900px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.7;
}

.facilities-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
    gap: 35px;
    margin-bottom: 50px;
}

.facility-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    position: relative;
    border: 1px solid rgba(15, 122, 42, 0.1);
}

.facility-card:hover {
    transform: translateY(-12px) scale(1.02);
    box-shadow: 0 20px 50px rgba(15, 122, 42, 0.25);
    border-color: rgba(15, 122, 42, 0.3);
}

.facility-image {
    width: 100%;
    height: 240px;
    overflow: hidden;
    position: relative;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
}

.facility-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}

.facility-card:hover .facility-image img {
    transform: scale(1.1);
}

.placeholder-image {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 64px;
    background: linear-gradient(135deg, #f0fdf4, #dcfce7);
    color: #0f7a2a;
}

.facility-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(15, 122, 42, 0.95);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    z-index: 2;
}

.facility-content {
    padding: 30px;
    position: relative;
    z-index: 2;
}

.facility-content h3 {
    margin: 0 0 16px 0;
    font-size: 22px;
    font-weight: 700;
    color: #1e293b;
    line-height: 1.3;
}

.facility-content p {
    margin: 0 0 20px 0;
    color: #64748b;
    line-height: 1.7;
    font-size: 15px;
}

.facility-meta {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 24px;
}

.status {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.status.active {
    background: linear-gradient(135deg, #dcfce7, #bbf7d0);
    color: #166534;
}

.status.inactive {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #dc2626;
}

.capacity {
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    color: #475569;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.facility-actions {
    display: flex;
    gap: 12px;
}

.facility-btn {
    flex: 1;
    padding: 12px 20px;
    border: none;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.facility-btn.primary {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    box-shadow: 0 4px 12px rgba(15, 122, 42, 0.3);
}

.facility-btn.secondary {
    background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
    color: #475569;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.facility-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

/* Responsive Design */
@media (max-width: 768px) {
    .agro-bio-header {
        padding: 40px 20px;
    }
    
    .agro-bio-header h1 {
        font-size: 36px;
    }
    
    .agro-bio-header p {
        font-size: 16px;
    }
    
    .stats-overview {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
    }
    
    .facilities-grid {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        grid-template-columns: 1fr;
    }
    
    .featured-stats {
        flex-direction: column;
        gap: 20px;
    }
    
    .featured-stat {
        min-width: auto;
    }
    
    .facilities-section h2 {
        font-size: 28px;
    }
    
    .quick-actions h2 {
        font-size: 24px;
    }
}

/* Loading Animation */
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

.loading {
    animation: pulse 2s ease-in-out infinite;
}

/* Smooth Scrolling */
html {
    scroll-behavior: smooth;
}

/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f5f9;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #22c55e, #16a34a);
}
</style>

<div class="agro-bio-header">
    <h1><?php echo htmlspecialchars($banner_title); ?></h1>
    <p><?php echo htmlspecialchars($banner_description); ?></p>
    
    <div class="stats-overview">
        <?php foreach ($banner_stats as $stat): ?>
            <div class="stat-item">
                <div class="stat-icon"><?php echo htmlspecialchars($stat['icon']); ?></div>
                <div class="stat-number"><?php echo htmlspecialchars($stat['number']); ?></div>
                <div class="stat-label"><?php echo htmlspecialchars($stat['label']); ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</style>

<div class="agro-bio-header">
    <h1><?php echo htmlspecialchars($banner_title); ?></h1>
    <p><?php echo htmlspecialchars($banner_description); ?></p>
    
    <div class="stats-overview">
        <?php foreach ($banner_stats as $stat): ?>
            <div class="stat-item">
                <div class="stat-number"><?php echo htmlspecialchars($stat['number']); ?></div>
                <div class="stat-label"><?php echo htmlspecialchars($stat['label']); ?></div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Main Content -->
<div class="container">
    <div class="page-content">
        <!-- Quick Actions Navigation Bar -->
        <div class="quick-actions-nav">
            <div class="quick-actions-container">
                <ul class="quick-actions-list">
                    <li><a href="#" class="quick-action-link" onclick="openModal('addFacility')">
                        <span class="action-icon">+</span> Add New Facility
                    </a></li>
                    <li><a href="#" class="quick-action-link" onclick="openModal('scheduleMaintenance')">
                        <span class="action-icon">⚙</span> Schedule Maintenance
                    </a></li>
                    <li><a href="#" class="quick-action-link" onclick="openModal('generateReport')">
                        <span class="action-icon">◈</span> Generate Report
                    </a></li>
                    <li><a href="#" class="quick-action-link" onclick="openModal('bookFacility')">
                        <span class="action-icon">◉</span> Book Facility
                    </a></li>
                    <li><a href="#" class="quick-action-link" onclick="exportData()">
                        <span class="action-icon">↓</span> Export Data
                    </a></li>
                    <li><a href="#" class="quick-action-link" onclick="openModal('settings')">
                        <span class="action-icon">⚙</span> Settings
                    </a></li>
                    <li><a href="#" class="quick-action-link" onclick="openModal('analyticsDashboard')">
                        <span class="action-icon">▤</span> Analytics Dashboard
                    </a></li>
                    <li><a href="#" class="quick-action-link" onclick="openModal('facilityCalendar')">
                        <span class="action-icon">◷</span> Facility Calendar
                    </a></li>
                    <li><a href="#" class="quick-action-link" onclick="openModal('inventory')">
                        <span class="action-icon">▦</span> Inventory
                    </a></li>
                    <li><a href="#" class="quick-action-link" onclick="openModal('userManagement')">
                        <span class="action-icon">☰</span> User Management
                    </a></li>
                </ul>
            </div>
        </div>

        <!-- Statistics Dashboard -->
        <div class="stats-dashboard">
            <h2 style="text-align: center; color: #0f7a2a; font-size: 32px; font-weight: 700; margin-bottom: 30px;">📊 System Analytics Dashboard</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card-icon">📊</div>
                    <div class="stat-card-value"><?php echo count($facilities); ?></div>
                    <div class="stat-card-label">Total Facilities</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon">✅</div>
                    <div class="stat-card-value"><?php echo count(array_filter($facilities, fn($f) => $f['status'] == 'active')); ?></div>
                    <div class="stat-card-label">Active Facilities</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon">👥</div>
                    <div class="stat-card-value">156</div>
                    <div class="stat-card-label">Total Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon">📈</div>
                    <div class="stat-card-value">89%</div>
                    <div class="stat-card-label">Efficiency Rate</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon">📅</div>
                    <div class="stat-card-value">45</div>
                    <div class="stat-card-label">Bookings Today</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card-icon">🔧</div>
                    <div class="stat-card-value">3</div>
                    <div class="stat-card-label">Maintenance Tasks</div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-header">
                <h3 class="filter-title">🔍 Advanced Filters</h3>
                <button class="action-btn secondary" onclick="resetFilters()">Reset Filters</button>
            </div>
            <div class="filter-controls">
                <div class="filter-group">
                    <label class="filter-label">Status</label>
                    <select class="filter-select" id="statusFilter" onchange="filterFacilities()">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Category</label>
                    <select class="filter-select" id="categoryFilter" onchange="filterFacilities()">
                        <option value="">All Categories</option>
                        <option value="laboratory">Laboratory</option>
                        <option value="greenhouse">Greenhouse</option>
                        <option value="field">Field Research</option>
                        <option value="workshop">Workshop</option>
                        <option value="storage">Storage</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Capacity Range</label>
                    <select class="filter-select" id="capacityFilter" onchange="filterFacilities()">
                        <option value="">All Capacities</option>
                        <option value="small">Small (< 50)</option>
                        <option value="medium">Medium (50-100)</option>
                        <option value="large">Large (> 100)</option>
                        <option value="xlarge">Extra Large (> 200)</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Sort By</label>
                    <select class="filter-select" id="sortBy" onchange="sortFacilities()">
                        <option value="name">Name</option>
                        <option value="status">Status</option>
                        <option value="capacity">Capacity</option>
                        <option value="created">Date Created</option>
                        <option value="updated">Last Updated</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Search Section -->
        <div class="search-section">
            <div class="search-header">
                <h3 class="search-title">🔍 Search Facilities</h3>
                <div class="search-controls">
                    <input type="text" id="searchInput" placeholder="Search facilities..." class="search-input" onkeyup="searchFacilities()">
                    <button class="search-btn" onclick="searchFacilities()">
                        <span class="btn-icon">🔍</span> Search
                    </button>
                </div>
            </div>
        </div>

        <!-- Featured Carousel -->
        <div class="featured-carousel">
            <div class="carousel-header">
                <h2 class="carousel-title">⭐ Featured Facilities</h2>
                <div class="carousel-controls">
                    <button class="carousel-btn" onclick="moveCarousel(-1)">❮</button>
                    <button class="carousel-btn" onclick="moveCarousel(1)">❯</button>
                </div>
            </div>
            <div class="carousel-container">
                <div class="carousel-track" id="carouselTrack">
                    <div class="carousel-slide">
                        <div class="featured-card">
                            <div class="featured-icon">🌾</div>
                            <div class="featured-title">Advanced Research Laboratory</div>
                            <div class="featured-description">State-of-the-art laboratory equipped with cutting-edge biotechnology and agricultural research equipment.</div>
                            <div class="featured-stats">
                                <div class="featured-stat">
                                    <div class="featured-stat-number">98%</div>
                                    <div class="featured-stat-label">Utilization</div>
                                </div>
                                <div class="featured-stat">
                                    <div class="featured-stat-number">45</div>
                                    <div class="featured-stat-label">Researchers</div>
                                </div>
                                <div class="featured-stat">
                                    <div class="featured-stat-number">150+</div>
                                    <div class="featured-stat-label">Projects</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Facilities Section -->
        <section class="facilities-section">
            <h2>Agro-Biosystem Facilities</h2>
            <p>Explore our state-of-the-art agricultural and biological research facilities designed to support innovative research and sustainable development initiatives.</p>
            
            <div class="facilities-grid">
                <?php if (!empty($facilities)): ?>
                    <?php foreach ($facilities as $facility): ?>
                        <div class="facility-card">
                            <div class="facility-image">
                                <?php if (!empty($facility['image'])): ?>
                                    <img src="uploads/facilities/<?php echo htmlspecialchars($facility['image']); ?>" alt="<?php echo htmlspecialchars($facility['name']); ?>">
                                <?php else: ?>
                                    <div class="placeholder-image">
                                        🏛️
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="facility-content">
                                <h3><?php echo htmlspecialchars($facility['name']); ?></h3>
                                <p><?php echo htmlspecialchars($facility['description']); ?></p>
                                <div class="facility-meta">
                                    <span class="status <?php echo $facility['status'] == 'active' ? 'active' : 'inactive'; ?>">
                                        <?php echo ucfirst($facility['status']); ?>
                                    </span>
                                    <span class="capacity">
                                        Capacity: <?php echo htmlspecialchars($facility['capacity']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-facilities">
                        <p>No facilities available at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</div>

<style>
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
}

.page-content {
    margin-top: 20px;
}

.facilities-section {
    margin-bottom: 40px;
}

.facilities-section h2 {
    color: #0f7a2a;
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 16px;
    text-align: center;
}

.facilities-section p {
    text-align: center;
    color: #64748b;
    font-size: 16px;
    margin-bottom: 40px;
    max-width: 800px;
    margin-left: auto;
    margin-right: auto;
}

.facilities-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}

.facility-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.facility-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.facility-image {
    width: 100%;
    height: 200px;
    overflow: hidden;
    position: relative;
}

.facility-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.placeholder-image {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    background: linear-gradient(135deg, #f0fdf4, #dcfce7);
    color: #0f7a2a;
}

.facility-content {
    padding: 24px;
}

.facility-content h3 {
    margin: 0 0 12px 0;
    font-size: 20px;
    font-weight: 600;
    color: #1e293b;
}

.facility-content p {
    margin: 0 0 16px 0;
    color: #64748b;
    line-height: 1.6;
}

.facility-meta {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.status {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status.active {
    background: #dcfce7;
    color: #166534;
}

.status.inactive {
    background: #fee2e2;
    color: #dc2626;
}

.capacity {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    background: #f1f5f9;
    color: #475569;
}

.no-facilities {
    text-align: center;
    padding: 60px 20px;
    color: #64748b;
    font-size: 18px;
}

@media (max-width: 768px) {
    .facilities-grid {
        grid-template-columns: 1fr;
    }
    
    .facilities-section h2 {
        font-size: 24px;
    }
}
</style>

<?php include 'footer.php'; ?>

<!-- External CSS for Total Research Overview Modal -->
<link rel="stylesheet" href="header_comp/modal-total-research.css">

<!-- Fallback Inline Styles for Modal -->
<style>
/* Fallback styles in case external CSS doesn't load */
.modal {
    display: none;
    position: fixed;
    z-index: 10000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.7);
    overflow-y: auto;
}

.total-research-modal-professional {
    background: linear-gradient(135deg, #052e16 0%, #14532d 25%, #166534 50%, #15803d 75%, #166534 100%);
    margin: 3% auto;
    padding: 0;
    border-radius: 24px;
    width: 95%;
    max-width: 1400px;
    box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4);
    border: 1px solid rgba(34, 197, 94, 0.4);
    position: relative;
    display: flex;
    flex-direction: column;
    max-height: 94vh;
    overflow: hidden;
}

.total-research-modal-professional .modal-header {
    background: linear-gradient(135deg, #052e16 0%, #14532d 50%, #166534 100%);
    color: white;
    padding: 24px 32px;
    border-radius: 24px 24px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    overflow: hidden;
}

.total-research-modal-professional .modal-title {
    font-size: 24px;
    font-weight: 800;
    margin: 0;
    position: relative;
    z-index: 1;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

.total-research-modal-professional .modal-close {
    background: rgba(255, 255, 255, 0.15);
    border: none;
    color: white;
    font-size: 18px;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 1;
}

.total-research-modal-professional .modal-close:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: scale(1.1);
}

.total-research-modal-professional .modal-body {
    padding: 32px;
    background: linear-gradient(135deg, rgba(5, 46, 22, 0.95), rgba(20, 83, 45, 0.9));
    backdrop-filter: blur(20px);
    border-radius: 0 0 24px 24px;
    overflow-y: auto;
    flex: 1;
    position: relative;
    z-index: 2;
    color: white;
}

.total-research-modal-professional .modal-footer {
    background: linear-gradient(135deg, #052e16 0%, #14532d 50%, #166534 100%);
    padding: 20px 32px;
    border-radius: 0 0 24px 24px;
    border-top: 1px solid rgba(34, 197, 94, 0.3);
    display: flex;
    justify-content: flex-end;
    position: relative;
    overflow: hidden;
}

.total-research-modal-professional .close-btn-professional {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 700;
    transition: all 0.4s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    position: relative;
    z-index: 1;
    border: 1px solid rgba(34, 197, 94, 0.4);
}

.total-research-modal-professional .close-btn-professional:hover {
    background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
    transform: translateY(-2px) scale(1.05);
    box-shadow: 0 8px 25px rgba(34, 197, 94, 0.4);
}

/* Research Categories Distribution - White Title */
.research-categories-section h3 {
    color: white !important;
    font-size: 20px;
    font-weight: 700;
    margin: 0 0 24px 0;
    display: flex;
    align-items: center;
    gap: 12px;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

/* Category Cards Styling */
.categories-container {
    display: flex;
    gap: 15px;
    overflow-x: auto;
    padding: 10px 0;
    margin-bottom: 30px;
}

.category-card {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(21, 128, 61, 0.3));
    border: 1px solid rgba(34, 197, 94, 0.4);
    border-radius: 16px;
    padding: 20px;
    min-width: 200px;
    flex-shrink: 0;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    cursor: pointer;
    position: relative;
    overflow: hidden;
}

.category-card:hover {
    transform: translateY(-4px) scale(1.02);
    box-shadow: 0 12px 30px rgba(34, 197, 94, 0.3);
    border-color: rgba(34, 197, 94, 0.6);
}

.category-icon {
    font-size: 32px;
    margin-bottom: 12px;
    text-align: center;
    display: block;
}

.category-title {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 12px;
    text-align: center;
    color: white;
    text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
}

.category-stats {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.category-count {
    font-size: 20px;
    font-weight: 700;
    color: white;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

.category-percentage {
    font-size: 14px;
    color: white;
    background: linear-gradient(135deg, #22c55e, #16a34a);
    padding: 6px 12px;
    border-radius: 12px;
    font-weight: 600;
    border: 1px solid rgba(34, 197, 94, 0.4);
}

/* Validation Section */
.validation-section {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
    border-radius: 16px;
    padding: 24px;
    margin-top: 30px;
    border: 1px solid rgba(34, 197, 94, 0.3);
    backdrop-filter: blur(10px);
}

.validation-section h4 {
    color: white !important;
    margin-bottom: 15px;
    font-size: 18px;
    font-weight: 700;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

.validation-section p {
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 20px;
    line-height: 1.6;
    font-size: 14px;
}

.validation-rules {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.rule-item {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.15), rgba(21, 128, 61, 0.2));
    border-left: 4px solid #22c55e;
    padding: 16px 20px;
    border-radius: 12px;
    color: rgba(255, 255, 255, 0.9);
    line-height: 1.5;
    font-size: 14px;
    border: 1px solid rgba(34, 197, 94, 0.2);
}

.rule-item strong {
    color: white !important;
    display: block;
    margin-bottom: 8px;
    font-size: 15px;
    font-weight: 700;
    text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
}
</style>

<!-- Modals -->
<div id="analyticsDashboard" class="modal">
    <div class="total-research-modal-professional">
        <div class="modal-header">
            <h2 class="modal-title">📊 Total Research Overview</h2>
            <div class="modal-actions">
                <button class="modal-close" onclick="closeModal('analyticsDashboard')">&times;</button>
            </div>
        </div>
        <div class="modal-body">
            <!-- Research Categories Distribution -->
            <div class="research-categories-section">
                <h3>Research Categories Distribution</h3>
                <div class="categories-container">
                    <div class="category-card" data-category="agriculture">
                        <div class="category-icon">🌾</div>
                        <div class="category-title">Agriculture</div>
                        <div class="category-stats">
                            <span class="category-count">245</span>
                            <span class="category-percentage">35%</span>
                        </div>
                    </div>
                    <div class="category-card" data-category="biotechnology">
                        <div class="category-icon">🧬</div>
                        <div class="category-title">Biotechnology</div>
                        <div class="category-stats">
                            <span class="category-count">189</span>
                            <span class="category-percentage">27%</span>
                        </div>
                    </div>
                    <div class="category-card" data-category="environment">
                        <div class="category-icon">🌍</div>
                        <div class="category-title">Environment</div>
                        <div class="category-stats">
                            <span class="category-count">142</span>
                            <span class="category-percentage">20%</span>
                        </div>
                    </div>
                    <div class="category-card" data-category="food-science">
                        <div class="category-icon">🍎</div>
                        <div class="category-title">Food Science</div>
                        <div class="category-stats">
                            <span class="category-count">87</span>
                            <span class="category-percentage">12%</span>
                        </div>
                    </div>
                    <div class="category-card" data-category="sustainability">
                        <div class="category-icon">♻️</div>
                        <div class="category-title">Sustainability</div>
                        <div class="category-stats">
                            <span class="category-count">37</span>
                            <span class="category-percentage">6%</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Category Validation Rules -->
            <div class="validation-section">
                <h4>Category Validation System</h4>
                <p>Each thesis paper is categorized based on the most relevant category using our advanced validation algorithm.</p>
                <div class="validation-rules">
                    <div class="rule-item">
                        <strong>Primary Category Assignment:</strong> Each thesis is assigned to exactly one category based on keyword analysis and content relevance scoring.
                    </div>
                    <div class="rule-item">
                        <strong>Relevance Scoring:</strong> Categories are scored based on keyword density, research methodology, and primary focus areas.
                    </div>
                    <div class="rule-item">
                        <strong>Conflict Resolution:</strong> When multiple categories show high relevance, the highest-scoring category is selected automatically.
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="close-btn-professional" onclick="closeModal('analyticsDashboard')">
                <span class="close-icon">&times;</span>
                Close
            </button>
        </div>
    </div>
</div>

<script>
// Category Validation System
class CategoryValidator {
    constructor() {
        this.categories = {
            agriculture: {
                keywords: ['agriculture', 'farming', 'crop', 'soil', 'harvest', 'irrigation', 'pesticide', 'fertilizer', 'cultivation'],
                weight: 1.0
            },
            biotechnology: {
                keywords: ['biotechnology', 'genetic', 'dna', 'biotech', 'molecular', 'enzyme', 'protein', 'cell', 'tissue'],
                weight: 1.0
            },
            environment: {
                keywords: ['environment', 'climate', 'ecosystem', 'biodiversity', 'pollution', 'conservation', 'sustainability', 'carbon'],
                weight: 1.0
            },
            food_science: {
                keywords: ['food', 'nutrition', 'diet', 'processing', 'preservation', 'safety', 'quality', 'consumption'],
                weight: 1.0
            },
            sustainability: {
                keywords: ['sustainable', 'renewable', 'green', 'eco-friendly', 'circular', 'recycling', 'efficiency', 'conservation'],
                weight: 1.0
            }
        };
    }
    
    validateThesis(title, abstract, content) {
        const text = `${title} ${abstract} ${content}`.toLowerCase();
        const scores = {};
        
        // Calculate relevance score for each category
        for (const [category, data] of Object.entries(this.categories)) {
            let score = 0;
            let keywordCount = 0;
            
            for (const keyword of data.keywords) {
                const regex = new RegExp(keyword, 'gi');
                const matches = text.match(regex);
                if (matches) {
                    keywordCount += matches.length;
                    score += matches.length * data.weight;
                }
            }
            
            // Normalize score by text length
            scores[category] = {
                score: score,
                keywordCount: keywordCount,
                normalizedScore: score / text.split(' ').length * 1000
            };
        }
        
        // Find the category with highest score
        let bestCategory = null;
        let highestScore = 0;
        
        for (const [category, scoreData] of Object.entries(scores)) {
            if (scoreData.normalizedScore > highestScore) {
                highestScore = scoreData.normalizedScore;
                bestCategory = category;
            }
        }
        
        return {
            assignedCategory: bestCategory,
            scores: scores,
            confidence: highestScore > 0.1 ? 'high' : highestScore > 0.05 ? 'medium' : 'low'
        };
    }
}

// Initialize category validator
const categoryValidator = new CategoryValidator();

// Function to validate and categorize thesis
function validateThesisCategory(title, abstract, content) {
    return categoryValidator.validateThesis(title, abstract, content);
}

// Modal functions
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}
</script>
