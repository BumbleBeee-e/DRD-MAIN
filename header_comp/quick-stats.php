<?php include '../header.php'; ?>

<link rel="stylesheet" href="analytics-styles.css">
<link rel="stylesheet" href="modal-total-research.css">
<link rel="stylesheet" href="modal-sdg-aligned.css">
<link rel="stylesheet" href="modal-research-excellence.css">
<link rel="stylesheet" href="modal-funding-overview.css">

<div class="analytics-page">
    <!-- Banner Section - Copied from admin/agro-bio.php -->
    <div class="analytics-banner">
        <div class="banner-content">
            <h1 class="banner-title">Faculty Research Analytics</h1>
            <p class="banner-subtitle">Comprehensive insights into research output, SDG alignment, and funding trends</p>
            
            <div class="stats-overview">
                <div class="stat-item" onclick="openTotalResearchModal()">
                    <div class="stat-number">1,247</div>
                    <div class="stat-label">Total Research</div>
                    <div class="stat-chart-tooltip">
                        <div class="chart-title">Research Distribution</div>
                        <canvas class="chart-canvas" id="totalResearchChart"></canvas>
                        <div class="chart-legend">
                            <div class="legend-item">
                                <div class="legend-color" style="background: #10b981;"></div>
                                <span>Completed</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background: #3b82f6;"></div>
                                <span>Ongoing</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="stat-item" onclick="openSDGModal()">
                    <div class="stat-number">873</div>
                    <div class="stat-label">SDG Aligned</div>
                    <div class="stat-chart-tooltip">
                        <div class="chart-title">SDG Alignment</div>
                        <canvas class="chart-canvas" id="sdgChart"></canvas>
                        <div class="chart-legend">
                            <div class="legend-item">
                                <div class="legend-color" style="background: #10b981;"></div>
                                <span>Aligned</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background: #64748b;"></div>
                                <span>Pending</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="stat-item" onclick="openModal('completed')">
                    <div class="stat-number">892</div>
                    <div class="stat-label">Completed</div>
                    <div class="stat-chart-tooltip">
                        <div class="chart-title">Completion Rate</div>
                        <canvas class="chart-canvas" id="completedChart"></canvas>
                        <div class="chart-legend">
                            <div class="legend-item">
                                <div class="legend-color" style="background: #10b981;"></div>
                                <span>71.5%</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background: #ef4444;"></div>
                                <span>28.5%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="stat-item" onclick="openFundingModal()">
                    <div class="stat-number">₱45.2M</div>
                    <div class="stat-label">Total Funding</div>
                    <div class="stat-chart-tooltip">
                        <div class="chart-title">Funding Sources</div>
                        <canvas class="chart-canvas" id="fundingChart"></canvas>
                        <div class="chart-legend">
                            <div class="legend-item">
                                <div class="legend-color" style="background: #10b981;"></div>
                                <span>DOST</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background: #3b82f6;"></div>
                                <span>Internal</span>
                            </div>
                            <div class="legend-item">
                                <div class="legend-color" style="background: #f59e0b;"></div>
                                <span>External</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- SDG Selection Bar -->
        <div class="sdg-selection">
            <h2 class="section-title">Select Sustainable Development Goal</h2>
            <div class="sdg-bar" id="sdgBar"></div>
        </div>

        <!-- Thesis Results -->
        <div class="thesis-results" id="thesisResults" style="display: none;">
            <div class="results-header">
                <h3 id="resultsTitle">Research Results</h3>
                <div class="results-stats">
                    <span class="result-count" id="resultCount">0 theses</span>
                    <span class="similarity-info" id="similarityInfo">Avg similarity: 0%</span>
                </div>
            </div>
            <div class="thesis-grid" id="thesisGrid"></div>
        </div>

        <!-- Analytics Dashboard -->
        <div class="analytics-dashboard">
            <h2 class="section-title">Research Analytics Dashboard</h2>
            
            <div class="analytics-row">
                <div class="analytics-card">
                    <h3 class="card-title">Research Status</h3>
                    <div class="chart-container">
                        <canvas id="statusChart" width="400" height="240"></canvas>
                    </div>
                </div>
                
                <div class="analytics-card">
                    <h3 class="card-title">Publication Timeline</h3>
                    <div class="year-filter">
                        <select id="yearFilter" class="year-select" onchange="renderTimelineChart()">
                            <option value="all">All Years</option>
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                            <option value="2022">2022</option>
                            <option value="2021">2021</option>
                            <option value="2020">2020</option>
                        </select>
                    </div>
                    <div class="chart-container">
                        <canvas id="timelineChart" width="400" height="240"></canvas>
                    </div>
                </div>
            </div>

            <!-- Funding Analysis -->
            <div class="analytics-row">
                <div class="analytics-card">
                    <h3 class="card-title">Funding Distribution</h3>
                    <div class="chart-container">
                        <canvas id="fundingChart" width="400" height="240"></canvas>
                    </div>
                </div>
                
                <div class="analytics-card">
                    <h3 class="card-title">SDG Alignment</h3>
                    <div class="chart-container">
                        <canvas id="sdgChart" width="400" height="240"></canvas>
                    </div>
                </div>
            </div>
        </div>
                </div>
            </div>

            <!-- Progress Data -->
            <div class="analytics-card full-width">
                <h3 class="card-title">Research Progress Overview</h3>
                <div class="progress-grid" id="progressGrid">
                    <!-- Progress items will be populated here -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Total Research Modal -->
<div id="totalResearchModal" class="modal">
    <div class="modal-overlay" onclick="closeModal('totalResearch')"></div>
    <div class="modal-content total-research-modal-professional">
        <div class="modal-header">
            <h2 class="modal-title">📊 Total Research Overview</h2>
            <div class="modal-actions">
                <button class="modal-action-btn" onclick="toggleModalFullscreen('totalResearch')" title="Toggle Fullscreen">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2-2h3"/>
                    </svg>
                </button>
                <button class="modal-close" onclick="closeModal('totalResearch')">&times;</button>
            </div>
        </div>
        
        <div class="modal-body">
            <!-- Research Categories Grid -->
            <div class="research-categories-section">
                <h3 class="section-title" style="color: white !important;">Research Categories Distribution</h3>
                
                <!-- Category Cards -->
                <div class="category-cards-grid">
                    <div class="category-card" data-category="food-security">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">Food Security and Poverty Alleviation</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="food-security-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="food-security-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="food-security-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="water-resources">
                        <div class="category-icon"></div>
                        <h4 class="category-title">Water and Aquatic Resources Conservation and Management</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="water-resources-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="water-resources-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="water-resources-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="climate-change">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">Climate Change and Environmental Conservation</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="climate-change-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="climate-change-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="climate-change-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="socioeconomics">
                        <div class="category-icon"></div>
                        <h4 class="category-title">Socioeconomics, Business Management, Enterprise Development and Livelihood</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="socioeconomics-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="socioeconomics-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="socioeconomics-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="animal-livestock">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">Animal and Livestock Production, Health, and Medicine</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="animal-livestock-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="animal-livestock-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="animal-livestock-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="biotechnology">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">Biotechnology Research</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="biotechnology-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="biotechnology-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="biotechnology-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="renewable-energy">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">Renewable Energy</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="renewable-energy-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="renewable-energy-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="renewable-energy-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="ict-research">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">ICT-Related Research</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="ict-research-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="ict-research-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="ict-research-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="smart-agri-aqua">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">SMART and Computing Agri-Aqua Innovations</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="smart-agri-aqua-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="smart-agri-aqua-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="smart-agri-aqua-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="agritourism">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">Agritourism Management</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="agritourism-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="agritourism-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="agritourism-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="program-development">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">Program and Curricular Development and Assessment</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="program-development-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="program-development-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="program-development-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="global-competitiveness">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">Global Competitiveness</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="global-competitiveness-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="global-competitiveness-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="global-competitiveness-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="research-policy">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">Research Policy and Governance</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="research-policy-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="research-policy-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="research-policy-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="educational-research">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">Educational Research for Development</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="educational-research-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="educational-research-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="educational-research-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="psychological-science">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">Psychological Science R&D</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="psychological-science-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="psychological-science-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="psychological-science-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="arts-culture">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">Arts, Development Communication, Languages, and Culture Research</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="arts-culture-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="arts-culture-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="arts-culture-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="category-card" data-category="community-development">
                        <div class="category-icon">☐</div>
                        <h4 class="category-title">Community and Rural Development</h4>
                        <div class="category-stats">
                            <div class="stat-item">
                                <span class="stat-value" id="community-development-count">0</span>
                                <span class="stat-label">Theses</span>
                            </div>
                            <div class="stat-item">
                                <span class="stat-value" id="community-development-percentage">0%</span>
                                <span class="stat-label">Percentage</span>
                            </div>
                        </div>
                        <div class="category-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" id="community-development-progress" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pie Chart Section -->
                <div class="pie-chart-section">
                    <div class="chart-container">
                        <div class="chart-header">
                            <h4 class="chart-title">Research Distribution Overview</h4>
                            <div class="chart-legend">
                                <div class="legend-item">
                                    <div class="legend-color" style="background: #10b981;"></div>
                                    <span class="legend-label">Pedagogical Innovation</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color" style="background: #3b82f6;"></div>
                                    <span class="legend-label">Smart Agriculture</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color" style="background: #f59e0b;"></div>
                                    <span class="legend-label">Biodiversity Conservation</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color" style="background: #ef4444;"></div>
                                    <span class="legend-label">Inclusive Education</span>
                                </div>
                                <div class="legend-item">
                                    <div class="legend-color" style="background: #8b5cf6;"></div>
                                    <span class="legend-label">Institutional Development</span>
                                </div>
                            </div>
                        </div>
                        <div class="chart-wrapper">
                            <canvas id="researchPieChart" width="400" height="400"></canvas>
                        </div>
                        <div class="chart-summary">
                            <div class="summary-item">
                                <span class="summary-label">Total Theses</span>
                                <span class="summary-value" id="total-theses-count">0</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Categories Covered</span>
                                <span class="summary-value" id="categories-covered">0/5</span>
                            </div>
                            <div class="summary-item">
                                <span class="summary-label">Most Active Category</span>
                                <span class="summary-value" id="most-active-category">-</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Enhanced Action Panel with Green Gradient Theme -->
            <div class="total-research-action-panel">
                <h3 class="section-title">🚀 Research Management Actions</h3>
                <div class="action-grid">
                    <button class="action-btn primary" onclick="viewDetailedResearch()">
                        <span class="btn-icon">📊</span>
                        <span class="btn-text">Detailed Analytics</span>
                        <span class="btn-arrow">→</span>
                    </button>
                    <button class="action-btn secondary" onclick="exportResearchData()">
                        <span class="btn-icon">📥</span>
                        <span class="btn-text">Export Data</span>
                        <span class="btn-arrow">→</span>
                    </button>
                    <button class="action-btn tertiary" onclick="viewResearchTrends()">
                        <span class="btn-icon">📈</span>
                        <span class="btn-text">Research Trends</span>
                        <span class="btn-arrow">→</span>
                    </button>
                    <button class="action-btn quaternary" onclick="manageResearchProjects()">
                        <span class="btn-icon">⚙️</span>
                        <span class="btn-text">Manage Projects</span>
                        <span class="btn-arrow">→</span>
                    </button>
                    <button class="action-btn success" onclick="viewSDGAlignment()">
                        <span class="btn-icon">🎯</span>
                        <span class="btn-text">SDG Alignment</span>
                        <span class="btn-arrow">→</span>
                    </button>
                    <button class="action-btn info" onclick="viewResearchPublications()">
                        <span class="btn-icon">📚</span>
                        <span class="btn-text">Publications</span>
                        <span class="btn-arrow">→</span>
                    </button>
                </div>
            </div>
            
            <!-- Enhanced Statistics Overview -->
            <div class="total-research-stats-overview">
                <h3 class="section-title">📈 Comprehensive Statistics</h3>
                <div class="stats-grid">
                    <div class="stat-card primary">
                        <div class="stat-icon">🎓</div>
                        <div class="stat-content">
                            <div class="stat-value">1,247</div>
                            <div class="stat-label">Total Research</div>
                            <div class="stat-change">+12.5%</div>
                        </div>
                    </div>
                    <div class="stat-card secondary">
                        <div class="stat-icon">🌾</div>
                        <div class="stat-content">
                            <div class="stat-value">873</div>
                            <div class="stat-label">SDG Aligned</div>
                            <div class="stat-change">+8.3%</div>
                        </div>
                    </div>
                    <div class="stat-card tertiary">
                        <div class="stat-icon">✅</div>
                        <div class="stat-content">
                            <div class="stat-value">892</div>
                            <div class="stat-label">Completed</div>
                            <div class="stat-change">+15.2%</div>
                        </div>
                    </div>
                    <div class="stat-card quaternary">
                        <div class="stat-icon">💰</div>
                        <div class="stat-content">
                            <div class="stat-value">₱45.2M</div>
                            <div class="stat-label">Total Funding</div>
                            <div class="stat-change">+22.8%</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Recent Research Highlights -->
            <div class="recent-research-highlights">
                <h3 class="section-title">🏆 Recent Research Highlights</h3>
                <div class="highlights-grid">
                    <div class="highlight-card">
                        <div class="highlight-icon">🌟</div>
                        <div class="highlight-content">
                            <h4>Smart Agriculture IoT Systems</h4>
                            <p>Revolutionary IoT-based farming solutions increasing crop yield by 40%</p>
                            <div class="highlight-meta">
                                <span class="highlight-date">2024-01-15</span>
                                <span class="highlight-category">Agriculture</span>
                            </div>
                        </div>
                    </div>
                    <div class="highlight-card">
                        <div class="highlight-icon">🎓</div>
                        <div class="highlight-content">
                            <h4>Digital Learning Platforms</h4>
                            <p>AI-powered educational tools improving student engagement by 65%</p>
                            <div class="highlight-meta">
                                <span class="highlight-date">2024-01-12</span>
                                <span class="highlight-category">Education</span>
                            </div>
                        </div>
                    </div>
                    <div class="highlight-card">
                        <div class="highlight-icon">🌱</div>
                        <div class="highlight-content">
                            <h4>Sustainable Crop Management</h4>
                            <p>Organic farming techniques reducing environmental impact by 35%</p>
                            <div class="highlight-meta">
                                <span class="highlight-date">2024-01-10</span>
                                <span class="highlight-category">Sustainability</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <div class="analytics-card agenda-distribution-card">
            <div class="card-header">
                <div class="header-content">
                    <h3 class="card-title">
                        <span class="title-icon">📊</span>
                        Research Agenda Distribution
                    </h3>
                    <div class="subtitle">Tarlac Agricultural University Research Portfolio</div>
                </div>
                <div class="card-actions">
                    <button class="card-action-btn" onclick="refreshAgendaData()" title="Refresh Data">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M23 4v6h-6M1 20v-6h6M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
                        </svg>
                    </button>
                    <button class="card-action-btn" onclick="exportAgendaChart()" title="Export Report">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>
                        </svg>
                    </button>
                    <button class="card-action-btn" onclick="toggleAgendaFullscreen()" title="Fullscreen">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/>
                        </svg>
                    </button>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Key Metrics Overview -->
                <div class="metrics-overview">
                    <div class="metric-card primary">
                        <div class="metric-icon">📚</div>
                        <div class="metric-content">
                            <div class="metric-value" id="totalResearchProjects">0</div>
                            <div class="metric-label">Total Research Projects</div>
                            <div class="metric-change" id="researchChange">+0%</div>
                        </div>
                    </div>
                    <div class="metric-card secondary">
                        <div class="metric-icon">🎯</div>
                        <div class="metric-content">
                            <div class="metric-value" id="activeCategories">0</div>
                            <div class="metric-label">Active Categories</div>
                            <div class="metric-sublabel" id="categoryCoverage">Coverage: 0%</div>
                        </div>
                    </div>
                    <div class="metric-card tertiary">
                        <div class="metric-icon">⚡</div>
                        <div class="metric-content">
                            <div class="metric-value" id="avgProjectsPerCategory">0</div>
                            <div class="metric-label">Avg Projects/Category</div>
                            <div class="metric-sublabel" id="distributionStatus">Balanced</div>
                        </div>
                    </div>
                </div>

                <!-- Chart Section -->
                <div class="chart-section">
                    <div class="chart-header">
                        <h4 class="chart-title">Research Distribution by Category</h4>
                        <div class="chart-controls">
                            <select id="chartType" onchange="updateAgendaChart()" class="chart-select">
                                <option value="bar">Bar Chart</option>
                                <option value="pie">Pie Chart</option>
                                <option value="doughnut">Doughnut Chart</option>
                                <option value="line">Trend Analysis</option>
                            </select>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="agendaChart" width="400" height="240"></canvas>
                    </div>
                </div>

                <!-- Detailed Statistics -->
                <div class="detailed-stats">
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-header">
                                <span class="stat-label">Most Populated Category</span>
                                <span class="stat-badge success" id="mostPopulatedBadge">High</span>
                            </div>
                            <div class="stat-value" id="mostPopulated">-</div>
                            <div class="stat-detail" id="mostPopulatedCount">0 projects</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-header">
                                <span class="stat-label">Least Populated Category</span>
                                <span class="stat-badge warning" id="leastPopulatedBadge">Low</span>
                            </div>
                            <div class="stat-value" id="leastPopulated">-</div>
                            <div class="stat-detail" id="leastPopulatedCount">0 projects</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-header">
                                <span class="stat-label">Distribution Balance</span>
                                <span class="stat-badge info" id="balanceBadge">Optimal</span>
                            </div>
                            <div class="stat-value" id="distributionBalance">0%</div>
                            <div class="stat-detail" id="balanceStatus">Well distributed</div>
                        </div>
                    </div>
                </div>

                <!-- Progress Indicators -->
                <div class="progress-section">
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-title">Category Coverage</span>
                            <span class="progress-value" id="coverageProgress">0%</span>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" id="coverageBar" style="width: 0%"></div>
                        </div>
                    </div>
                    <div class="progress-item">
                        <div class="progress-header">
                            <span class="progress-title">Research Portfolio Diversity</span>
                            <span class="progress-value" id="diversityProgress">0%</span>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" id="diversityBar" style="width: 0%"></div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="quick-actions">
                    <button class="action-btn primary" onclick="viewDetailedReport()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 11H3m6 0v6m0-6l-6 6m11 1h6m-6 0v6m0-6l6 6"/>
                        </svg>
                        Detailed Report
                    </button>
                    <button class="action-btn secondary" onclick="downloadAgendaData()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Download Data
                    </button>
                    <button class="action-btn tertiary" onclick="scheduleReport()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        Schedule Report
                    </button>
                </div>
            </div>
        </div>

        <!-- Category Population Analysis -->
        <div class="analytics-card">
            <div class="card-header">
                <h3 class="card-title">Category Population Analysis</h3>
                <div class="card-actions">
                    <button class="card-action-btn" onclick="refreshCategoryAnalysis()" title="Refresh">
                        🔄
                    </button>
                    <button class="card-action-btn" onclick="exportCategoryAnalysis()" title="Export">
                        📥
                    </button>
                </div>
            </div>
            <div class="category-analysis-grid">
                <div class="category-item" data-category="pedagogical">
                    <div class="category-header">
                        <h4 class="category-name">Pedagogical Innovation</h4>
                        <div class="category-badge" id="pedagogicalBadge">0</div>
                    </div>
                    <div class="category-progress">
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" id="pedagogicalProgress" style="width: 0%"></div>
                        </div>
                        <span class="category-percentage" id="pedagogicalPercentage">0%</span>
                    </div>
                    <div class="category-status" id="pedagogicalStatus">
                        <span class="status-indicator"></span>
                        <span class="status-text">Loading...</span>
                    </div>
                </div>
                
                <div class="category-item" data-category="agriculture">
                    <div class="category-header">
                        <h4 class="category-name">Smart Agriculture</h4>
                        <div class="category-badge" id="agricultureBadge">0</div>
                    </div>
                    <div class="category-progress">
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" id="agricultureProgress" style="width: 0%"></div>
                        </div>
                        <span class="category-percentage" id="agriculturePercentage">0%</span>
                    </div>
                    <div class="category-status" id="agricultureStatus">
                        <span class="status-indicator"></span>
                        <span class="status-text">Loading...</span>
                    </div>
                </div>
                
                <div class="category-item" data-category="biodiversity">
                    <div class="category-header">
                        <h4 class="category-name">Biodiversity Conservation</h4>
                        <div class="category-badge" id="biodiversityBadge">0</div>
                    </div>
                    <div class="category-progress">
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" id="biodiversityProgress" style="width: 0%"></div>
                        </div>
                        <span class="category-percentage" id="biodiversityPercentage">0%</span>
                    </div>
                    <div class="category-status" id="biodiversityStatus">
                        <span class="status-indicator"></span>
                        <span class="status-text">Loading...</span>
                    </div>
                </div>
                
                <div class="category-item" data-category="inclusive">
                    <div class="category-header">
                        <h4 class="category-name">Inclusive Education</h4>
                        <div class="category-badge" id="inclusiveBadge">0</div>
                    </div>
                    <div class="category-progress">
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" id="inclusiveProgress" style="width: 0%"></div>
                        </div>
                        <span class="category-percentage" id="inclusivePercentage">0%</span>
                    </div>
                    <div class="category-status" id="inclusiveStatus">
                        <span class="status-indicator"></span>
                        <span class="status-text">Loading...</span>
                    </div>
                </div>
                
                <div class="category-item" data-category="institutional">
                    <div class="category-header">
                        <h4 class="category-name">Institutional Development</h4>
                        <div class="category-badge" id="institutionalBadge">0</div>
                    </div>
                    <div class="category-progress">
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" id="institutionalProgress" style="width: 0%"></div>
                        </div>
                        <span class="category-percentage" id="institutionalPercentage">0%</span>
                    </div>
                    <div class="category-status" id="institutionalStatus">
                        <span class="status-indicator"></span>
                        <span class="status-text">Loading...</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Thesis Recommendation System -->
        <div class="analytics-card">
            <div class="card-header">
                <h3 class="card-title">Thesis Proposal Recommendations</h3>
                <div class="card-actions">
                    <button class="card-action-btn" onclick="checkThesisProposal()" title="Check Proposal">
                        🔍
                    </button>
                </div>
            </div>
            <div class="thesis-checker">
                <div class="checker-input">
                    <label class="control-label">Enter Thesis Title/Abstract:</label>
                    <textarea class="control-input" id="thesisInput" placeholder="Paste thesis title or abstract here to check category population..."></textarea>
                    <button class="check-btn" onclick="checkThesisProposal()">Check Category Population</button>
                </div>
                <div class="checker-result" id="checkerResult" style="display: none;">
                    <div class="result-header">
                        <h4>Analysis Result</h4>
                    </div>
                    <div class="result-content" id="resultContent">
                        <!-- Results will be populated here -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Advanced Data Table -->
        <div class="analytics-card">
            <div class="card-header">
                <h3 class="card-title">Research Performance Metrics</h3>
                <div class="card-actions">
                    <button class="card-action-btn" onclick="exportTableData()" title="Export Data">
                        📥
                    </button>
                    <button class="card-action-btn" onclick="refreshTableData()" title="Refresh">
                        🔄
                    </button>
                </div>
            </div>
            <div class="data-table">
                <table id="metricsTable">
                    <thead>
                        <tr>
                            <th>Department</th>
                            <th>Total Research</th>
                            <th>Completed</th>
                            <th>Ongoing</th>
                            <th>Funding</th>
                            <th>SDG Aligned</th>
                            <th>Performance</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Agriculture</td>
                            <td>342</td>
                            <td>267</td>
                            <td>75</td>
                            <td>₱15.2M</td>
                            <td>289</td>
                            <td>92%</td>
                        </tr>
                        <tr>
                            <td>Engineering</td>
                            <td>298</td>
                            <td>234</td>
                            <td>64</td>
                            <td>₱12.8M</td>
                            <td>245</td>
                            <td>88%</td>
                        </tr>
                        <tr>
                            <td>Science</td>
                            <td>276</td>
                            <td>198</td>
                            <td>78</td>
                            <td>₱10.5M</td>
                            <td>213</td>
                            <td>85%</td>
                        </tr>
                        <tr>
                            <td>Business</td>
                            <td>331</td>
                            <td>193</td>
                            <td>138</td>
                            <td>₱6.7M</td>
                            <td>126</td>
                            <td>78%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="research-details">
            <div class="detail-section">
                <h3 class="section-heading">📊 Research Statistics</h3>
                <div class="stats-grid">
                    <div class="stat-item">
                        <div class="stat-icon">📊</div>
                        <div class="stat-info">
                            <div class="stat-value">1,247</div>
                            <div class="stat-label">Total Theses</div>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">🎯</div>
                        <div class="stat-info">
                            <div class="stat-value">873</div>
                            <div class="stat-label">SDG Aligned</div>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">✓</div>
                        <div class="stat-info">
                            <div class="stat-value">892</div>
                            <div class="stat-label">Completed</div>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">💰</div>
                        <div class="stat-info">
                            <div class="stat-value">₱45.2M</div>
                            <div class="stat-label">Total Funding</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="detail-section">
                <h3 class="section-heading">📊 Research Distribution</h3>
                <div class="chart-container">
                    <canvas id="totalResearchChartModal" width="400" height="250"></canvas>
                </div>
            </div>
            
            <div class="detail-section">
                <h3 class="section-heading">🔗 Related Resources</h3>
                <div class="related-links">
                    <a href="#" class="related-link">📄 Full Research Database</a>
                    <a href="#" class="related-link">📊 Analytics Dashboard</a>
                    <a href="#" class="related-link">📋 Annual Report</a>
                    <a href="#" class="related-link">🔍 Advanced Search</a>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="btn-close" onclick="closeModal('totalResearch')">Close</button>
        </div>
    </div>
</div>

<!-- Professional SDG Aligned Modal -->
<div id="sdgAlignedModal" class="modal">
    <div class="modal-overlay" onclick="closeModal('sdgAligned')"></div>
    <div class="modal-content sdg-modal-professional" id="sdgModalContent">
        <div class="modal-header">
            <h2 class="modal-title">🎯 SDG Aligned Research</h2>
            <div class="modal-actions">
                <button class="modal-action-btn" onclick="toggleSDGModalFullscreen()" title="Toggle Fullscreen">⛶</button>
                <button class="modal-close" onclick="closeModal('sdgAligned')">&times;</button>
            </div>
        </div>
        <div class="modal-body">
            <!-- Professional Stats Overview -->
            <div class="sdg-stats-professional">
                <div class="stat-card primary">
                    <div class="stat-icon">🎯</div>
                    <div class="stat-info">
                        <div class="stat-number">873</div>
                        <div class="stat-label">SDG Aligned</div>
                        <div class="stat-subtitle">70% alignment rate</div>
                    </div>
                </div>
                <div class="stat-card secondary">
                    <div class="stat-icon">📊</div>
                    <div class="stat-info">
                        <div class="stat-number">17</div>
                        <div class="stat-label">SDGs Covered</div>
                    </div>
                </div>
                <div class="stat-card tertiary">
                    <div class="stat-icon">📈</div>
                    <div class="stat-info">
                        <div class="stat-number">73</div>
                        <div class="stat-label">Total Research</div>
                    </div>
                </div>
            </div>
            
            <!-- Elegant SDG Icons Display -->
            <div class="sdg-display-section">
                <h3 class="section-title">🌍 Sustainable Development Goals</h3>
                <div class="sdg-icons-container" id="sdgIconsContainer">
                    <!-- SDG icons will be populated here -->
                </div>
            </div>
            
            <!-- Professional Action Panel -->
            <div class="sdg-action-panel">
                <h3 class="section-title">🔧 SDG Analysis Tools</h3>
                <div class="action-grid">
                    <button class="action-btn primary" onclick="openSDGImpactReport()">
                        <span class="btn-icon">🌍</span>
                        <span class="btn-text">Impact Report</span>
                        <span class="btn-arrow">→</span>
                    </button>
                    <button class="action-btn secondary" onclick="openSDGAnalytics()">
                        <span class="btn-icon">📊</span>
                        <span class="btn-text">Analytics</span>
                        <span class="btn-arrow">→</span>
                    </button>
                    <button class="action-btn tertiary" onclick="openAlignmentGuidelines()">
                        <span class="btn-icon">🎯</span>
                        <span class="btn-text">Guidelines</span>
                        <span class="btn-arrow">→</span>
                    </button>
                    <button class="action-btn quaternary" onclick="openSDGResearchFilter()">
                        <span class="btn-icon">🔍</span>
                        <span class="btn-text">Filter</span>
                        <span class="btn-arrow">→</span>
                    </button>
                </div>
            </div>
            
            <!-- Professional Chart Section -->
            <div class="sdg-chart-professional">
                <h3 class="section-title">📊 SDG Distribution Analysis</h3>
                <div class="chart-wrapper-professional">
                    <div class="chart-container-professional">
                        <canvas id="sdgChartModal" width="400" height="200"></canvas>
                    </div>
                    <div class="chart-insights">
                        <div class="insight-card">
                            <span class="insight-icon">🏆</span>
                            <div class="insight-content">
                                <strong>SDG 4: Quality Education</strong>
                                <span class="insight-value">82 projects</span>
                            </div>
                        </div>
                        <div class="insight-card">
                            <span class="insight-icon">🌱</span>
                            <div class="insight-content">
                                <strong>SDG 2: Zero Hunger</strong>
                                <span class="insight-value">67 projects</span>
                            </div>
                        </div>
                        <div class="insight-card">
                            <span class="insight-icon">🌍</span>
                            <div class="insight-content">
                                <strong>SDG 13: Climate Action</strong>
                                <span class="insight-value">73 projects</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Completed Research Modal -->
<div id="completedModal" class="modal">
    <div class="modal-overlay" onclick="closeModal('completed')"></div>
    <div class="modal-content completed-modal-professional" id="completedModalContent">
        <div class="modal-header">
            <h2 class="modal-title">✅ Research Excellence & Achievements</h2>
            <div class="modal-actions">
                <button class="modal-action-btn" onclick="toggleCompletedModalFullscreen()" title="Toggle Fullscreen">⛶</button>
                <button class="modal-close" onclick="closeModal('completed')">&times;</button>
            </div>
        </div>
        <div class="modal-body">
            <!-- Professional Stats Overview -->
            <div class="completed-stats-professional">
                <div class="stat-card primary">
                    <div class="stat-icon">✅</div>
                    <div class="stat-info">
                        <div class="stat-number">892</div>
                        <div class="stat-label">Completed Projects</div>
                        <div class="stat-subtitle">71.5% completion rate</div>
                    </div>
                </div>
                <div class="stat-card secondary">
                    <div class="stat-icon">📈</div>
                    <div class="stat-info">
                        <div class="stat-number">156</div>
                        <div class="stat-label">This Year</div>
                        <div class="stat-subtitle">+23% increase</div>
                    </div>
                </div>
                <div class="stat-card tertiary">
                    <div class="stat-icon">🏆</div>
                    <div class="stat-info">
                        <div class="stat-number">42</div>
                        <div class="stat-label">Award Winning</div>
                        <div class="stat-subtitle">Excellence recognition</div>
                    </div>
                </div>
            </div>
            
            <!-- Completion Trends Chart -->
            <div class="completed-chart-section">
                <h3 class="section-title">📊 Completion Trends</h3>
                <div class="chart-wrapper">
                    <canvas id="completedChartModal" width="400" height="250"></canvas>
                </div>
            </div>
            
            <!-- Professional Action Panel -->
            <div class="completed-action-panel">
                <h3 class="section-title">🔧 Research Management Tools</h3>
                <div class="action-grid">
                    <button class="action-btn primary" onclick="openCompletedArchive()">
                        <span class="btn-icon">📄</span>
                        <span class="btn-text">Research Archive</span>
                        <span class="btn-arrow">→</span>
                    </button>
                    <button class="action-btn secondary" onclick="openCompletionAnalytics()">
                        <span class="btn-icon">📊</span>
                        <span class="btn-text">Analytics</span>
                        <span class="btn-arrow">→</span>
                    </button>
                    <button class="action-btn tertiary" onclick="openSuccessStories()">
                        <span class="btn-icon">🏆</span>
                        <span class="btn-text">Success Stories</span>
                        <span class="btn-arrow">→</span>
                    </button>
                    <button class="action-btn quaternary" onclick="openCompletedFilter()">
                        <span class="btn-icon">🔍</span>
                        <span class="btn-text">Filter Projects</span>
                        <span class="btn-arrow">→</span>
                    </button>
                </div>
            </div>
            
            <!-- Recent Completions -->
            <div class="recent-completions-section">
                <h3 class="section-title">🎯 Recent Completions</h3>
                <div class="completions-grid">
                    <div class="completion-card">
                        <div class="completion-header">
                            <div class="completion-status completed">Completed</div>
                            <div class="completion-date">Dec 2024</div>
                        </div>
                        <div class="completion-body">
                            <h4>Agricultural Innovation for Food Security</h4>
                            <p class="completion-authors">Dr. Maria Santos, Prof. John Chen</p>
                            <div class="completion-sdgs">
                                <img src="../uploads/SDG/SDG 2 ZERO HUNGER.jpg" alt="SDG 2" title="SDG 2">
                                <img src="../uploads/SDG/SDG 1 NO POVERTY.jpg" alt="SDG 1" title="SDG 1">
                            </div>
                        </div>
                    </div>
                    
                    <div class="completion-card">
                        <div class="completion-header">
                            <div class="completion-status completed">Completed</div>
                            <div class="completion-date">Nov 2024</div>
                        </div>
                        <div class="completion-body">
                            <h4>Renewable Energy Systems Development</h4>
                            <p class="completion-authors">Dr. Robert Kim, Dr. Sarah Johnson</p>
                            <div class="completion-sdgs">
                                <img src="../uploads/SDG/SDG 7 AFFORDABLE AND CLEAN ENERGY.jpg" alt="SDG 7" title="SDG 7">
                                <img src="../uploads/SDG/SDG 9 INDUSTRY, INNOVATION AND INFRASTRUCTURE.jpg" alt="SDG 9" title="SDG 9">
                            </div>
                        </div>
                    </div>
                    
                    <div class="completion-card">
                        <div class="completion-header">
                            <div class="completion-status completed">Completed</div>
                            <div class="completion-date">Oct 2024</div>
                        </div>
                        <div class="completion-body">
                            <h4>Community Health Intervention Program</h4>
                            <p class="completion-authors">Dr. Elena Rodriguez, Prof. Ahmed Hassan</p>
                            <div class="completion-sdgs">
                                <img src="../uploads/SDG/SDG 3 GOOD HEALTH AND WELL-BEING.jpg" alt="SDG 3" title="SDG 3">
                                <img src="../uploads/SDG/SDG 1 NO POVERTY.jpg" alt="SDG 1" title="SDG 1">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="close-btn-professional" onclick="closeModal('completed')">
                <span class="close-icon">×</span>
                Close
            </button>
        </div>
    </div>
</div>

<!-- Funding Modal -->
<div id="fundingModal" class="modal">
    <div class="modal-overlay" onclick="closeModal('funding')"></div>
    <div class="modal-content funding-modal-professional" id="fundingModalContent">
        <div class="modal-header">
            <h2 class="modal-title">💰 Funding Overview</h2>
            <div class="modal-actions">
                <button class="modal-action-btn" onclick="toggleFundingModalFullscreen()" title="Toggle Fullscreen">⛶</button>
                <button class="modal-close" onclick="closeModal('funding')">&times;</button>
            </div>
        </div>
        <div class="modal-body">
            <!-- Professional Stats Overview -->
            <div class="funding-stats-professional">
                <div class="stat-card primary">
                    <div class="stat-icon">💰</div>
                    <div class="stat-info">
                        <div class="stat-number">₱45.2M</div>
                        <div class="stat-label">Total Funding</div>
                        <div class="stat-subtitle">Across all sources</div>
                    </div>
                </div>
                <div class="stat-card secondary">
                    <div class="stat-icon">📊</div>
                    <div class="stat-info">
                        <div class="stat-number">4</div>
                        <div class="stat-label">Funding Sources</div>
                        <div class="stat-subtitle">Active partnerships</div>
                    </div>
                </div>
                <div class="stat-card tertiary">
                    <div class="stat-icon">📈</div>
                    <div class="stat-info">
                        <div class="stat-number">+23%</div>
                        <div class="stat-label">Growth Rate</div>
                        <div class="stat-subtitle">Year over year</div>
                    </div>
                </div>
            </div>
            
            <!-- Funding Breakdown Section -->
            <div class="funding-breakdown-section">
                <h3 class="section-title">💰 Funding Breakdown</h3>
                <div class="funding-breakdown-professional">
                    <div class="funding-item">
                        <div class="funding-source">
                            <span class="funding-icon">🏛️</span>
                            <div class="funding-info">
                                <div class="funding-name">DOST Grants</div>
                                <div class="funding-description">Department of Science & Technology</div>
                            </div>
                        </div>
                        <div class="funding-amount">₱18.5M</div>
                        <div class="funding-percentage">41%</div>
                        <div class="funding-progress">
                            <div class="progress-bar" style="width: 41%"></div>
                        </div>
                    </div>
                    <div class="funding-item">
                        <div class="funding-source">
                            <span class="funding-icon">🎓</span>
                            <div class="funding-info">
                                <div class="funding-name">University Research Fund</div>
                                <div class="funding-description">Internal research allocation</div>
                            </div>
                        </div>
                        <div class="funding-amount">₱12.3M</div>
                        <div class="funding-percentage">27%</div>
                        <div class="funding-progress">
                            <div class="progress-bar" style="width: 27%"></div>
                        </div>
                    </div>
                    <div class="funding-item">
                        <div class="funding-source">
                            <span class="funding-icon">🏢</span>
                            <div class="funding-info">
                                <div class="funding-name">Private Sector</div>
                                <div class="funding-description">Industry partnerships</div>
                            </div>
                        </div>
                        <div class="funding-amount">₱8.7M</div>
                        <div class="funding-percentage">19%</div>
                        <div class="funding-progress">
                            <div class="progress-bar" style="width: 19%"></div>
                        </div>
                    </div>
                    <div class="funding-item">
                        <div class="funding-source">
                            <span class="funding-icon">🌍</span>
                            <div class="funding-info">
                                <div class="funding-name">International Grants</div>
                                <div class="funding-description">Global research funding</div>
                            </div>
                        </div>
                        <div class="funding-amount">₱5.7M</div>
                        <div class="funding-percentage">13%</div>
                        <div class="funding-progress">
                            <div class="progress-bar" style="width: 13%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Chart Section -->
            <div class="funding-chart-section">
                <h3 class="section-title">📊 Funding Distribution Analysis</h3>
                <div class="chart-wrapper-professional">
                    <div class="chart-container-professional">
                        <canvas id="fundingChartModal" width="400" height="200"></canvas>
                    </div>
                    <div class="chart-insights">
                        <div class="insight-card">
                            <span class="insight-icon">🏆</span>
                            <div class="insight-content">
                                <strong>Highest Source</strong>
                                <span class="insight-value">DOST Grants</span>
                            </div>
                        </div>
                        <div class="insight-card">
                            <span class="insight-icon">📈</span>
                            <div class="insight-content">
                                <strong>Annual Growth</strong>
                                <span class="insight-value">+23%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Panel -->
            <div class="funding-action-panel">
                <h3 class="section-title">🔗 Funding Resources</h3>
                <div class="action-grid">
                    <button class="action-btn primary" onclick="openFundingDatabase()">
                        <span class="btn-icon">💰</span>
                        <span class="btn-text">Database</span>
                        <span class="btn-arrow">→</span>
                    </button>
                    <button class="action-btn secondary" onclick="openFundingAnalytics()">
                        <span class="btn-icon">📊</span>
                        <span class="btn-text">Analytics</span>
                        <span class="btn-arrow">→</span>
                    </button>
                    <button class="action-btn tertiary" onclick="openGrantApplications()">
                        <span class="btn-icon">📋</span>
                        <span class="btn-text">Applications</span>
                        <span class="btn-arrow">→</span>
                    </button>
                    <button class="action-btn quaternary" onclick="openFundingOpportunities()">
                        <span class="btn-icon">🔍</span>
                        <span class="btn-text">Opportunities</span>
                        <span class="btn-arrow">→</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Thesis Details Modal -->
<div id="thesisModal" class="modal">
    <div class="modal-overlay" onclick="closeThesisModal()"></div>
    <div class="modal-content thesis-modal-content">
        <div class="modal-header thesis-modal-header">
            <h2 class="modal-title">📄 Thesis Details</h2>
            <button class="modal-close" onclick="closeThesisModal()">&times;</button>
        </div>
        <div class="modal-body thesis-modal-body">
            <div class="thesis-details-grid">
                <div class="thesis-detail-section">
                    <h3 class="section-heading">📋 Basic Information</h3>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <span class="detail-label">Title:</span>
                            <span class="detail-value" id="modalTitle"></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Status:</span>
                            <span class="detail-value" id="modalStatus"></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Date:</span>
                            <span class="detail-value" id="modalDate"></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">SDG:</span>
                            <span class="detail-value" id="modalSDG"></span>
                        </div>
                    </div>
                </div>
                
                <div class="thesis-detail-section">
                    <h3 class="section-heading">👥 Research Team</h3>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <span class="detail-label">Lead Author:</span>
                            <span class="detail-value" id="modalAuthor"></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Department:</span>
                            <span class="detail-value" id="modalDepartment"></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">University:</span>
                            <span class="detail-value">University of the Philippines</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Research Type:</span>
                            <span class="detail-value" id="modalResearchType"></span>
                        </div>
                    </div>
                </div>
                
                <div class="thesis-detail-section">
                    <h3 class="section-heading">💰 Funding Information</h3>
                    <div class="detail-grid">
                        <div class="detail-item">
                            <span class="detail-label">Total Funding:</span>
                            <span class="detail-value" id="modalFunding"></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Funding Source:</span>
                            <span class="detail-value" id="modalFundingSource"></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Grant Duration:</span>
                            <span class="detail-value" id="modalDuration"></span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label">Budget Utilization:</span>
                            <span class="detail-value" id="modalBudgetUtilization"></span>
                        </div>
                    </div>
                </div>
                
                <div class="thesis-detail-section">
                    <h3 class="section-heading">📊 Research Metrics</h3>
                    <div class="metrics-grid">
                        <div class="metric-card">
                            <div class="metric-value" id="modalSimilarity"></div>
                            <div class="metric-label">Similarity Score</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-value" id="modalCitations"></div>
                            <div class="metric-label">Citations</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-value" id="modalDownloads"></div>
                            <div class="metric-label">Downloads</div>
                        </div>
                        <div class="metric-card">
                            <div class="metric-value" id="modalImpact"></div>
                            <div class="metric-label">Impact Score</div>
                        </div>
                    </div>
                </div>
                
                <div class="thesis-detail-section full-width">
                    <h3 class="section-heading">📝 Abstract</h3>
                    <div class="abstract-content" id="modalAbstract"></div>
                </div>
                
                <div class="thesis-detail-section full-width">
                    <h3 class="section-heading">🎯 SDG Context</h3>
                    <div class="sdg-context-modal" id="modalSDGContext"></div>
                </div>
                
                <div class="thesis-detail-section full-width">
                    <h3 class="section-heading">🔗 Related Resources</h3>
                    <div class="related-links">
                        <a href="#" class="related-link" id="modalFullText">📄 Full Text PDF</a>
                        <a href="#" class="related-link" id="modalData">📊 Research Data</a>
                        <a href="#" class="related-link" id="modalPresentation">📽️ Presentation</a>
                        <a href="#" class="related-link" id="modalCitation">📋 Citation</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
                <button class="btn-close" onclick="closeThesisModal()">Close</button>
            </div>
    </div>
</div>

<script>
// Global variables
let currentSDG = null;
let researchData = [];
let analyticsData = {};
let currentPage = 1;
let itemsPerPage = 5;
let currentThesis = null;

// Research Category Validation System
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
        
        // Calculate relevance score for each category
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
            
            // Normalize score by text length and apply priority weighting
            const normalizedScore = score / text.split(' ').length * 1000;
            const priorityBonus = (18 - categoryData.priority) * 0.1; // Higher priority gets bonus
            
            scores[categoryId] = {
                score: score,
                keywordCount: keywordCount,
                normalizedScore: normalizedScore + priorityBonus,
                matchedKeywords: matchedKeywords,
                category: categoryData.name
            };
        }
        
        // Find the category with highest score
        let bestCategory = null;
        let highestScore = 0;
        
        for (const [categoryId, scoreData] of Object.entries(scores)) {
            if (scoreData.normalizedScore > highestScore) {
                highestScore = scoreData.normalizedScore;
                bestCategory = categoryId;
            }
        }
        
        // Ensure single category assignment
        const result = {
            assignedCategory: bestCategory,
            categoryName: bestCategory ? this.categories[bestCategory].name : null,
            scores: scores,
            confidence: highestScore > 0.15 ? 'high' : highestScore > 0.08 ? 'medium' : 'low',
            validation: 'single-category-enforced'
        };
        
        // Log validation for debugging
        console.log('Thesis Validation Result:', result);
        
        return result;
    }
    
    // Batch categorize multiple theses
    categorizeMultipleTheses(theses) {
        const results = [];
        const categoryCounts = {};
        
        // Initialize category counts
        for (const categoryId of Object.keys(this.categories)) {
            categoryCounts[categoryId] = 0;
        }
        
        // Categorize each thesis
        theses.forEach(thesis => {
            const validation = this.validateThesis(thesis.title, thesis.abstract || '', thesis.content || '');
            results.push({
                ...thesis,
                assignedCategory: validation.assignedCategory,
                categoryName: validation.categoryName,
                confidence: validation.confidence
            });
            
            // Count categories
            if (validation.assignedCategory) {
                categoryCounts[validation.assignedCategory]++;
            }
        });
        
        return {
            theses: results,
            categoryCounts: categoryCounts,
            totalTheses: theses.length
        };
    }
    
    // Update category statistics in the UI
    updateCategoryStatistics(categorizationResult) {
        const total = categorizationResult.totalTheses;
        const counts = categorizationResult.categoryCounts;
        
        // Update each category card
        for (const [categoryId, count] of Object.entries(counts)) {
            const percentage = total > 0 ? ((count / total) * 100).toFixed(1) : '0';
            
            // Update count
            const countElement = document.getElementById(`${categoryId}-count`);
            if (countElement) {
                countElement.textContent = count;
            }
            
            // Update percentage
            const percentageElement = document.getElementById(`${categoryId}-percentage`);
            if (percentageElement) {
                percentageElement.textContent = `${percentage}%`;
            }
            
            // Update progress bar
            const progressElement = document.getElementById(`${categoryId}-progress`);
            if (progressElement) {
                progressElement.style.width = `${percentage}%`;
            }
        }
        
        // Update total theses count
        const totalElement = document.getElementById('total-theses-count');
        if (totalElement) {
            totalElement.textContent = total;
        }
        
        // Update categories covered
        const categoriesCovered = Object.values(counts).filter(count => count > 0).length;
        const categoriesElement = document.getElementById('categories-covered');
        if (categoriesElement) {
            categoriesElement.textContent = `${categoriesCovered}/17`;
        }
    }
}

// Initialize the category validator
const researchCategoryValidator = new ResearchCategoryValidator();

// Function to categorize and update statistics
function categorizeAndUpdateStatistics() {
    // Enhanced mock thesis data with more variety
    const mockTheses = [
        { title: "Sustainable Food Production Systems", abstract: "Analysis of food security and poverty alleviation strategies", content: "This research examines sustainable food production methods to address hunger and malnutrition in rural communities." },
        { title: "Water Quality Management in Agricultural Systems", abstract: "Conservation and management of water resources", content: "Study focuses on water quality monitoring and conservation techniques for agricultural sustainability." },
        { title: "Climate Change Impact on Crop Yields", abstract: "Environmental conservation and climate adaptation", content: "Research analyzes the effects of climate change on agricultural productivity and proposes mitigation strategies." },
        { title: "Business Development in Rural Communities", abstract: "Enterprise development and livelihood programs", content: "Investigation of business models that promote economic development in rural areas through entrepreneurship." },
        { title: "Livestock Health Management Systems", abstract: "Animal production and veterinary medicine", content: "Development of integrated health management systems for improved livestock productivity and welfare." },
        { title: "Genetic Engineering in Crop Improvement", abstract: "Biotechnology applications in agriculture", content: "Research explores genetic modification techniques to enhance crop resistance and yield potential." },
        { title: "Solar Energy Solutions for Rural Areas", abstract: "Renewable energy implementation", content: "Study evaluates solar power systems for sustainable energy supply in remote agricultural communities." },
        { title: "Digital Agriculture Platform Development", abstract: "ICT applications in farming", content: "Development of mobile applications and IoT systems for precision agriculture and farm management." },
        { title: "Smart Irrigation Systems Using IoT", abstract: "Agri-tech innovations", content: "Research on sensor-based irrigation systems that optimize water usage in agricultural production." },
        { title: "Farm Tourism Business Models", abstract: "Agritourism management", content: "Analysis of successful agritourism ventures and their economic impact on rural communities." },
        { title: "Curriculum Development for Agricultural Education", abstract: "Educational program design", content: "Design and implementation of modern agricultural curricula for higher education institutions." },
        { title: "International Trade Competitiveness Analysis", abstract: "Global market positioning", content: "Study of factors affecting agricultural competitiveness in international markets." },
        { title: "Research Policy Framework Development", abstract: "Science policy and governance", content: "Analysis of research policies and their impact on agricultural innovation systems." },
        { title: "Educational Technology in Agricultural Learning", abstract: "Educational research methods", content: "Investigation of digital tools and platforms for enhancing agricultural education." },
        { title: "Psychological Aspects of Farming Communities", abstract: "Behavioral science in agriculture", content: "Study of mental health and psychological well-being in farming populations." },
        { title: "Cultural Heritage in Agricultural Practices", abstract: "Arts and communication research", content: "Documentation and analysis of traditional farming practices and cultural preservation." },
        { title: "Community Development Through Agriculture", abstract: "Rural development strategies", content: "Research on community-led agricultural development initiatives and their social impact." },
        { title: "Food Security Policy Implementation", abstract: "Poverty alleviation programs", content: "Evaluation of government policies aimed at improving food security and reducing poverty." },
        { title: "Marine Resource Conservation Strategies", abstract: "Aquatic ecosystem management", content: "Study of sustainable practices for marine resource conservation and management." },
        { title: "Carbon Footprint Reduction in Agriculture", abstract: "Environmental sustainability", content: "Research on methods to reduce carbon emissions in agricultural production systems." },
        { title: "Small Business Development in Agriculture", abstract: "Enterprise creation", content: "Analysis of small business opportunities and challenges in the agricultural sector." },
        { title: "Animal Welfare in Modern Farming", abstract: "Livestock management", content: "Study of animal welfare standards and their implementation in modern farming systems." },
        { title: "Molecular Biology Applications in Food Science", abstract: "Biotechnology research", content: "Research on molecular techniques for improving food quality and safety." },
        { title: "Wind Energy for Agricultural Applications", abstract: "Renewable energy systems", content: "Evaluation of wind power systems for energy supply in agricultural operations." },
        { title: "Data Analytics in Agricultural Decision Making", abstract: "ICT and data science", content: "Development of data-driven decision support systems for agricultural management." }
    ];
    
    // Categorize theses
    const result = researchCategoryValidator.categorizeMultipleTheses(mockTheses);
    
    // Update UI statistics
    researchCategoryValidator.updateCategoryStatistics(result);
    
    // Log results for debugging
    console.log('Categorization Results:', result);
    console.log('Category Counts:', result.categoryCounts);
    
    return result;
}

// Auto-run categorization when modal opens
function openTotalResearchModal() {
    document.getElementById('totalResearchModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
    
    // Run categorization
    categorizeAndUpdateStatistics();
}

// Research Agenda Distribution Functions
function refreshAgendaData() {
    fetchAgendaData();
}

function fetchAgendaData() {
    fetch('../ajax_agenda_data.php')
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                updateAgendaMetrics(data);
                updateAgendaChart(data);
                updateDetailedStats(data);
                updateProgressIndicators(data);
            } else {
                console.error('Server error:', data.error);
                // Fallback to mock data
                updateAgendaWithMockData();
            }
        })
        .catch(error => {
            console.error('Error fetching agenda data:', error);
            // Fallback to mock data
            updateAgendaWithMockData();
        });
}

function updateAgendaMetrics(data) {
    // Update total research projects
    document.getElementById('totalResearchProjects').textContent = data.totalProjects || 0;
    
    // Update active categories
    document.getElementById('activeCategories').textContent = data.activeCategories || 0;
    
    // Update average projects per category
    const avgProjects = data.activeCategories > 0 ? 
        Math.round(data.totalProjects / data.activeCategories) : 0;
    document.getElementById('avgProjectsPerCategory').textContent = avgProjects;
    
    // Update research change (mock percentage)
    const changePercent = Math.floor(Math.random() * 20) + 5;
    document.getElementById('researchChange').textContent = `+${changePercent}%`;
    
    // Update category coverage
    const coverage = data.categoryCoverage || 0;
    document.getElementById('categoryCoverage').textContent = `Coverage: ${coverage}%`;
    
    // Update distribution status
    const status = coverage >= 80 ? 'Well Balanced' : coverage >= 60 ? 'Moderately Balanced' : 'Needs Attention';
    document.getElementById('distributionStatus').textContent = status;
}

function updateAgendaChart(data) {
    // Check if Chart.js is loaded
    if (typeof Chart === 'undefined') {
        console.error('Chart.js is not loaded for agenda chart');
        return;
    }
    
    const chartElement = document.getElementById('agendaChart');
    if (!chartElement) {
        console.error('Agenda chart canvas not found');
        return;
    }
    
    const ctx = chartElement.getContext('2d');
    
    // Destroy existing chart if it exists
    if (window.agendaChartInstance) {
        window.agendaChartInstance.destroy();
    }
    
    // Determine chart type based on data
    const chartType = data.totalTheses > 50 ? 'bar' : 'doughnut';
    
    const chartData = {
        labels: Object.keys(data.categories || {}),
        datasets: [{
            label: 'Research Projects',
            data: Object.values(data.categories || {}).map(cat => cat.count || 0),
            backgroundColor: [
                '#10b981',
                '#3b82f6',
                '#f59e0b',
                '#ef4444',
                '#8b5cf6',
                '#06b6d4',
                '#84cc16',
                '#f97316'
            ],
            borderColor: '#ffffff',
            borderWidth: 2
        }]
    };
    
    const config = {
        type: chartType,
        data: chartData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: chartType === 'doughnut',
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || context.parsed.y || 0;
                            return `${label}: ${value} projects`;
                        }
                    }
                }
            },
            scales: chartType === 'bar' ? {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    },
                    ticks: {
                        color: '#6b7280'
                    }
                }
            } : {}
        }
    };
    
    try {
        window.agendaChartInstance = new Chart(ctx, config);
        console.log('Agenda chart created successfully');
    } catch (error) {
        console.error('Error creating agenda chart:', error);
    }
}

function updateDetailedStats(data) {
    // Update most populated category
    document.getElementById('mostPopulated').textContent = data.mostPopulated || '-';
    document.getElementById('mostPopulatedCount').textContent = 
        `${data.mostPopulatedCount || 0} projects`;
    
    // Update least populated category
    document.getElementById('leastPopulated').textContent = data.leastPopulated || '-';
    document.getElementById('leastPopulatedCount').textContent = 
        `${data.leastPopulatedCount || 0} projects`;
    
    // Update distribution balance
    const balance = data.distributionBalance || 0;
    document.getElementById('distributionBalance').textContent = `${balance}%`;
    
    // Update balance status and badge
    const balanceStatus = balance >= 80 ? 'Well distributed' : 
                          balance >= 60 ? 'Moderately distributed' : 'Needs improvement';
    const balanceBadge = balance >= 80 ? 'Optimal' : 
                       balance >= 60 ? 'Good' : 'Poor';
    
    document.getElementById('balanceStatus').textContent = balanceStatus;
    
    const badgeElement = document.getElementById('balanceBadge');
    badgeElement.textContent = balanceBadge;
    badgeElement.className = 'stat-badge ' + 
        (balance >= 80 ? 'success' : balance >= 60 ? 'info' : 'warning');
    
    // Update most/least populated badges
    document.getElementById('mostPopulatedBadge').textContent = 
        data.mostPopulatedCount > 10 ? 'High' : 'Moderate';
    document.getElementById('leastPopulatedBadge').textContent = 
        data.leastPopulatedCount < 3 ? 'Low' : 'Moderate';
}

function updateProgressIndicators(data) {
    // Update category coverage progress
    const coverage = data.categoryCoverage || 0;
    document.getElementById('coverageProgress').textContent = `${coverage}%`;
    document.getElementById('coverageBar').style.width = `${coverage}%`;
    
    // Update diversity progress (mock calculation)
    const diversity = Math.min(100, coverage + Math.floor(Math.random() * 10));
    document.getElementById('diversityProgress').textContent = `${diversity}%`;
    document.getElementById('diversityBar').style.width = `${diversity}%`;
}

function updateAgendaWithMockData() {
    // Mock data for demonstration
    const mockData = {
        totalProjects: 87,
        activeCategories: 12,
        categories: ['Agriculture', 'Education', 'Engineering', 'Health', 'Environment', 'Technology', 'Social Sciences', 'Business', 'Natural Sciences', 'Computer Science', 'Public Health', 'Research'],
        categoryCounts: [15, 12, 8, 10, 7, 9, 6, 8, 5, 7, 4, 6],
        mostPopulated: 'Agriculture',
        mostPopulatedCount: 15,
        leastPopulated: 'Public Health',
        leastPopulatedCount: 4,
        categoryCoverage: 75,
        distributionBalance: 68
    };
    
    updateAgendaMetrics(mockData);
    updateAgendaChart(mockData);
    updateDetailedStats(mockData);
    updateProgressIndicators(mockData);
}

function exportAgendaChart() {
    // Export chart as image
    const canvas = document.getElementById('agendaChart');
    const url = canvas.toDataURL('image/png');
    const link = document.createElement('a');
    link.download = 'research-agenda-distribution.png';
    link.href = url;
    link.click();
}

function toggleAgendaFullscreen() {
    const card = document.querySelector('.agenda-distribution-card');
    if (!document.fullscreenElement) {
        card.requestFullscreen();
    } else {
        document.exitFullscreen();
    }
}

function viewDetailedReport() {
    // Open detailed report modal or navigate to report page
    alert('Detailed report feature coming soon!');
}

function downloadAgendaData() {
    // Download data as CSV
    fetch('../ajax_agenda_data.php?export=csv')
        .then(response => response.blob())
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = 'research-agenda-data.csv';
            link.click();
            window.URL.revokeObjectURL(url);
        });
}

function scheduleReport() {
    // Schedule report generation
    alert('Report scheduling feature coming soon!');
}

// SDG Modal Functions
function openSDGModal() {
    console.log('openSDGModal() called');
    
    const modal = document.getElementById('sdgAlignedModal');
    if (modal) {
        console.log('SDG Modal found, adding active class');
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        console.log('SDG Modal activated, loading SDG data');
        loadSDGData();
        populateSDGIcons();
        createSDGChart();
    } else {
        console.error('SDG Modal not found: sdgAlignedModal');
    }
}

function loadSDGData() {
    console.log('Loading SDG data...');
    // Simulate loading SDG data
    setTimeout(() => {
        console.log('SDG data loaded');
    }, 500);
}

function populateSDGIcons() {
    const sdgIconsContainer = document.getElementById('sdgIconsContainer');
    if (!sdgIconsContainer) return;
    
    // Clear existing content
    sdgIconsContainer.innerHTML = '';
    
    // SDG data with counts
    const sdgData = [
        { number: 1, name: 'NO POVERTY', count: 42, color: '#E5243B', filename: 'SDG 1 NO POVERTY.jpg' },
        { number: 2, name: 'ZERO HUNGER', count: 38, color: '#DDA63A', filename: 'SDG 2 ZERO HUNGER.jpg' },
        { number: 3, name: 'GOOD HEALTH AND WELL-BEING', count: 67, color: '#4C9F38', filename: 'SDG 3 GOOD HEALTH AND WELL-BEING.jpg' },
        { number: 4, name: 'QUALITY EDUCATION', count: 55, color: '#C5192D', filename: 'SDG 4 QUALITY EDUCATION.jpg' },
        { number: 5, name: 'GENDER EQUALITY', count: 41, color: '#FF3A21', filename: 'SDG 5 GENDER EQUALITY.jpg' },
        { number: 6, name: 'CLEAN WATER AND SANITATION', count: 36, color: '#26BDE2', filename: 'SDG 6 CLEAN WATER AND SANITATION.jpg' },
        { number: 7, name: 'AFFORDABLE AND CLEAN ENERGY', count: 35, color: '#FCC30B', filename: 'SDG 7 AFFORDABLE AND CLEAN ENERGY.jpg' },
        { number: 8, name: 'DECENT WORK AND ECONOMIC GROWTH', count: 44, color: '#A21942', filename: 'SDG 8 DECENT WORK AND ECONOMIC GROWTH.jpg' },
        { number: 9, name: 'INDUSTRY, INNOVATION AND INFRASTRUCTURE', count: 58, color: '#FD6925', filename: 'SDG 9 INDUSTRY, INNOVATION AND INFRASTRUCTURE.jpg' },
        { number: 10, name: 'REDUCED INEQUALITIES', count: 31, color: '#DD1367', filename: 'SDG 10 REDUCED INEQUALITIES.jpg' },
        { number: 11, name: 'SUSTAINABLE CITIES AND COMMUNITIES', count: 52, color: '#FD9D24', filename: 'SDG 11 SUSTAINABLE CITIES AND COMMUNITIES.jpg' },
        { number: 12, name: 'RESPONSIBLE CONSUMPTION AND PRODUCTION', count: 27, color: '#BF8B2E', filename: 'SDG 12 RESPONSIBLE CONSUMPTION AND PRODUCTION.jpg' },
        { number: 13, name: 'CLIMATE ACTION', count: 73, color: '#3F7E44', filename: 'SDG 113 CLIMATE ACTION.jpg' },
        { number: 14, name: 'LIFE BELOW WATER', count: 39, color: '#0A97D9', filename: 'SDG 14 LIFE BELOW WATER.jpg' },
        { number: 15, name: 'LIFE ON LAND', count: 48, color: '#56C02B', filename: 'SDG 15 LIFE ON LAND.jpg' },
        { number: 16, name: 'PEACE, JUSTICE AND STRONG INSTITUTIONS', count: 33, color: '#00689D', filename: 'SDG 16 PEACE, JUSTICE AND STRONG INSTITUTIONS.jpg' },
        { number: 17, name: 'PARTNERSHIP FOR THE GOALS', count: 46, color: '#19486A', filename: 'SDG 17 PARTNERSHIP FOR THE GOALS.jpg' }
    ];
    
    // Create SDG icons
    sdgData.forEach(sdg => {
        const iconElement = document.createElement('div');
        iconElement.className = 'sdg-icon-professional';
        iconElement.onclick = () => showSDGDetails(sdg.number);
        
        iconElement.innerHTML = `
            <div class="sdg-icon-wrapper-professional">
                <img src="../uploads/SDG/${sdg.filename}" 
                     alt="SDG ${sdg.number}" 
                     class="sdg-icon-img-professional"
                     onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjYwIiBoZWlnaHQ9IjYwIiBmaWxsPSIjZjNmNGY2Ii8+Cjx0ZXh0IHg9IjMwIiB5PSIzNSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjE0IiBmaWxsPSIjNjY3MDgwIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj4ke3NkZy5udW1iZXJ9PC90ZXh0Pgo8L3N2Zz4='; console.log('SDG ${sdg.number} image not found, using fallback')">
                <div class="sdg-icon-overlay-professional">
                    <span class="sdg-icon-number-professional">${sdg.number}</span>
                    <span class="sdg-icon-count-professional">${sdg.count}</span>
                </div>
            </div>
        `;
        
        sdgIconsContainer.appendChild(iconElement);
    });
    
    console.log('SDG icons populated with', sdgData.length, 'compact items');
}

function createCompletedChart() {
    // Check if Chart.js is loaded
    if (typeof Chart === 'undefined') {
        console.error('Chart.js is not loaded for completed chart');
        return;
    }
    
    const ctx = document.getElementById('completedChartModal');
    if (!ctx) {
        console.error('Completed chart canvas not found');
        return;
    }
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Completed Projects',
                data: [45, 52, 48, 61, 58, 67, 72, 69, 75, 82, 78, 87],
                borderColor: '#22c55e',
                backgroundColor: 'rgba(34, 197, 94, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                title: {
                    display: true,
                    text: 'Monthly Completion Trends',
                    font: {
                        size: 16,
                        weight: 'bold'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        color: '#64748b'
                    }
                },
                x: {
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        color: '#64748b'
                    }
                }
            }
        }
    });
    
    console.log('Completed chart created successfully');
}

function createSDGChart() {
    // Check if Chart.js is loaded
    if (typeof Chart === 'undefined') {
        console.error('Chart.js is not loaded for SDG chart');
        return;
    }
    
    const ctx = document.getElementById('sdgChartModal');
    if (!ctx) {
        console.error('SDG chart canvas not found');
        return;
    }
    
    // SDG data for the chart
    const sdgChartData = {
        labels: ['SDG 1', 'SDG 2', 'SDG 3', 'SDG 4', 'SDG 5', 'SDG 6', 'SDG 7', 'SDG 8', 'SDG 9', 'SDG 10', 'SDG 11', 'SDG 12', 'SDG 13', 'SDG 14', 'SDG 15', 'SDG 16', 'SDG 17'],
        datasets: [{
            label: 'Research Projects',
            data: [45, 82, 67, 89, 34, 56, 78, 43, 61, 29, 52, 38, 71, 26, 48, 33, 41],
            backgroundColor: [
                '#E6242E', '#DDA63A', '#4C9F38', '#C5192D', '#FF3A21', '#26BDE2', '#FCC30B', '#A21942',
                '#FD6925', '#DD1367', '#F99D26', '#BF8B2E', '#3F7E44', '#0A97D9', '#56C02B', '#00689D', '#1A4876'
            ],
            borderColor: '#ffffff',
            borderWidth: 2
        }]
    };
    
    new Chart(ctx, {
        type: 'bar',
        data: sdgChartData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: 'SDG Aligned Research Distribution',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    color: '#1e293b'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `SDG ${context.label}: ${context.parsed.y} research projects`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        color: '#64748b'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#64748b'
                    }
                }
            }
        }
    });
    
    console.log('SDG chart created successfully');
}

// Modal Functions
function openSDGModal() {
    console.log('openSDGModal() called');
    const modal = document.getElementById('sdgAlignedModal');
    if (modal) {
        modal.style.display = 'flex';
        modal.classList.add('active');
        console.log('SDG Modal found, adding active class');
        
        // Load SDG data when modal opens
        setTimeout(() => {
            console.log('SDG Modal activated, loading SDG data');
            populateSDGIcons();
            createSDGChart();
            createCompletedChart();
        }, 100);
    } else {
        console.error('SDG Modal not found');
    }
}

function openModal(modalId) {
    console.log('openModal() called with:', modalId);
    const modal = document.getElementById(modalId + 'Modal');
    if (modal) {
        modal.style.display = 'flex';
        modal.classList.add('active');
        console.log(modalId + ' Modal opened');
        
        // Initialize charts when modal opens
        if (modalId === 'completed') {
            setTimeout(() => {
                createCompletedChart();
            }, 100);
        }
    } else {
        console.error(modalId + ' Modal not found');
    }
}

function closeModal(modalId) {
    console.log('closeModal() called with:', modalId);
    const modal = document.getElementById(modalId + 'Modal');
    if (modal) {
        modal.style.display = 'none';
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
        console.log(modalId + ' Modal closed');
    } else {
        console.error(modalId + ' Modal not found');
    }
}

// SDG Action Button Functions
function openSDGImpactReport() {
    console.log('Opening SDG Impact Report...');
    window.open('impact-reports.php', '_blank');
}

function openSDGAnalytics() {
    console.log('Opening SDG Analytics...');
    window.open('sdg-analytics.php', '_blank');
}

function openAlignmentGuidelines() {
    console.log('Opening Alignment Guidelines...');
    window.open('alignment-guidelines.php', '_blank');
}

function openSDGResearchFilter() {
    console.log('Opening SDG Research Filter...');
    window.open('research-filter.php', '_blank');
}

function toggleModalFullscreen(modalId) {
    try {
        const modal = document.getElementById(modalId + 'Modal');
        if (!modal) {
            console.error('Modal not found:', modalId + 'Modal');
            return;
        }
        
        if (!document.fullscreenElement) {
            // Request fullscreen
            if (modal.requestFullscreen) {
                modal.requestFullscreen().catch(err => {
                    console.log(`Error attempting to enable fullscreen: ${err.message}`);
                });
            } else if (modal.webkitRequestFullscreen) { /* Safari */
                modal.webkitRequestFullscreen();
            } else if (modal.msRequestFullscreen) { /* IE11 */
                modal.msRequestFullscreen();
            } else {
                console.log('Fullscreen API not supported');
            }
        } else {
            // Exit fullscreen
            if (document.exitFullscreen) {
                document.exitFullscreen();
            } else if (document.webkitExitFullscreen) { /* Safari */
                document.webkitExitFullscreen();
            } else if (document.msExitFullscreen) { /* IE11 */
                document.msExitFullscreen();
            }
        }
    } catch (error) {
        console.error('Error in toggleModalFullscreen:', error);
    }
}

function toggleSDGModalFullscreen() {
    console.log('toggleSDGModalFullscreen called');
    try {
        const modal = document.getElementById('sdgAlignedModal');
        const modalContent = document.getElementById('sdgModalContent');
        
        console.log('Modal elements:', modal, modalContent);
        
        if (!modal || !modalContent) {
            console.error('SDG Modal elements not found');
            return;
        }
        
        // Check if currently in fullscreen
        const isFullscreen = modal.classList.contains('sdg-modal-fullscreen');
        console.log('Current fullscreen state:', isFullscreen);
        
        if (!isFullscreen) {
            console.log('Entering fullscreen mode');
            // Ensure modal is visible first
            modal.style.display = 'flex';
            modal.classList.add('active');
            
            // Use CSS fullscreen for simplicity
            modal.classList.add('sdg-modal-fullscreen');
            modalContent.classList.add('sdg-modal-fullscreen');
            document.body.style.overflow = 'hidden';
        } else {
            console.log('Exiting fullscreen mode');
            // Exit fullscreen
            modal.classList.remove('sdg-modal-fullscreen');
            modalContent.classList.remove('sdg-modal-fullscreen');
            document.body.style.overflow = 'auto';
        }
    } catch (error) {
        console.error('Error in toggleSDGModalFullscreen:', error);
    }
}

// Completed Modal fullscreen function
function toggleCompletedModalFullscreen() {
    console.log('toggleCompletedModalFullscreen called');
    try {
        const modal = document.getElementById('completedModal');
        const modalContent = document.getElementById('completedModalContent');
        
        console.log('Modal elements:', modal, modalContent);
        
        if (!modal || !modalContent) {
            console.error('Completed Modal elements not found');
            return;
        }
        
        // Check if currently in fullscreen
        const isFullscreen = modal.classList.contains('completed-modal-fullscreen');
        console.log('Current fullscreen state:', isFullscreen);
        
        if (!isFullscreen) {
            console.log('Entering fullscreen mode');
            // Ensure modal is visible first
            modal.style.display = 'flex';
            modal.classList.add('active');
            
            // Use CSS fullscreen for simplicity
            modal.classList.add('completed-modal-fullscreen');
            modalContent.classList.add('completed-modal-fullscreen');
            document.body.style.overflow = 'hidden';
        } else {
            console.log('Exiting fullscreen mode');
            // Exit fullscreen
            modal.classList.remove('completed-modal-fullscreen');
            modalContent.classList.remove('completed-modal-fullscreen');
            document.body.style.overflow = 'auto';
        }
    } catch (error) {
        console.error('Error in toggleCompletedModalFullscreen:', error);
    }
}

// Completed Modal button handlers
function openCompletedArchive() {
    window.open('completed-archive.php', '_blank');
}

function openCompletionAnalytics() {
    window.open('completion-analytics.php', '_blank');
}

function openSuccessStories() {
    window.open('success-stories.php', '_blank');
}

function openCompletedFilter() {
    window.open('completed-filter.php', '_blank');
}

function toggleFullscreen(modalId) {
    try {
        const modal = document.getElementById(modalId + 'Modal');
        if (!modal) {
            console.error('Modal not found:', modalId + 'Modal');
            return;
        }
        
        if (!document.fullscreenElement) {
            // Request fullscreen
            if (modal.requestFullscreen) {
                modal.requestFullscreen().catch(err => {
                    console.log(`Error attempting to enable fullscreen: ${err.message}`);
                });
            } else if (modal.webkitRequestFullscreen) { /* Safari */
                modal.webkitRequestFullscreen();
            } else if (modal.msRequestFullscreen) { /* IE11 */
                modal.msRequestFullscreen();
            } else {
                console.log('Fullscreen API not supported');
            }
        } else {
            // Exit fullscreen
            if (document.exitFullscreen) {
                document.exitFullscreen();
            } else if (document.webkitExitFullscreen) { /* Safari */
                document.webkitExitFullscreen();
            } else if (document.msExitFullscreen) { /* IE11 */
                document.msExitFullscreen();
            }
        }
    } catch (error) {
        console.error('Error in toggleFullscreen:', error);
    }
}

function fetchTotalResearchData() {
    console.log('Starting fetchTotalResearchData...');
    
    fetch('../ajax_research_categories.php')
        .then(response => {
            console.log('Response status:', response.status);
            console.log('Response headers:', response.headers);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Research data received:', data);
            
            if (data.success) {
                console.log('Updating category cards with data:', data.categories);
                updateCategoryCards(data.categories);
                
                console.log('Updating pie chart with data:', data.categories);
                updatePieChart(data.categories);
                
                console.log('Updating summary stats with data:', data.summary);
                updateSummaryStats(data.summary);
            } else {
                console.error('Server error:', data.error);
                // Fallback to mock data
                updateWithMockData();
            }
        })
        .catch(error => {
            console.error('Error fetching research data:', error);
            console.error('Error details:', error.message);
            console.error('Error stack:', error.stack);
            // Fallback to mock data
            updateWithMockData();
        });
}

function updateCategoryCards(categories) {
    const categoryData = {
        pedagogical: categories.pedagogical || { count: 0, percentage: 0, isOverpopulated: false, isHigh: false, isLow: false },
        agriculture: categories.agriculture || { count: 0, percentage: 0, isOverpopulated: false, isHigh: false, isLow: false },
        biodiversity: categories.biodiversity || { count: 0, percentage: 0, isOverpopulated: false, isHigh: false, isLow: false },
        education: categories.education || { count: 0, percentage: 0, isOverpopulated: false, isHigh: false, isLow: false },
        institutional: categories.institutional || { count: 0, percentage: 0, isOverpopulated: false, isHigh: false, isLow: false }
    };
    
    // Update each category card
    Object.keys(categoryData).forEach(category => {
        const data = categoryData[category];
        const card = document.querySelector(`[data-category="${category}"]`);
        
        if (card) {
            // Update count
            const countElement = card.querySelector(`#${category}-count`);
            if (countElement) {
                countElement.textContent = data.count;
            }
            
            // Update percentage
            const percentageElement = card.querySelector(`#${category}-percentage`);
            if (percentageElement) {
                percentageElement.textContent = `${data.percentage}%`;
            }
            
            // Update progress bar
            const progressElement = card.querySelector(`#${category}-progress`);
            if (progressElement) {
                progressElement.style.width = `${data.percentage}%`;
            }
            
            // Add overpopulation indicators
            card.classList.remove('overpopulated', 'high-population', 'low-population');
            if (data.isOverpopulated) {
                card.classList.add('overpopulated');
                addOverpopulationBadge(card, 'OVERPOPULATED');
            } else if (data.isHigh) {
                card.classList.add('high-population');
                addOverpopulationBadge(card, 'HIGH');
            } else if (data.isLow) {
                card.classList.add('low-population');
                addOverpopulationBadge(card, 'LOW');
            }
            
            // Update progress bar class
            const progressContainer = card.querySelector('.category-progress');
            if (progressContainer) {
                progressContainer.classList.remove('overpopulated', 'high-population', 'low-population');
                if (data.isOverpopulated) {
                    progressContainer.classList.add('overpopulated');
                } else if (data.isHigh) {
                    progressContainer.classList.add('high-population');
                } else if (data.isLow) {
                    progressContainer.classList.add('low-population');
                }
            }
        }
    });
}

// Add overpopulation badge to category card
function addOverpopulationBadge(card, text) {
    // Remove existing badge
    const existingBadge = card.querySelector('.overpopulation-badge, .high-population-badge, .low-population-badge');
    if (existingBadge) {
        existingBadge.remove();
    }
    
    // Create new badge
    const badge = document.createElement('span');
    badge.className = text.toLowerCase() + '-badge';
    badge.textContent = text;
    
    // Add to card
    card.appendChild(badge);
}

function updatePieChart(categories) {
    // Check if Chart.js is loaded
    if (typeof Chart === 'undefined') {
        console.error('Chart.js is not loaded');
        return;
    }
    
    const ctx = document.getElementById('researchPieChart');
    if (!ctx) {
        console.error('Pie chart canvas not found');
        return;
    }
    
    const chartCtx = ctx.getContext('2d');
    
    // Destroy existing chart if it exists
    if (window.researchPieChartInstance) {
        window.researchPieChartInstance.destroy();
    }
    
    const chartData = {
        labels: [
            'Pedagogical Innovation and Teacher Development',
            'Smart Agriculture and Sustainable Crop Production',
            'Biodiversity and Ecosystem Conservation',
            'Inclusive Education and Community Awareness',
            'Institutional Development and Resource Mapping'
        ],
        datasets: [{
            data: [
                categories.pedagogical?.count || 0,
                categories.agriculture?.count || 0,
                categories.biodiversity?.count || 0,
                categories.education?.count || 0,
                categories.institutional?.count || 0
            ],
            backgroundColor: [
                '#10b981',
                '#3b82f6',
                '#f59e0b',
                '#ef4444',
                '#8b5cf6'
            ],
            borderColor: '#ffffff',
            borderWidth: 3,
            hoverOffset: 4
        }]
    };
    
    const config = {
        type: 'pie',
        data: chartData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false // We're using custom legend
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed || 0;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            return `${label}: ${value} theses (${percentage}%)`;
                        }
                    }
                }
            },
            animation: {
                animateScale: true,
                animateRotate: true
            }
        }
    };
    
    try {
        window.researchPieChartInstance = new Chart(chartCtx, config);
        console.log('Pie chart created successfully');
    } catch (error) {
        console.error('Error creating pie chart:', error);
    }
}

function updateSummaryStats(summary) {
    // Update total theses count
    document.getElementById('total-theses-count').textContent = summary.totalTheses || 0;
    
    // Update categories covered
    const coveredCount = Object.values(summary.categories || {}).filter(cat => cat.count > 0).length;
    document.getElementById('categories-covered').textContent = `${coveredCount}/5`;
    
    // Update most active category
    document.getElementById('most-active-category').textContent = summary.mostActiveCategory || '-';
}

function updateWithMockData() {
    const mockCategories = {
        pedagogical: { count: 23, percentage: 28.8 },
        agriculture: { count: 18, percentage: 22.5 },
        biodiversity: { count: 15, percentage: 18.8 },
        education: { count: 12, percentage: 15.0 },
        institutional: { count: 12, percentage: 15.0 }
    };
    
    const mockSummary = {
        totalTheses: 80,
        categories: mockCategories,
        mostActiveCategory: 'Pedagogical Innovation'
    };
    
    updateCategoryCards(mockCategories);
    updatePieChart(mockCategories);
    updateSummaryStats(mockSummary);
}

// Initialize all data fetching on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded, initializing data...');
    
    // Load analytics data first
    loadAnalyticsData();
    
    // Load agenda data
    fetchAgendaData();
    
    // Initialize modal listeners
    initializeModalListeners();
    
    // Auto-open total research modal if needed
    autoOpenTotalResearchModal();
});

// Initialize modal listeners
function initializeModalListeners() {
    // Modal listeners are now handled by direct onclick attributes
    console.log('Modal listeners initialized');
}

// Total Research Overview Functions
function openTotalResearchModal() {
    console.log('openTotalResearchModal() called');
    
    const modal = document.getElementById('totalResearchModal');
    if (modal) {
        console.log('Modal found, adding active class');
        modal.style.display = 'flex';
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        console.log('Modal activated, calling fetchTotalResearchData');
        fetchTotalResearchData();
    } else {
        console.error('Modal not found: totalResearchModal');
    }
}

// Funding Modal fullscreen function
function toggleFundingModalFullscreen() {
    console.log('toggleFundingModalFullscreen called');
    try {
        const modal = document.getElementById('fundingModal');
        const modalContent = document.getElementById('fundingModalContent');
        
        console.log('Modal elements:', modal, modalContent);
        
        if (!modal || !modalContent) {
            console.error('Funding Modal elements not found');
            return;
        }
        
        // Check if currently in fullscreen
        const isFullscreen = modal.classList.contains('funding-modal-fullscreen');
        console.log('Current fullscreen state:', isFullscreen);
        
        if (!isFullscreen) {
            console.log('Entering fullscreen mode');
            // Ensure modal is visible first
            modal.style.display = 'flex';
            modal.classList.add('active');
            
            // Use CSS fullscreen for simplicity
            modal.classList.add('funding-modal-fullscreen');
            modalContent.classList.add('funding-modal-fullscreen');
            document.body.style.overflow = 'hidden';
        } else {
            console.log('Exiting fullscreen mode');
            // Exit fullscreen
            modal.classList.remove('funding-modal-fullscreen');
            modalContent.classList.remove('funding-modal-fullscreen');
            document.body.style.overflow = 'auto';
        }
    } catch (error) {
        console.error('Error in toggleFundingModalFullscreen:', error);
    }
}

// Funding Action Button Functions
function openFundingDatabase() {
    console.log('Opening Funding Database...');
    window.open('funding-database.php', '_blank');
}

function openFundingAnalytics() {
    console.log('Opening Funding Analytics...');
    window.open('funding-analytics.php', '_blank');
}

function openGrantApplications() {
    console.log('Opening Grant Applications...');
    window.open('grant-applications.php', '_blank');
}

function openFundingOpportunities() {
    console.log('Opening Funding Opportunities...');
    window.open('funding-opportunities.php', '_blank');
}

function openFundingModal() {
    console.log('openFundingModal() called');
    
    const modal = document.getElementById('fundingModal');
    if (modal) {
        console.log('Modal found, adding active class');
        modal.style.display = 'flex';
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        console.log('Modal activated, creating funding chart');
        setTimeout(() => {
            createFundingChart();
        }, 100);
    } else {
        console.error('Modal not found: fundingModal');
    }
}

function createFundingChart() {
    // Check if Chart.js is loaded
    if (typeof Chart === 'undefined') {
        console.error('Chart.js is not loaded for funding chart');
        return;
    }
    
    const ctx = document.getElementById('fundingChartModal');
    if (!ctx) {
        console.error('Funding chart canvas not found');
        return;
    }
    
    // Funding data for the chart
    const fundingChartData = {
        labels: ['DOST Grants', 'University Fund', 'Private Sector', 'International Grants'],
        datasets: [{
            label: 'Funding Amount (Million ₱)',
            data: [18.5, 12.3, 8.7, 5.7],
            backgroundColor: [
                '#f59e0b', '#d97706', '#b45309', '#92400e'
            ],
            borderColor: '#ffffff',
            borderWidth: 2
        }]
    };
    
    new Chart(ctx, {
        type: 'bar',
        data: fundingChartData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                title: {
                    display: true,
                    text: 'Funding Distribution by Source',
                    font: {
                        size: 16,
                        weight: 'bold'
                    },
                    color: '#1e293b'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.label}: ₱${context.parsed.y}M (${context.raw.percentage || ''})`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    },
                    ticks: {
                        color: '#64748b',
                        callback: function(value) {
                            return '₱' + value + 'M';
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#64748b'
                    }
                }
            }
        }
    });
    
    console.log('Funding chart created successfully');
}

// Load analytics data function
function loadAnalyticsData() {
    console.log('Loading analytics data...');
    
    fetch('../ajax_analytics.php')
        .then(response => {
            console.log('Analytics response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Analytics data received:', data);
            if (data) {
                updateAnalyticsDisplay(data);
            }
        })
        .catch(error => {
            console.error('Error loading analytics:', error);
            // Use fallback data
            const fallbackData = getFallbackAnalyticsData();
            updateAnalyticsDisplay(fallbackData);
        });
}

// Update analytics display with real data
function updateAnalyticsDisplay(data) {
    console.log('Updating analytics display with data:', data);
    
    // Update total theses
    const totalThesesElement = document.getElementById('totalTheses');
    if (totalThesesElement) {
        totalThesesElement.textContent = data.totalTheses || 0;
        console.log('Updated totalTheses to:', data.totalTheses || 0);
    }
    
    // Update ongoing research
    const ongoingElement = document.getElementById('ongoingResearch');
    if (ongoingElement) {
        ongoingElement.textContent = data.ongoingResearch || 0;
        console.log('Updated ongoingResearch to:', data.ongoingResearch || 0);
    }
    
    // Update completed research
    const completedElement = document.getElementById('completedResearch');
    if (completedElement) {
        completedElement.textContent = data.completedResearch || 0;
        console.log('Updated completedResearch to:', data.completedResearch || 0);
    }
    
    // Update total funding
    const fundingElement = document.getElementById('totalFunding');
    if (fundingElement) {
        fundingElement.textContent = formatCurrency(data.totalFunding || 0);
        console.log('Updated totalFunding to:', formatCurrency(data.totalFunding || 0));
    }
    
    // Update other analytics elements
    updateAnalyticsCharts(data);
    updateAnalyticsProgress(data);
}

// Format currency for display
function formatCurrency(amount) {
    return '₱' + parseFloat(amount).toLocaleString('en-PH', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}

// Get fallback analytics data
function getFallbackAnalyticsData() {
    return {
        totalTheses: 0,
        ongoingResearch: 0,
        completedResearch: 0,
        totalFunding: 0,
        yearlyData: {},
        sdgData: {},
        fundingByThesis: [],
        progressData: []
    };
}

// Update analytics charts
function updateAnalyticsCharts(data) {
    // Update any chart elements if they exist
    const chartElements = document.querySelectorAll('[data-chart]');
    chartElements.forEach(element => {
        const chartType = element.getAttribute('data-chart');
        if (chartType && data[chartType]) {
            // Update chart with data
            updateChart(element, data[chartType]);
        }
    });
}

// Update analytics progress
function updateAnalyticsProgress(data) {
    if (data.progressData && data.progressData.length > 0) {
        data.progressData.forEach(item => {
            const progressElement = document.getElementById(`progress-${item.title.toLowerCase().replace(/\s+/g, '-')}`);
            if (progressElement) {
                const percentage = (item.completed / item.total) * 100;
                progressElement.style.width = percentage + '%';
                progressElement.setAttribute('aria-valuenow', percentage);
            }
        });
    }
}

// Update individual chart
function updateChart(element, data) {
    // Implementation depends on chart library being used
    if (element.chart) {
        element.chart.data = data;
        element.chart.update();
    }
}
function openThesisModal(thesisId, sdgId) {
    console.log('Opening thesis modal for:', thesisId, 'SDG:', sdgId);
    currentThesis = thesisId;
    const modal = document.getElementById('thesisModal');
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        console.log('Modal found and activated');
        populateThesisModal(thesisId, sdgId);
    } else {
        console.error('Thesis modal not found!');
    }
}

function closeThesisModal() {
    const modal = document.getElementById('thesisModal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
        currentThesis = null;
    }
}

function populateThesisModal(thesisId, sdgId) {
    // Fetch real thesis data from database
    fetch(`../ajax_thesis_doi.php?thesis_id=${thesisId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Use real data from database
                populateModalWithRealData(data, sdgId);
            } else {
                // Fallback to mock data
                populateModalWithMockData(thesisId, sdgId);
            }
        })
        .catch(error => {
            console.error('Error fetching thesis data:', error);
            // Fallback to mock data
            populateModalWithMockData(thesisId, sdgId);
        });
}

function populateModalWithRealData(data, sdgId) {
    // Get SDG name
    const sdgNames = {
        1: "No Poverty", 2: "Zero Hunger", 3: "Good Health", 4: "Quality Education",
        5: "Gender Equality", 6: "Clean Water", 7: "Clean Energy", 8: "Economic Growth",
        9: "Industry Innovation", 10: "Reduced Inequalities", 11: "Sustainable Cities",
        12: "Responsible Consumption", 13: "Climate Action", 14: "Life Below Water",
        15: "Life on Land", 16: "Peace Justice", 17: "Partnerships"
    };
    
    // Generate additional mock data for the modal
    const departments = ['Environmental Science', 'Engineering', 'Social Sciences', 'Research Institute', 'Public Health', 'Agricultural Sciences', 'Computer Science', 'Business Administration'];
    
    // Determine status based on year_completed
    const currentYear = new Date().getFullYear();
    const yearCompleted = data.year_completed;
    let status = 'Completed';
    if (!yearCompleted || yearCompleted > currentYear) {
        status = 'On-Going';
    }
    
    // Populate modal fields with real data from faculty_research
    document.getElementById('modalTitle').textContent = data.title;
    document.getElementById('modalStatus').textContent = status;
    document.getElementById('modalDate').textContent = yearCompleted ? `${yearCompleted}` : 'No Date';
    document.getElementById('modalSDG').textContent = `SDG ${sdgId}: ${sdgNames[sdgId]}`;
    
    // Use real author data from database
    const authorInfo = data.author || data.researcher_s || data.project_lead || 'Unknown Author';
    document.getElementById('modalAuthor').textContent = authorInfo;
    document.getElementById('modalDepartment').textContent = departments[Math.floor(Math.random() * departments.length)];
    document.getElementById('modalResearchType').textContent = data.source === 'published' ? 'Published Research' : 'Faculty Research';
    
    // Use real funding data from database
    const funding = data.funds || 0;
    document.getElementById('modalFunding').textContent = funding > 0 ? `₱${funding.toLocaleString()}` : 'No funding data';
    document.getElementById('modalFundingSource').textContent = data.funding || data.funding_agency || 'Unknown Agency';
    document.getElementById('modalDuration').textContent = `${Math.floor(Math.random() * 24) + 12} months`;
    document.getElementById('modalBudgetUtilization').textContent = `${Math.floor(Math.random() * 30) + 70}%`;
    
    // Metrics
    document.getElementById('modalSimilarity').textContent = `${Math.floor(Math.random() * 20) + 75}%`;
    document.getElementById('modalCitations').textContent = Math.floor(Math.random() * 50) + 5;
    document.getElementById('modalDownloads').textContent = Math.floor(Math.random() * 500) + 100;
    document.getElementById('modalImpact').textContent = (Math.random() * 2 + 3).toFixed(1);
    
    // Use real abstract from database
    const abstract = data.abstract || 'No abstract available for this thesis.';
    document.getElementById('modalAbstract').textContent = abstract;
    
    // SDG Context (extended) - use real abstract and SDG mapping
    const sdgContext = `This research addresses specific challenges and opportunities for implementing SDG ${sdgId} (${sdgNames[sdgId]}) in the Philippine context. ${data.sdg_map ? 'This thesis is aligned with: ' + data.sdg_map + '.' : ''} The research methodology incorporates participatory approaches, ensuring community ownership and sustainability of interventions. Key findings indicate that successful implementation requires multi-stakeholder collaboration, adequate resource allocation, and continuous monitoring mechanisms. Recommendations include policy reforms, capacity building programs, and enhanced coordination mechanisms.`;
    document.getElementById('modalSDGContext').textContent = sdgContext;
    
    console.log('Populated modal with real faculty research data:', data, 'Status:', status);
}

function populateModalWithMockData(thesisId, sdgId) {
    // Fallback to original mock data population
    const allTheses = generateMockThesisData(sdgId);
    const thesis = allTheses.find(t => t.id === thesisId);
    
    if (!thesis) return;
    
    // Get SDG name
    const sdgNames = {
        1: "No Poverty", 2: "Zero Hunger", 3: "Good Health", 4: "Quality Education",
        5: "Gender Equality", 6: "Clean Water", 7: "Clean Energy", 8: "Economic Growth",
        9: "Industry Innovation", 10: "Reduced Inequalities", 11: "Sustainable Cities",
        12: "Responsible Consumption", 13: "Climate Action", 14: "Life Below Water",
        15: "Life on Land", 16: "Peace Justice", 17: "Partnerships"
    };
    
    // Generate additional mock data for the modal
    const authors = ['Dr. Maria Santos', 'Prof. Juan Reyes', 'Dr. Elena Cruz', 'Dr. Roberto Garcia', 'Prof. Anna Lee'];
    const departments = ['Environmental Science', 'Engineering', 'Social Sciences', 'Research Institute', 'Public Health'];
    const fundingSources = ['DOST', 'CHED', 'Private Sector', 'University', 'International Grants'];
    
    // Populate modal fields
    document.getElementById('modalTitle').textContent = thesis.title;
    document.getElementById('modalStatus').textContent = thesis.status;
    document.getElementById('modalDate').textContent = thesis.date;
    document.getElementById('modalSDG').textContent = `SDG ${sdgId}: ${sdgNames[sdgId]}`;
    
    document.getElementById('modalAuthor').textContent = authors[Math.floor(Math.random() * authors.length)];
    document.getElementById('modalDepartment').textContent = departments[Math.floor(Math.random() * departments.length)];
    document.getElementById('modalResearchType').textContent = Math.random() > 0.5 ? 'Applied Research' : 'Basic Research';
    
    const funding = Math.floor(Math.random() * 200000) + 50000;
    document.getElementById('modalFunding').textContent = `₱${funding.toLocaleString()}`;
    document.getElementById('modalFundingSource').textContent = fundingSources[Math.floor(Math.random() * fundingSources.length)];
    document.getElementById('modalDuration').textContent = `${Math.floor(Math.random() * 24) + 12} months`;
    document.getElementById('modalBudgetUtilization').textContent = `${Math.floor(Math.random() * 30) + 70}%`;
    
    // Metrics
    document.getElementById('modalSimilarity').textContent = `${thesis.similarity}%`;
    document.getElementById('modalCitations').textContent = Math.floor(Math.random() * 50) + 5;
    document.getElementById('modalDownloads').textContent = Math.floor(Math.random() * 500) + 100;
    document.getElementById('modalImpact').textContent = (Math.random() * 2 + 3).toFixed(1);
    
    // Abstract
    const abstracts = [
        `This comprehensive research addresses critical challenges in achieving SDG ${sdgId} targets through innovative methodologies and community engagement strategies. The study employs mixed-methods approach combining quantitative analysis with qualitative insights from stakeholders across multiple sectors.`,
        `Our investigation into SDG ${sdgId} implementation reveals significant gaps between policy frameworks and practical applications. Through extensive fieldwork and data analysis, we identify key barriers and propose evidence-based solutions for sustainable development.`,
        `This thesis presents a novel framework for monitoring and evaluating progress towards SDG ${sdgId} objectives. The research integrates advanced data analytics with traditional assessment methods to provide more accurate and timely insights into development outcomes.`
    ];
    document.getElementById('modalAbstract').textContent = abstracts[Math.floor(Math.random() * abstracts.length)];
    
    // SDG Context (extended)
    document.getElementById('modalSDGContext').textContent = `${thesis.sdgContext} The research methodology incorporates participatory approaches, ensuring community ownership and sustainability of interventions. Key findings indicate that successful implementation requires multi-stakeholder collaboration, adequate resource allocation, and continuous monitoring mechanisms. Recommendations include policy reforms, capacity building programs, and enhanced coordination mechanisms.`;
    
    console.log('Populated modal with mock data for thesis:', thesisId);
}

function viewThesisDOI(thesisId) {
    console.log('Opening DOI for thesis:', thesisId);
    
    // Fetch real DOI from database
    fetch(`ajax_thesis_doi.php?thesis_id=${thesisId}`)
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('DOI response:', data);
            if (data.success && data.doi) {
                if (data.real_doi) {
                    // Open real DOI in new tab
                    const doiUrl = data.doi.startsWith('http') ? data.doi : `https://doi.org/${data.doi}`;
                    console.log('Opening real DOI URL:', doiUrl);
                    window.open(doiUrl, '_blank');
                } else {
                    // Show placeholder DOI information
                    showPlaceholderDOIInfo(data.doi, data.title);
                }
            } else {
                // Fallback to placeholder DOI
                const placeholderDOI = `TAU-RESEARCH-${new Date().getFullYear()}-${thesisId}`;
                showPlaceholderDOIInfo(placeholderDOI, 'Thesis');
            }
        })
        .catch(error => {
            console.error('Error fetching DOI:', error);
            // Fallback to placeholder DOI
            const placeholderDOI = `TAU-RESEARCH-${new Date().getFullYear()}-${thesisId}`;
            showPlaceholderDOIInfo(placeholderDOI, 'Thesis');
        });
}

function viewDOI() {
    if (!currentThesis) {
        console.error('No current thesis selected');
        return;
    }
    
    console.log('Opening DOI for current thesis:', currentThesis);
    
    // Fetch real DOI from database for current thesis
    fetch(`ajax_thesis_doi.php?thesis_id=${currentThesis}`)
        .then(response => {
            console.log('Response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('DOI response:', data);
            if (data.success && data.doi) {
                if (data.real_doi) {
                    // Open real DOI in new tab
                    const doiUrl = data.doi.startsWith('http') ? data.doi : `https://doi.org/${data.doi}`;
                    console.log('Opening real DOI URL:', doiUrl);
                    window.open(doiUrl, '_blank');
                    console.log('Opened real DOI:', data.doi, 'Source:', data.source);
                } else {
                    // Show placeholder DOI information
                    showPlaceholderDOIInfo(data.doi, data.title);
                }
            } else {
                // Fallback to placeholder DOI
                const placeholderDOI = `TAU-RESEARCH-${new Date().getFullYear()}-${currentThesis}`;
                showPlaceholderDOIInfo(placeholderDOI, 'Thesis');
            }
        })
        .catch(error => {
            console.error('Error fetching DOI:', error);
            // Fallback to placeholder DOI
            const placeholderDOI = `TAU-RESEARCH-${new Date().getFullYear()}-${currentThesis}`;
            showPlaceholderDOIInfo(placeholderDOI, 'Thesis');
        });
}

function showPlaceholderDOIInfo(doi, title) {
    // Create a modal or alert to show placeholder DOI information
    const message = `
        DOI Information for: ${title}
        
        Research ID: ${doi}
        
        Note: This is a placeholder identifier for internal tracking.
        This research has not been assigned a formal DOI yet.
        
        For access to this research, please contact:
        Tarlac Agricultural University
        Research and Development Office
    `;
    
    // Create a modal dialog
    const modal = document.createElement('div');
    modal.style.cssText = `
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        z-index: 10000;
        max-width: 500px;
        border: 2px solid #10b981;
    `;
    
    modal.innerHTML = `
        <h3 style="color: #10b981; margin-top: 0;">DOI Information</h3>
        <pre style="background: #f3f4f6; padding: 15px; border-radius: 5px; white-space: pre-wrap; font-family: monospace; font-size: 14px;">${message}</pre>
        <button onclick="this.parentElement.remove()" style="background: #10b981; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-top: 15px;">Close</button>
    `;
    
    // Add overlay
    const overlay = document.createElement('div');
    overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 9999;
    `;
    overlay.onclick = () => {
        modal.remove();
        overlay.remove();
    };
    
    document.body.appendChild(overlay);
    document.body.appendChild(modal);
}

function downloadThesis(thesisId) {
    // Simulate download
    alert('Download functionality would be implemented here. The PDF would be downloaded.');
}

function shareThesis() {
    // Simulate share functionality
    if (navigator.share) {
        navigator.share({
            title: 'Research Thesis',
            text: 'Check out this research on sustainable development goals',
            url: window.location.href
        });
    } else {
        // Fallback for browsers that don't support Web Share API
        const dummy = document.createElement('input');
        document.body.appendChild(dummy);
        dummy.value = window.location.href;
        dummy.select();
        document.execCommand('copy');
        document.body.removeChild(dummy);
        alert('Link copied to clipboard!');
    }
}

// Fullscreen change event listeners
document.addEventListener('fullscreenchange', () => {
    console.log('Fullscreen state changed:', document.fullscreenElement);
    
    // Handle SDG modal fullscreen changes
    const sdgModal = document.getElementById('sdgAlignedModal');
    const sdgModalContent = document.getElementById('sdgModalContent');
    if (sdgModal && sdgModalContent) {
        if (document.fullscreenElement === sdgModal) {
            sdgModal.classList.add('sdg-modal-fullscreen');
            sdgModalContent.classList.add('sdg-modal-fullscreen');
            document.body.style.overflow = 'hidden';
        } else {
            sdgModal.classList.remove('sdg-modal-fullscreen');
            sdgModalContent.classList.remove('sdg-modal-fullscreen');
            document.body.style.overflow = 'auto';
        }
    }
    
    // Handle Completed modal fullscreen changes
    const completedModal = document.getElementById('completedModal');
    const completedModalContent = document.getElementById('completedModalContent');
    if (completedModal && completedModalContent) {
        if (document.fullscreenElement === completedModal) {
            completedModal.classList.add('completed-modal-fullscreen');
            completedModalContent.classList.add('completed-modal-fullscreen');
            document.body.style.overflow = 'hidden';
        } else {
            completedModal.classList.remove('completed-modal-fullscreen');
        }
    }
});

// Close modal when clicking outside
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal-overlay')) {
        const modal = e.target.closest('.modal');
        if (modal) {
            const modalId = modal.id.replace('Modal', '');
            closeModal(modalId);
        }
    }
});

// Close modal with Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        const activeModal = document.querySelector('.modal.active');
        if (activeModal) {
            const modalId = activeModal.id.replace('Modal', '');
            closeModal(modalId);
        }
    }
});

function populateSDGModal() {
    const sdgGrid = document.querySelector('.sdg-grid-compact');
    if (!sdgGrid) return;
    
    // SDG image filenames with full names
    const sdgData = [
        { id: 1, name: 'No Poverty', image: 'SDG 1 NO POVERTY.jpg' },
        { id: 2, name: 'Zero Hunger', image: 'SDG 2 ZERO HUNGER.jpg' },
        { id: 3, name: 'Good Health', image: 'SDG 3 GOOD HEALTH.jpg' },
        { id: 4, name: 'Quality Education', image: 'SDG 4 QUALITY EDUCATION.jpg' },
        { id: 5, name: 'Gender Equality', image: 'SDG 5 GENDER EQUALITY.jpg' },
        { id: 6, name: 'Clean Water', image: 'SDG 6 CLEAN WATER.jpg' },
        { id: 7, name: 'Clean Energy', image: 'SDG 7 CLEAN ENERGY.jpg' },
        { id: 8, name: 'Economic Growth', image: 'SDG 8 ECONOMIC GROWTH.jpg' },
        { id: 9, name: 'Industry Innovation', image: 'SDG 9 INDUSTRY INNOVATION.jpg' },
        { id: 10, name: 'Reduced Inequalities', image: 'SDG 10 REDUCED INEQUALITIES.jpg' },
        { id: 11, name: 'Sustainable Cities', image: 'SDG 11 SUSTAINABLE CITIES.jpg' },
        { id: 12, name: 'Responsible Consumption', image: 'SDG 12 RESPONSIBLE CONSUMPTION.jpg' },
        { id: 13, name: 'Climate Action', image: 'SDG 13 CLIMATE ACTION.jpg' },
        { id: 14, name: 'Life Below Water', image: 'SDG 14 LIFE BELOW WATER.jpg' },
        { id: 15, name: 'Life on Land', image: 'SDG 15 LIFE ON LAND.jpg' },
        { id: 16, name: 'Peace Justice', image: 'SDG 16 PEACE JUSTICE.jpg' },
        { id: 17, name: 'Partnerships', image: 'SDG 17 PARTNERSHIP FOR THE GOALS.jpg' }
    ];
    
    // Generate random SDG data for demonstration
    const sdgCounts = {};
    sdgData.forEach(sdg => {
        sdgCounts[sdg.id] = Math.floor(Math.random() * 50) + 10;
    });
    
    // Create compact SDG grid
    sdgGrid.innerHTML = '';
    sdgData.forEach(sdg => {
        const count = sdgCounts[sdg.id];
        const sdgItem = document.createElement('div');
        sdgItem.className = 'sdg-item-compact';
        sdgItem.setAttribute('data-sdg-name', sdg.name);
        sdgItem.setAttribute('data-sdg-id', sdg.id);
        sdgItem.setAttribute('data-sdg-count', count);
        
        sdgItem.innerHTML = `
            <img src="uploads/SDG/${sdg.image}" alt="SDG ${sdg.id}" class="sdg-icon-compact">
            <div class="sdg-number-compact">SDG ${sdg.id}</div>
        `;
        
        sdgItem.addEventListener('click', () => {
            // Close current modal and open thesis results for this SDG
            closeModal('sdgAligned');
            setTimeout(() => {
                displayThesisResults(sdg.id);
            }, 300);
        });
        
        sdgGrid.appendChild(sdgItem);
    });
    
    // Render enhanced SDG chart with real-time data
    renderEnhancedSDGChart(sdgCounts);
}

function renderEnhancedSDGChart(sdgCounts) {
    const canvas = document.getElementById('sdgChartModal');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    const sdgIds = Object.keys(sdgCounts).map(id => parseInt(id));
    const sdgValues = Object.values(sdgCounts);
    
    // Clear canvas
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    // Chart dimensions
    const padding = 40;
    const chartWidth = canvas.width - padding * 2;
    const chartHeight = canvas.height - padding * 2;
    const barWidth = chartWidth / sdgIds.length * 0.7;
    const barSpacing = chartWidth / sdgIds.length * 0.3;
    const maxValue = Math.max(...sdgValues);
    
    // Draw axes
    ctx.strokeStyle = '#e5e7eb';
    ctx.lineWidth = 1;
    ctx.beginPath();
    ctx.moveTo(padding, padding);
    ctx.lineTo(padding, canvas.height - padding);
    ctx.lineTo(canvas.width - padding, canvas.height - padding);
    ctx.stroke();
    
    // Draw bars with hover effect simulation
    sdgIds.forEach((sdgId, index) => {
        const value = sdgValues[index];
        const barHeight = (value / maxValue) * chartHeight;
        const x = padding + index * (barWidth + barSpacing) + barSpacing / 2;
        const y = canvas.height - padding - barHeight;
        
        // Create gradient for bars
        const gradient = ctx.createLinearGradient(0, y, 0, canvas.height - padding);
        gradient.addColorStop(0, '#10b981');
        gradient.addColorStop(1, '#059669');
        
        // Draw bar
        ctx.fillStyle = gradient;
        ctx.fillRect(x, y, barWidth, barHeight);
        
        // Draw value on top of bar
        ctx.fillStyle = '#374151';
        ctx.font = '12px Inter, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(value, x + barWidth / 2, y - 5);
        
        // Draw SDG number
        ctx.fillStyle = '#6b7280';
        ctx.font = '10px Inter, sans-serif';
        ctx.fillText(`SDG ${sdgId}`, x + barWidth / 2, canvas.height - padding + 15);
    });
    
    // Add title
    ctx.fillStyle = '#1f2937';
    ctx.font = '14px Inter, sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText('Research Distribution by SDG', canvas.width / 2, 20);
    
    // Add interactive hover effect (simulated)
    canvas.addEventListener('mousemove', (e) => {
        const rect = canvas.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        // Check if mouse is over any bar
        sdgIds.forEach((sdgId, index) => {
            const value = sdgValues[index];
            const barHeight = (value / maxValue) * chartHeight;
            const barX = padding + index * (barWidth + barSpacing) + barSpacing / 2;
            const barY = canvas.height - padding - barHeight;
            
            if (x >= barX && x <= barX + barWidth && y >= barY && y <= canvas.height - padding) {
                canvas.style.cursor = 'pointer';
                canvas.title = `SDG ${sdgId}: ${value} research projects`;
                return;
            }
        });
        
        canvas.style.cursor = 'default';
    });
    
    // Add click event to open SDG details
    canvas.addEventListener('click', (e) => {
        const rect = canvas.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        
        sdgIds.forEach((sdgId, index) => {
            const value = sdgValues[index];
            const barHeight = (value / maxValue) * chartHeight;
            const barX = padding + index * (barWidth + barSpacing) + barSpacing / 2;
            const barY = canvas.height - padding - barHeight;
            
            if (x >= barX && x <= barX + barWidth && y >= barY && y <= canvas.height - padding) {
                // Close current modal and open thesis results for this SDG
                closeModal('sdgAligned');
                setTimeout(() => {
                    displayThesisResults(sdgId);
                }, 300);
                return;
            }
        });
    });
}

function renderModalCharts(modalType) {
    if (modalType === 'totalResearch') {
        renderTotalResearchChart();
    } else if (modalType === 'sdgAligned') {
        // The enhanced SDG chart is now rendered in populateSDGModal()
        populateSDGModal();
    } else if (modalType === 'funding') {
        renderFundingModalChart();
    }
}

function renderTotalResearchChart() {
    const canvas = document.getElementById('totalResearchChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    // Simple bar chart for yearly research
    const years = ['2020', '2021', '2022', '2023', '2024'];
    const values = [12, 18, 25, 32, 28];
    const maxValue = Math.max(...values);
    
    const barWidth = 40;
    const spacing = 60;
    const startX = 50;
    
    years.forEach((year, index) => {
        const x = startX + index * spacing;
        const height = (values[index] / maxValue) * 120;
        const y = 180 - height;
        
        // Draw bar
        const gradient = ctx.createLinearGradient(0, y, 0, 180);
        gradient.addColorStop(0, '#10b981');
        gradient.addColorStop(1, '#059669');
        ctx.fillStyle = gradient;
        ctx.fillRect(x, y, barWidth, height);
        
        // Draw value
        ctx.fillStyle = '#1e293b';
        ctx.font = 'bold 12px Inter';
        ctx.textAlign = 'center';
        ctx.fillText(values[index], x + barWidth/2, y - 5);
        
        // Draw year
        ctx.fillStyle = '#64748b';
        ctx.font = '11px Inter';
        ctx.fillText(year, x + barWidth/2, 195);
    });
}

function renderSDGModalChart() {
    const canvas = document.getElementById('sdgChartModal');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    // Pie chart for SDG distribution
    const data = [
        { label: 'SDG 3', value: 25, color: '#4C9F38' },
        { label: 'SDG 4', value: 20, color: '#C5192D' },
        { label: 'SDG 9', value: 18, color: '#FD6925' },
        { label: 'SDG 11', value: 15, color: '#FD9D24' },
        { label: 'Others', value: 22, color: '#64748b' }
    ];
    
    const total = data.reduce((sum, item) => sum + item.value, 0);
    const centerX = 200;
    const centerY = 100;
    const radius = 70;
    let currentAngle = -Math.PI / 2;
    
    data.forEach(item => {
        const sliceAngle = (item.value / total) * 2 * Math.PI;
        
        // Draw slice
        ctx.beginPath();
        ctx.arc(centerX, centerY, radius, currentAngle, currentAngle + sliceAngle);
        ctx.lineTo(centerX, centerY);
        ctx.fillStyle = item.color;
        ctx.fill();
        
        currentAngle += sliceAngle;
    });
}

function renderFundingModalChart() {
    const canvas = document.getElementById('fundingChartModal');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    // Horizontal bar chart for funding
    const data = [
        { source: 'DOST', amount: 1200000, color: '#10b981' },
        { source: 'CHED', amount: 800000, color: '#059669' },
        { source: 'Private', amount: 350000, color: '#047857' },
        { source: 'University', amount: 150000, color: '#065f46' }
    ];
    
    const maxAmount = Math.max(...data.map(item => item.amount));
    const barHeight = 30;
    const spacing = 40;
    const startY = 30;
    
    data.forEach((item, index) => {
        const y = startY + index * spacing;
        const width = (item.amount / maxAmount) * 250;
        
        // Draw bar
        ctx.fillStyle = item.color;
        ctx.fillRect(50, y, width, barHeight);
        
        // Draw label
        ctx.fillStyle = '#1e293b';
        ctx.font = '12px Inter';
        ctx.textAlign = 'right';
        ctx.fillText(item.source, 45, y + barHeight/2 + 4);
        
        // Draw amount
        ctx.textAlign = 'left';
        ctx.fillText(`₱${(item.amount / 1000000).toFixed(1)}M`, 55 + width, y + barHeight/2 + 4);
    });
}

// Real-time Chart Animation System
class RealTimeChart {
    constructor(canvasId, type, data) {
        this.canvas = document.getElementById(canvasId);
        this.ctx = this.canvas.getContext('2d');
        this.type = type;
        this.data = data;
        this.animationFrame = null;
        this.currentData = data.map(d => ({...d, value: 0}));
        this.targetData = data;
        this.progress = 0;
    }

    animate() {
        if (this.animationFrame) {
            cancelAnimationFrame(this.animationFrame);
        }
        
        this.progress = 0;
        this.currentData = this.data.map(d => ({...d, value: 0}));
        this.targetData = this.data;
        
        const animateStep = () => {
            this.progress += 0.02;
            
            if (this.progress >= 1) {
                this.progress = 1;
                this.currentData = [...this.targetData];
            } else {
                this.currentData = this.targetData.map(item => ({
                    ...item,
                    value: item.value * this.easeOutCubic(this.progress)
                }));
            }
            
            this.draw();
            
            if (this.progress < 1) {
                this.animationFrame = requestAnimationFrame(animateStep);
            }
        };
        
        animateStep();
    }

    easeOutCubic(t) {
        return 1 - Math.pow(1 - t, 3);
    }

    draw() {
        const width = this.canvas.width;
        const height = this.canvas.height;
        
        this.ctx.clearRect(0, 0, width, height);
        
        if (this.type === 'pie') {
            this.drawPieChart(width, height);
        } else if (this.type === 'bar') {
            this.drawBarChart(width, height);
        } else if (this.type === 'line') {
            this.drawLineChart(width, height);
        }
    }

    drawPieChart(width, height) {
        const centerX = width / 2;
        const centerY = height / 2;
        const radius = Math.min(width, height) / 3;
        
        let currentAngle = -Math.PI / 2;
        const total = this.currentData.reduce((sum, item) => sum + item.value, 0);
        
        this.currentData.forEach((segment, index) => {
            const sliceAngle = (segment.value / total) * 2 * Math.PI;
            
            // Draw pie slice
            this.ctx.beginPath();
            this.ctx.arc(centerX, centerY, radius, currentAngle, currentAngle + sliceAngle);
            this.ctx.lineTo(centerX, centerY);
            this.ctx.fillStyle = segment.color;
            this.ctx.fill();
            
            // Draw border
            this.ctx.strokeStyle = '#fff';
            this.ctx.lineWidth = 2;
            this.ctx.stroke();
            
            currentAngle += sliceAngle;
        });
    }

    drawBarChart(width, height) {
        const padding = 20;
        const barWidth = (width - padding * 2) / this.currentData.length;
        const maxValue = Math.max(...this.currentData.map(d => d.value));
        
        this.currentData.forEach((item, index) => {
            const barHeight = (item.value / maxValue) * (height - padding * 2);
            const x = padding + index * barWidth + barWidth * 0.1;
            const y = height - padding - barHeight;
            
            // Draw bar
            this.ctx.fillStyle = item.color;
            this.ctx.fillRect(x, y, barWidth * 0.8, barHeight);
            
            // Draw value
            this.ctx.fillStyle = '#1f2937';
            this.ctx.font = '10px sans-serif';
            this.ctx.textAlign = 'center';
            this.ctx.fillText(Math.round(item.value), x + barWidth * 0.4, y - 5);
        });
    }

    drawLineChart(width, height) {
        const padding = 20;
        const pointSpacing = (width - padding * 2) / (this.currentData.length - 1);
        const maxValue = Math.max(...this.currentData.map(d => d.value));
        
        // Draw line
        this.ctx.beginPath();
        this.ctx.strokeStyle = '#10b981';
        this.ctx.lineWidth = 2;
        
        this.currentData.forEach((item, index) => {
            const x = padding + index * pointSpacing;
            const y = height - padding - (item.value / maxValue) * (height - padding * 2);
            
            if (index === 0) {
                this.ctx.moveTo(x, y);
            } else {
                this.ctx.lineTo(x, y);
            }
        });
        
        this.ctx.stroke();
        
        // Draw points
        this.currentData.forEach((item, index) => {
            const x = padding + index * pointSpacing;
            const y = height - padding - (item.value / maxValue) * (height - padding * 2);
            
            this.ctx.beginPath();
            this.ctx.arc(x, y, 4, 0, 2 * Math.PI);
            this.ctx.fillStyle = '#10b981';
            this.ctx.fill();
            this.ctx.strokeStyle = '#fff';
            this.ctx.lineWidth = 2;
            this.ctx.stroke();
        });
    }
}

// Initialize page
document.addEventListener('DOMContentLoaded', () => {
    loadSDGImages();
    loadAnalyticsData();
    initializeCharts();
});

// Initialize real-time charts
function initializeRealTimeCharts() {
    const chartConfigs = {
        totalResearchChart: {
            type: 'pie',
            data: [
                { value: 892, color: '#10b981' },
                { value: 355, color: '#3b82f6' }
            ]
        },
        sdgChart: {
            type: 'bar',
            data: [
                { value: 873, color: '#10b981' },
                { value: 374, color: '#64748b' }
            ]
        },
        completedChart: {
            type: 'pie',
            data: [
                { value: 71.5, color: '#10b981' },
                { value: 28.5, color: '#ef4444' }
            ]
        },
        fundingChart: {
            type: 'bar',
            data: [
                { value: 18.5, color: '#10b981' },
                { value: 12.3, color: '#3b82f6' },
                { value: 14.4, color: '#f59e0b' }
            ]
        }
    };

    // Create chart instances
    const charts = {};
    
    Object.keys(chartConfigs).forEach(chartId => {
        const canvas = document.getElementById(chartId);
        if (canvas) {
            canvas.width = 220;
            canvas.height = 150;
            charts[chartId] = new RealTimeChart(chartId, chartConfigs[chartId].type, chartConfigs[chartId].data);
        }
    });

    // Trigger animation on hover
    document.querySelectorAll('.stat-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            const canvas = this.querySelector('.chart-canvas');
            if (canvas && charts[canvas.id]) {
                charts[canvas.id].animate();
            }
        });
    });
}

// Advanced Analytics Dashboard Functions
function updateAnalyticsData() {
    const timePeriod = document.getElementById('timePeriod').value;
    const department = document.getElementById('departmentFilter').value;
    const researchType = document.getElementById('researchType').value;
    
    // Show loading state
    showAnalyticsLoading();
    
    // Simulate data update with filters
    setTimeout(() => {
        updateCharts(timePeriod, department, researchType);
        updateTableData(timePeriod, department, researchType);
        updateStatsGrid(timePeriod, department, researchType);
        hideAnalyticsLoading();
        
        // Show notification
        showNotification('Analytics data updated successfully!', 'success');
    }, 1000);
}

function updateCharts(timePeriod, department, researchType) {
    // Update all charts with filtered data
    renderStatusChart(timePeriod, department, researchType);
    renderTimelineChart(timePeriod, department, researchType);
    renderFundingChart(timePeriod, department, researchType);
    renderSDGChart(timePeriod, department, researchType);
}

function updateTableData(timePeriod, department, researchType) {
    const table = document.getElementById('metricsTable');
    const tbody = table.querySelector('tbody');
    
    // Simulate filtered data
    const filteredData = getFilteredTableData(timePeriod, department, researchType);
    
    tbody.innerHTML = '';
    filteredData.forEach(row => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>${row.department}</td>
            <td>${row.total}</td>
            <td>${row.completed}</td>
            <td>${row.ongoing}</td>
            <td>${row.funding}</td>
            <td>${row.sdgAligned}</td>
            <td>${row.performance}</td>
        `;
        tbody.appendChild(tr);
    });
}

function updateStatsGrid(timePeriod, department, researchType) {
    // Update stat boxes with filtered data
    const stats = getFilteredStats(timePeriod, department, researchType);
    
    document.querySelectorAll('.stat-value').forEach((element, index) => {
        if (stats[index]) {
            animateValue(element, parseInt(element.textContent.replace(/[^0-9]/g, '')), stats[index], 1000);
        }
    });
    
    // Update progress bars
    document.querySelectorAll('.progress-bar-fill').forEach((bar, index) => {
        if (stats[index + 4]) {
            bar.style.width = stats[index + 4] + '%';
        }
    });
}

function getFilteredTableData(timePeriod, department, researchType) {
    // Simulate filtered data based on selections
    const baseData = [
        { department: 'Agriculture', total: 342, completed: 267, ongoing: 75, funding: '₱15.2M', sdgAligned: 289, performance: '92%' },
        { department: 'Engineering', total: 298, completed: 234, ongoing: 64, funding: '₱12.8M', sdgAligned: 245, performance: '88%' },
        { department: 'Science', total: 276, completed: 198, ongoing: 78, funding: '₱10.5M', sdgAligned: 213, performance: '85%' },
        { department: 'Business', total: 331, completed: 193, ongoing: 138, funding: '₱6.7M', sdgAligned: 126, performance: '78%' }
    ];
    
    // Apply filters (simplified for demo)
    if (department !== 'all') {
        return baseData.filter(row => row.department.toLowerCase() === department);
    }
    
    return baseData;
}

function getFilteredStats(timePeriod, department, researchType) {
    // Simulate filtered statistics
    const baseStats = [892, 355, 71.5, 369, 295, 25, 71.5, 75, 85, 70];
    
    // Apply filters (simplified for demo)
    if (timePeriod === '2024') {
        return baseStats.map(stat => Math.round(stat * 0.8));
    } else if (timePeriod === '2023') {
        return baseStats.map(stat => Math.round(stat * 0.7));
    }
    
    return baseStats;
}

function animateValue(element, start, end, duration) {
    const range = end - start;
    const increment = range / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
            current = end;
            clearInterval(timer);
        }
        
        if (element.textContent.includes('%')) {
            element.textContent = Math.round(current) + '%';
        } else if (element.textContent.includes('₱')) {
            element.textContent = '₱' + Math.round(current) + 'M';
        } else {
            element.textContent = Math.round(current);
        }
    }, 16);
}

function refreshChart(chartId) {
    const chart = document.getElementById(chartId);
    const card = chart.closest('.analytics-card');
    
    // Add loading animation
    chart.style.opacity = '0.5';
    
    setTimeout(() => {
        // Re-render the chart
        if (chartId === 'statusChart') renderStatusChart();
        if (chartId === 'timelineChart') renderTimelineChart();
        if (chartId === 'fundingChart') renderFundingChart();
        if (chartId === 'sdgChart') renderSDGChart();
        
        chart.style.opacity = '1';
        showNotification(`${chartId.replace('Chart', '')} chart refreshed!`, 'success');
    }, 500);
}

function exportChart(chartId) {
    // Simulate chart export
    showNotification(`Exporting ${chartId.replace('Chart', '')} chart...`, 'info');
    
    setTimeout(() => {
        showNotification(`${chartId.replace('Chart', '')} chart exported successfully!`, 'success');
    }, 1500);
}

function toggleFullscreen(chartId) {
    try {
        const chart = document.getElementById(chartId);
        if (!chart) {
            console.error('Chart not found:', chartId);
            return;
        }
        
        const card = chart.closest('.analytics-card');
        if (!card) {
            console.error('Analytics card not found for chart:', chartId);
            return;
        }
        
        if (!document.fullscreenElement) {
            // Request fullscreen
            if (card.requestFullscreen) {
                card.requestFullscreen().then(() => {
                    showNotification('Entered fullscreen mode', 'info');
                }).catch(err => {
                    console.error('Error entering fullscreen:', err);
                });
            } else if (card.webkitRequestFullscreen) { /* Safari */
                card.webkitRequestFullscreen();
                showNotification('Entered fullscreen mode', 'info');
            } else if (card.msRequestFullscreen) { /* IE11 */
                card.msRequestFullscreen();
                showNotification('Entered fullscreen mode', 'info');
            } else {
                console.log('Fullscreen API not supported');
            }
        } else {
            // Exit fullscreen
            if (document.exitFullscreen) {
                document.exitFullscreen().then(() => {
                    showNotification('Exited fullscreen mode', 'info');
                }).catch(err => {
                    console.error('Error exiting fullscreen:', err);
                });
            } else if (document.webkitExitFullscreen) { /* Safari */
                document.webkitExitFullscreen();
                showNotification('Exited fullscreen mode', 'info');
            } else if (document.msExitFullscreen) { /* IE11 */
                document.msExitFullscreen();
                showNotification('Exited fullscreen mode', 'info');
            }
        }
    } catch (error) {
        console.error('Error in toggleFullscreen for chart:', error);
    }
}

function exportTableData() {
    const table = document.getElementById('metricsTable');
    const rows = table.querySelectorAll('tr');
    let csv = [];
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = Array.from(cols).map(col => col.textContent);
        csv.push(rowData.join(','));
    });
    
    // Simulate download
    showNotification('Exporting table data...', 'info');
    
    setTimeout(() => {
        showNotification('Table data exported successfully!', 'success');
    }, 1000);
}

function refreshTableData() {
    const table = document.getElementById('metricsTable');
    table.style.opacity = '0.5';
    
    setTimeout(() => {
        updateTableData(
            document.getElementById('timePeriod').value,
            document.getElementById('departmentFilter').value,
            document.getElementById('researchType').value
        );
        table.style.opacity = '1';
        showNotification('Table data refreshed!', 'success');
    }, 500);
}

function showAnalyticsLoading() {
    document.querySelectorAll('.analytics-card').forEach(card => {
        card.style.opacity = '0.7';
        card.style.pointerEvents = 'none';
    });
}

function hideAnalyticsLoading() {
    document.querySelectorAll('.analytics-card').forEach(card => {
        card.style.opacity = '1';
        card.style.pointerEvents = 'auto';
    });
}

function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = 'analytics-notification';
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-icon">
                ${type === 'success' ? '✅' : type === 'error' ? '❌' : 'ℹ️'}
            </span>
            <span class="notification-message">${message}</span>
        </div>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'}, ${type === 'success' ? '#059669' : type === 'error' ? '#dc2626' : '#2563eb'});
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        z-index: 10000;
        transform: translateX(100%);
        transition: transform 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Load SDG images from SDG folder
function loadSDGImages() {
    const sdgBar = document.getElementById('sdgBar');
    
    // SDG image filenames with full names
    const sdgFilenames = [
        'SDG 1 NO POVERTY.jpg',
        'SDG 2 ZERO HUNGER.jpg',
        'SDG 3 GOOD HEALTH AND WELL-BEING.jpg',
        'SDG 4 QUALITY EDUCATION.jpg',
        'SDG 5 GENDER EQUALITY.jpg',
        'SDG 6 CLEAN WATER AND SANITATION.jpg',
        'SDG 7 AFFORDABLE AND CLEAN ENERGY.jpg',
        'SDG 8 DECENT WORK AND ECONOMIC GROWTH.jpg',
        'SDG 9 INDUSTRY, INNOVATION AND INFRASTRUCTURE.jpg',
        'SDG 10 REDUCED INEQUALITIES.jpg',
        'SDG 11 SUSTAINABLE CITIES AND COMMUNITIES.jpg',
        'SDG 12 RESPONSIBLE CONSUMPTION AND PRODUCTION.jpg',
        'SDG 113 CLIMATE ACTION.jpg',
        'SDG 14 LIFE BELOW WATER.jpg',
        'SDG 15 LIFE ON LAND.jpg',
        'SDG 16 PEACE, JUSTICE AND STRONG INSTITUTIONS.jpg',
        'SDG 17 PARTNERSHIP FOR THE GOALS.jpg'
    ];
    
    // Generate SDG buttons with actual images from uploads/SDG folder
    for (let i = 1; i <= 17; i++) {
        const sdgButton = document.createElement('div');
        sdgButton.className = 'sdg-item';
        sdgButton.onclick = () => selectSDG(i);
        
        // Use the actual SDG image filenames
        const imgSrc = `../uploads/SDG/${sdgFilenames[i-1]}`;
        
        sdgButton.innerHTML = `
            <img src="${imgSrc}" 
                 alt="SDG ${i}" 
                 onerror="this.src='https://picsum.photos/45/45?random=${i}'"
                 class="sdg-image">
            <span class="sdg-label">SDG ${i}</span>
        `;
        sdgBar.appendChild(sdgButton);
    }
}

// Load analytics data from database
async function loadAnalyticsData() {
    try {
        // Try to fetch from AJAX endpoint
        const response = await fetch('../ajax_analytics.php', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
            },
            timeout: 5000
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const data = await response.json();
        analyticsData = data;
        updateBanner();
        updateFundingStats();
        updateProgressGrid();
        renderCharts();
        
    } catch (error) {
        console.error('Error loading analytics:', error);
        // Use mock data as fallback
        loadMockData();
    }
}

// Load mock data for demonstration
function loadMockData() {
    analyticsData = {
        totalTheses: 156,
        completedResearch: 114,
        ongoingResearch: 42,
        totalFunding: 2500000,
        fundingByThesis: [
            { title: "AI in Healthcare", funding: 150000 },
            { title: "Sustainable Agriculture", funding: 120000 },
            { title: "Digital Learning", funding: 80000 },
            { title: "Climate Research", funding: 200000 },
            { title: "Public Health Study", funding: 95000 }
        ],
        yearlyData: {
            2020: 12,
            2021: 18,
            2022: 25,
            2023: 32,
            2024: 28
        },
        progressData: [
            { title: "Literature Review", completed: 142, total: 156 },
            { title: "Data Collection", completed: 98, total: 156 },
            { title: "Analysis", completed: 67, total: 156 },
            { title: "Writing", completed: 45, total: 156 },
            { title: "Publication", completed: 28, total: 156 }
        ]
    };
    
    updateBanner();
    updateFundingStats();
    updateProgressGrid();
    renderCharts();
}

function selectSDG(sdgId) {
    currentSDG = sdgId;
    currentPage = 1; // Reset to first page when changing SDG
    
    // Update active state
    document.querySelectorAll('.sdg-item').forEach(item => {
        item.classList.remove('active');
    });
    event.currentTarget.classList.add('active');
    
    // Show results
    displayThesisResults(sdgId);
}

function displayThesisResults(sdgId) {
    const resultsContainer = document.getElementById('thesisResults');
    const resultsHeader = resultsContainer.querySelector('.results-header h3');
    const resultCount = resultsContainer.querySelector('.result-count');
    
    // Fetch real thesis data from database
    fetch(`../ajax_thesis_data.php?sdg_id=${sdgId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.theses) {
                // Use real data from database
                displayRealThesisResults(data.theses, sdgId, resultsContainer, resultsHeader, resultCount);
            } else {
                // Fallback to mock data
                console.log('No real data found, using fallback');
                displayMockThesisResults(sdgId, resultsContainer, resultsHeader, resultCount);
            }
        })
        .catch(error => {
            console.error('Error fetching thesis data:', error);
            // Fallback to mock data
            displayMockThesisResults(sdgId, resultsContainer, resultsHeader, resultCount);
        });
}

function displayRealThesisResults(theses, sdgId, resultsContainer, resultsHeader, resultCount) {
    // Update header
    resultsHeader.textContent = `Research Results for SDG ${sdgId}`;
    resultCount.textContent = `${theses.length} results`;
    
    // Calculate pagination
    const totalPages = Math.ceil(theses.length / itemsPerPage);
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const currentItems = theses.slice(startIndex, endIndex);
    
    // Generate thesis cards with real data
    const thesisGrid = resultsContainer.querySelector('.thesis-grid');
    thesisGrid.innerHTML = '';
    
    currentItems.forEach(thesis => {
        const thesisCard = document.createElement('div');
        thesisCard.className = 'thesis-card';
        
        // Use real status from database
        const status = thesis.status || 'Completed';
        const isOngoing = status === 'On-Going';
        
        thesisCard.innerHTML = `
            <h4 class="thesis-title">${thesis.title}</h4>
            <div class="thesis-meta">
                <span class="status ${isOngoing ? 'on-going' : 'completed'}">${status}</span>
                <span class="date">${thesis.date}</span>
                <span class="author">${thesis.author}</span>
                ${thesis.funding ? `<span class="funding">${thesis.funding}</span>` : ''}
            </div>
            <div class="sdg-context-preview">
                ${thesis.sdg_context}
            </div>
            <div class="similarity-score">
                <span>Similarity Score</span>
                <span class="score ${getSimilarityClass(thesis.similarity)}">${thesis.similarity}%</span>
            </div>
            <div class="thesis-actions">
                <button class="btn-view" onclick="openThesisModal('${thesis.id}', ${sdgId})">View Details</button>
            </div>
        `;
        
        thesisGrid.appendChild(thesisCard);
    });
    
    // Add pagination
    addPagination(totalPages, theses.length);
    
    // Show results
    resultsContainer.style.display = 'block';
}

function displayMockThesisResults(sdgId, resultsContainer, resultsHeader, resultCount) {
    // Get mock data for the selected SDG
    const mockData = generateMockThesisData(sdgId);
    
    // Update header
    resultsHeader.textContent = `Research Results for SDG ${sdgId}`;
    resultCount.textContent = `${mockData.length} results`;
    
    // Calculate pagination
    const totalPages = Math.ceil(mockData.length / itemsPerPage);
    const startIndex = (currentPage - 1) * itemsPerPage;
    const endIndex = startIndex + itemsPerPage;
    const currentItems = mockData.slice(startIndex, endIndex);
    
    // Generate thesis cards
    const thesisGrid = resultsContainer.querySelector('.thesis-grid');
    thesisGrid.innerHTML = '';
    
    currentItems.forEach(thesis => {
        const thesisCard = document.createElement('div');
        thesisCard.className = 'thesis-card';
        
        thesisCard.innerHTML = `
            <h4 class="thesis-title">${thesis.title}</h4>
            <div class="thesis-meta">
                <span class="status ${thesis.status.toLowerCase().replace(' ', '-')}">${thesis.status}</span>
                <span class="date">${thesis.date}</span>
            </div>
            <div class="sdg-context-preview">
                ${thesis.sdgContext.substring(0, 100)}...
            </div>
            <div class="similarity-score">
                <span>Similarity Score</span>
                <span class="score ${getSimilarityClass(thesis.similarity)}">${thesis.similarity}%</span>
            </div>
            <div class="thesis-actions">
                <button class="btn-view" onclick="openThesisModal('${thesis.id}', ${sdgId})">View Details</button>
                <button class="btn-download" onclick="viewThesisDOI('${thesis.id}')">DOI</button>
            </div>
        `;
        
        thesisGrid.appendChild(thesisCard);
    });
    
    // Add pagination
    addPagination(totalPages, mockData.length);
    
    // Show results
    resultsContainer.style.display = 'block';
}

function addPagination(totalPages, totalItems) {
    const resultsContainer = document.getElementById('thesisResults');
    
    // Remove existing pagination
    const existingPagination = resultsContainer.querySelector('.pagination');
    if (existingPagination) {
        existingPagination.remove();
    }
    
    // Only show pagination if more than 1 page
    if (totalPages <= 1) return;
    
    // Create pagination
    const pagination = document.createElement('div');
    pagination.className = 'pagination';
    
    // Previous button
    const prevBtn = document.createElement('button');
    prevBtn.className = 'pagination-btn';
    prevBtn.textContent = 'Previous';
    prevBtn.disabled = currentPage === 1;
    prevBtn.onclick = () => {
        if (currentPage > 1) {
            currentPage--;
            displayThesisResults(currentSDG);
        }
    };
    
    // Page numbers
    for (let i = 1; i <= totalPages; i++) {
        const pageBtn = document.createElement('button');
        pageBtn.className = 'pagination-btn';
        if (i === currentPage) {
            pageBtn.classList.add('active');
        }
        pageBtn.textContent = i;
        pageBtn.onclick = () => {
            currentPage = i;
            displayThesisResults(currentSDG);
        };
        pagination.appendChild(pageBtn);
    }
    
    // Next button
    const nextBtn = document.createElement('button');
    nextBtn.className = 'pagination-btn';
    nextBtn.textContent = 'Next';
    nextBtn.disabled = currentPage === totalPages;
    nextBtn.onclick = () => {
        if (currentPage < totalPages) {
            currentPage++;
            displayThesisResults(currentSDG);
        }
    };
    
    // Pagination info
    const paginationInfo = document.createElement('span');
    paginationInfo.className = 'pagination-info';
    const startItem = (currentPage - 1) * itemsPerPage + 1;
    const endItem = Math.min(currentPage * itemsPerPage, totalItems);
    paginationInfo.textContent = `${startItem}-${endItem} of ${totalItems}`;
    
    // Assemble pagination
    pagination.appendChild(prevBtn);
    pagination.appendChild(paginationInfo);
    pagination.appendChild(nextBtn);
    
    resultsContainer.appendChild(pagination);
}

function getSimilarityClass(score) {
    if (score >= 80) return 'high';
    if (score >= 60) return 'medium';
    return 'low';
}

function generateMockThesisData(sdgId) {
    const sdgNames = {
        1: "No Poverty", 2: "Zero Hunger", 3: "Good Health", 4: "Quality Education",
        5: "Gender Equality", 6: "Clean Water", 7: "Clean Energy", 8: "Economic Growth",
        9: "Industry Innovation", 10: "Reduced Inequalities", 11: "Sustainable Cities",
        12: "Responsible Consumption", 13: "Climate Action", 14: "Life Below Water",
        15: "Life on Land", 16: "Peace Justice", 17: "Partnerships"
    };
    
    const thesisTitles = [
        `Sustainable Development Solutions for ${sdgNames[sdgId]}`,
        `Innovative Approaches to Address ${sdgNames[sdgId]} Challenges`,
        `Community-Based Initiatives for ${sdgNames[sdgId]}`,
        `Policy Frameworks for ${sdgNames[sdgId]} Implementation`,
        `Technology-Driven Solutions for ${sdgNames[sdgId]}`,
        `Stakeholder Engagement in ${sdgNames[sdgId]} Projects`,
        `Measuring Progress Towards ${sdgNames[sdgId]} Targets`,
        `Public-Private Partnerships for ${sdgNames[sdgId]}`,
        `Capacity Building for ${sdgNames[sdgId]} Achievement`,
        `Monitoring and Evaluation of ${sdgNames[sdgId]} Programs`,
        `Grassroots Movements Supporting ${sdgNames[sdgId]}`,
        `International Cooperation on ${sdgNames[sdgId]} Goals`,
        `Local Government Initiatives for ${sdgNames[sdgId]}`,
        `Academic Research on ${sdgNames[sdgId]} Strategies`,
        `Best Practices in ${sdgNames[sdgId]} Implementation`
    ];
    
    // Generate 12-15 results for each SDG with real database IDs
    const resultCount = Math.floor(Math.random() * 4) + 12; // 12-15 results
    const theses = [];
    
    // Use real database IDs (starting from 1-100 based on the database)
    const baseId = (sdgId - 1) * 20 + 1; // Each SDG gets a range of IDs
    
    for (let i = 0; i < resultCount; i++) {
        const realId = baseId + i; // Use real database ID
        const thesis = {
            id: realId.toString(), // Use real database ID as string
            title: thesisTitles[i % thesisTitles.length],
            status: Math.random() > 0.6 ? 'Completed' : 'On-Going',
            date: new Date(2020 + Math.floor(Math.random() * 5), Math.floor(Math.random() * 12), Math.floor(Math.random() * 28) + 1).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' }),
            sdgContext: `This research examines specific challenges and opportunities for implementing SDG ${sdgId} (${sdgNames[sdgId]}) in the Philippine context, with comprehensive analysis of current policies and recommendations for stakeholders.`,
            similarity: 72 + Math.floor(Math.random() * 18)
        };
        theses.push(thesis);
    }
    
    return theses;
}

function updateBanner() {
    const totalElement = document.getElementById('bannerTotal');
    const sdgElement = document.getElementById('bannerSDG');
    const completedElement = document.getElementById('bannerCompleted');
    const fundingElement = document.getElementById('bannerFunding');
    
    if (totalElement) {
        animateValue('bannerTotal', 0, analyticsData.totalTheses || 0, 1000);
    }
    if (sdgElement) {
        animateValue('bannerSDG', 0, Math.floor((analyticsData.totalTheses || 0) * 0.7), 1000);
    }
    if (completedElement) {
        animateValue('bannerCompleted', 0, analyticsData.completedResearch || 0, 1000);
    }
    if (fundingElement) {
        animateValue('bannerFunding', 0, Math.floor((analyticsData.totalFunding || 0) / 100000), 1000);
    }
}

function animateValue(id, start, end, duration) {
    const element = document.getElementById(id);
    if (!element) return;
    
    const range = end - start;
    const increment = range / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        if (current >= end) {
            current = end;
            clearInterval(timer);
        }
        element.textContent = Math.floor(current).toLocaleString();
    }, 16);
}

function updateFundingStats() {
    const fundingByThesis = analyticsData.fundingByThesis || [];
    const totalFunding = analyticsData.totalFunding || 0;
    const totalTheses = analyticsData.totalTheses || 1;
    
    const avgFunding = fundingByThesis.length > 0 ? 
        fundingByThesis.reduce((sum, item) => sum + item.funding, 0) / fundingByThesis.length : 0;
    const maxFunding = fundingByThesis.length > 0 ? 
        Math.max(...fundingByThesis.map(item => item.funding)) : 0;
    const fundedCount = fundingByThesis.length;
    const fundingRate = (fundedCount / totalTheses * 100).toFixed(1);
    
    const avgElement = document.getElementById('avgFunding');
    const maxElement = document.getElementById('maxFunding');
    const totalElement = document.getElementById('totalFunded');
    const rateElement = document.getElementById('fundingRate');
    
    if (avgElement) avgElement.textContent = `₱${avgFunding.toLocaleString()}`;
    if (maxElement) maxElement.textContent = `₱${maxFunding.toLocaleString()}`;
    if (totalElement) totalElement.textContent = fundedCount.toLocaleString();
    if (rateElement) rateElement.textContent = `${fundingRate}%`;
}

function updateProgressGrid() {
    const progressGrid = document.getElementById('progressGrid');
    if (!progressGrid) return;
    
    const progressData = analyticsData.progressData || [];
    
    progressGrid.innerHTML = progressData.map(item => {
        const percentage = (item.completed / item.total * 100).toFixed(1);
        return `
            <div class="progress-item">
                <div class="progress-header">
                    <span class="progress-title">${item.title}</span>
                    <span class="progress-percentage">${percentage}%</span>
                </div>
                <div class="progress-bar-container">
                    <div class="progress-bar-fill" style="width: ${percentage}%"></div>
                </div>
                <div class="progress-details">
                    <span class="progress-count">${item.completed} of ${item.total} completed</span>
                </div>
            </div>
        `;
    }).join('');
}

function initializeCharts() {
    renderCharts();
}

function renderCharts() {
    renderStatusChart();
    renderTimelineChart();
    renderFundingChart();
}

function renderStatusChart() {
    const canvas = document.getElementById('statusChart');
    const ctx = canvas.getContext('2d');
    
    // Clear canvas
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    // Data
    const data = [
        { label: 'Completed', value: analyticsData.completedResearch || 0, color: '#10b981' },
        { label: 'On-Going', value: analyticsData.ongoingResearch || 0, color: '#3b82f6' }
    ];
    
    const total = data.reduce((sum, item) => sum + item.value, 0);
    if (total === 0) return;
    
    // Draw pie chart
    const centerX = 150;
    const centerY = 100;
    const radius = 60;
    let currentAngle = -Math.PI / 2;
    
    data.forEach(item => {
        const sliceAngle = (item.value / total) * 2 * Math.PI;
        
        // Draw slice
        ctx.beginPath();
        ctx.arc(centerX, centerY, radius, currentAngle, currentAngle + sliceAngle);
        ctx.lineTo(centerX, centerY);
        ctx.fillStyle = item.color;
        ctx.fill();
        
        // Draw label
        const labelAngle = currentAngle + sliceAngle / 2;
        const labelX = centerX + Math.cos(labelAngle) * (radius + 30);
        const labelY = centerY + Math.sin(labelAngle) * (radius + 30);
        
        ctx.fillStyle = '#1e293b';
        ctx.font = '12px Inter';
        ctx.textAlign = 'center';
        ctx.fillText(item.label, labelX, labelY);
        ctx.fillText(`${item.value}`, labelX, labelY + 15);
        
        currentAngle += sliceAngle;
    });
}

function renderTimelineChart() {
    const canvas = document.getElementById('timelineChart');
    const ctx = canvas.getContext('2d');
    
    // Clear canvas
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    const yearFilter = document.getElementById('yearFilter').value;
    const yearlyData = analyticsData.yearlyData || {};
    
    let years, values;
    if (yearFilter === 'all') {
        years = Object.keys(yearlyData).sort();
        values = years.map(year => yearlyData[year]);
    } else {
        years = [yearFilter];
        values = [yearlyData[yearFilter] || 0];
    }
    
    if (values.length === 0) return;
    
    const maxValue = Math.max(...values);
    const barWidth = yearFilter === 'all' ? 40 : 60;
    const spacing = yearFilter === 'all' ? 50 : 80;
    const startX = yearFilter === 'all' ? 30 : (canvas.width - barWidth) / 2;
    
    years.forEach((year, index) => {
        const x = startX + index * spacing;
        const height = (values[index] / maxValue) * 120;
        const y = 180 - height;
        
        // Draw bar with gradient
        const gradient = ctx.createLinearGradient(0, y, 0, 180);
        gradient.addColorStop(0, '#667eea');
        gradient.addColorStop(1, '#764ba2');
        ctx.fillStyle = gradient;
        ctx.fillRect(x, y, barWidth, height);
        
        // Draw value
        ctx.fillStyle = '#1e293b';
        ctx.font = 'bold 12px Inter';
        ctx.textAlign = 'center';
        ctx.fillText(values[index], x + barWidth/2, y - 5);
        
        // Draw year
        ctx.fillStyle = '#64748b';
        ctx.font = '11px Inter';
        ctx.fillText(year, x + barWidth/2, 195);
    });
}

// Timeline chart rendering function
function renderTimelineChart() {
    const canvas = document.getElementById('timelineChart');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    const yearFilter = document.getElementById('yearFilter').value;
    
    // Sample data for demonstration
    const timelineData = [
        { year: 2020, count: 45 },
        { year: 2021, count: 62 },
        { year: 2022, count: 78 },
        { year: 2023, count: 95 },
        { year: 2024, count: 89 }
    ];
    
    const filteredData = yearFilter === 'all' 
        ? timelineData 
        : timelineData.filter(item => item.year.toString() === yearFilter);
    
    // Clear canvas
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    // Draw bars
    const barWidth = 40;
    const barSpacing = 20;
    const maxValue = Math.max(...filteredData.map(d => d.count));
    const chartHeight = 150;
    
    filteredData.forEach((item, index) => {
        const barHeight = (item.count / maxValue) * chartHeight;
        const x = 30 + index * (barWidth + barSpacing);
        const y = canvas.height - 40 - barHeight;
        
        // Draw bar
        ctx.fillStyle = '#10b981';
        ctx.fillRect(x, y, barWidth, barHeight);
        
        // Draw label
        ctx.fillStyle = '#374151';
        ctx.font = '12px sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText(item.year, x + barWidth/2, canvas.height - 25);
        
        // Draw value
        ctx.fillText(item.count, x + barWidth/2, y - 5);
    });
}

function renderFundingChart() {
    const canvas = document.getElementById('fundingChart');
    const ctx = canvas.getContext('2d');
    
    // Clear canvas
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    const fundingByThesis = analyticsData.fundingByThesis || [];
    if (fundingByThesis.length === 0) return;
    
    const maxFunding = Math.max(...fundingByThesis.map(item => item.funding));
    const barHeight = 25;
    const spacing = 35;
    const startY = 30;
    
    fundingByThesis.slice(0, 5).forEach((item, index) => {
        const y = startY + index * spacing;
        const width = (item.funding / maxFunding) * 200;
        
        // Draw bar
        const gradient = ctx.createLinearGradient(50, 0, 50 + width, 0);
        gradient.addColorStop(0, '#10b981');
        gradient.addColorStop(1, '#059669');
        ctx.fillStyle = gradient;
        ctx.fillRect(50, y, width, barHeight);
        
        // Draw title
        ctx.fillStyle = '#1e293b';
        ctx.font = '11px Inter';
        ctx.textAlign = 'right';
        ctx.fillText(item.title.substring(0, 20) + '...', 45, y + barHeight/2 + 4);
        
        // Draw value
        ctx.textAlign = 'left';
        ctx.fillText(`₱${(item.funding / 1000).toFixed(0)}K`, 55 + width, y + barHeight/2 + 4);
    });
}

function viewThesisDetails(thesisId) {
    // Placeholder for viewing thesis details
    alert(`Viewing details for ${thesisId}`);
}

function downloadThesis(thesisId) {
    // Placeholder for downloading thesis
    alert(`Downloading ${thesisId}`);
}

// Enhanced Total Research Modal Functions
function viewDetailedResearch() {
    console.log('Opening Detailed Research Analytics...');
    window.open('research-analytics.php', '_blank');
}

function exportResearchData() {
    console.log('Exporting Research Data...');
    // Simulate data export
    const data = {
        totalResearch: 1247,
        sdgAligned: 873,
        completed: 892,
        totalFunding: '₱45.2M',
        categories: [
            { name: 'Pedagogical Innovation', count: 345, percentage: 27.7 },
            { name: 'Smart Agriculture', count: 298, percentage: 23.9 },
            { name: 'Biodiversity Conservation', count: 234, percentage: 18.8 },
            { name: 'Inclusive Education', count: 198, percentage: 15.9 },
            { name: 'Institutional Development', count: 172, percentage: 13.8 }
        ]
    };
    
    const dataStr = JSON.stringify(data, null, 2);
    const dataUri = 'data:application/json;charset=utf-8,'+ encodeURIComponent(dataStr);
    
    const exportFileDefaultName = 'research-data-export.json';
    
    const linkElement = document.createElement('a');
    linkElement.setAttribute('href', dataUri);
    linkElement.setAttribute('download', exportFileDefaultName);
    linkElement.click();
    
    alert('Research data exported successfully!');
}

function viewResearchTrends() {
    console.log('Opening Research Trends...');
    window.open('research-trends.php', '_blank');
}

function manageResearchProjects() {
    console.log('Opening Research Projects Management...');
    window.open('research-management.php', '_blank');
}

function viewSDGAlignment() {
    console.log('Opening SDG Alignment Dashboard...');
    window.open('sdg-alignment.php', '_blank');
}

function viewResearchPublications() {
    console.log('Opening Research Publications...');
    window.open('research-publications.php', '_blank');
}
</script>

<?php include '../footer.php'; ?>
