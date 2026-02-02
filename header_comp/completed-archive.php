<?php include '../header.php'; ?>

<link rel="stylesheet" href="analytics-styles.css">

<div class="analytics-page">
    <!-- Banner Section -->
    <div class="analytics-banner">
        <div class="banner-content">
            <h1 class="banner-title">📄 Completed Research Archive</h1>
            <p class="banner-subtitle">Comprehensive archive of all completed research projects and their outcomes</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="archive-content">
        <!-- Archive Statistics -->
        <div class="archive-stats-card">
            <div class="stats-header">
                <h2>📊 Archive Overview</h2>
                <div class="last-updated">Last updated: December 2024</div>
            </div>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-value">892</div>
                    <div class="stat-label">Total Completed</div>
                    <div class="stat-trend positive">+156 this year</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">17</div>
                    <div class="stat-label">SDGs Covered</div>
                    <div class="stat-trend positive">100% coverage</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">71.5%</div>
                    <div class="stat-label">Success Rate</div>
                    <div class="stat-trend positive">+5.2% improvement</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">42</div>
                    <div class="stat-label">Award Winning</div>
                    <div class="stat-trend positive">Excellence recognition</div>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="archive-controls">
            <div class="search-section">
                <h3>🔍 Search Archive</h3>
                <div class="search-container">
                    <input type="text" id="archiveSearch" placeholder="Search completed research by title, author, or keywords...">
                    <button class="search-btn" onclick="searchArchive()">Search</button>
                </div>
            </div>
            
            <div class="filter-section">
                <h3>🎯 Filter Options</h3>
                <div class="filter-controls">
                    <select id="yearFilter">
                        <option value="">All Years</option>
                        <option value="2024">2024</option>
                        <option value="2023">2023</option>
                        <option value="2022">2022</option>
                        <option value="2021">2021</option>
                        <option value="2020">2020</option>
                    </select>
                    <select id="sdgFilter">
                        <option value="">All SDGs</option>
                        <option value="1">SDG 1 - No Poverty</option>
                        <option value="2">SDG 2 - Zero Hunger</option>
                        <option value="3">SDG 3 - Good Health</option>
                        <option value="4">SDG 4 - Quality Education</option>
                        <option value="5">SDG 5 - Gender Equality</option>
                        <option value="6">SDG 6 - Clean Water</option>
                        <option value="7">SDG 7 - Clean Energy</option>
                        <option value="8">SDG 8 - Decent Work</option>
                        <option value="9">SDG 9 - Industry Innovation</option>
                        <option value="10">SDG 10 - Reduced Inequalities</option>
                        <option value="11">SDG 11 - Sustainable Cities</option>
                        <option value="12">SDG 12 - Responsible Consumption</option>
                        <option value="13">SDG 13 - Climate Action</option>
                        <option value="14">SDG 14 - Life Below Water</option>
                        <option value="15">SDG 15 - Life On Land</option>
                        <option value="16">SDG 16 - Peace Justice</option>
                        <option value="17">SDG 17 - Partnerships</option>
                    </select>
                    <button class="apply-filter-btn" onclick="applyFilters()">Apply Filters</button>
                    <button class="reset-filter-btn" onclick="resetFilters()">Reset</button>
                </div>
            </div>
        </div>

        <!-- Research Archive Grid -->
        <div class="archive-grid">
            <div class="archive-header">
                <h3>📚 Completed Research Projects</h3>
                <div class="view-options">
                    <button class="view-btn active" onclick="setView('grid')">Grid</button>
                    <button class="view-btn" onclick="setView('list')">List</button>
                </div>
            </div>

            <div class="research-grid" id="researchGrid">
                <!-- Sample Research Items -->
                <div class="research-item">
                    <div class="research-header">
                        <div class="completion-badge">Completed</div>
                        <div class="completion-date">Dec 2024</div>
                    </div>
                    <div class="research-body">
                        <h4>Agricultural Innovation for Food Security</h4>
                        <p class="research-authors">Dr. Maria Santos, Prof. John Chen, Dr. Robert Kim</p>
                        <p class="research-abstract">A comprehensive study on developing drought-resistant crop varieties and sustainable farming practices to enhance food security in vulnerable regions.</p>
                        <div class="research-sdgs">
                            <img src="../uploads/SDG/SDG 2 ZERO HUNGER.jpg" alt="SDG 2" title="SDG 2">
                            <img src="../uploads/SDG/SDG 1 NO POVERTY.jpg" alt="SDG 1" title="SDG 1">
                        </div>
                        <div class="research-stats">
                            <span class="stat">📄 12 Publications</span>
                            <span class="stat">🏆 3 Awards</span>
                            <span class="stat">👥 8 Researchers</span>
                        </div>
                    </div>
                    <div class="research-actions">
                        <button class="action-btn primary">View Details</button>
                        <button class="action-btn secondary">Download Report</button>
                    </div>
                </div>

                <div class="research-item">
                    <div class="research-header">
                        <div class="completion-badge">Completed</div>
                        <div class="completion-date">Nov 2024</div>
                    </div>
                    <div class="research-body">
                        <h4>Renewable Energy Systems Development</h4>
                        <p class="research-authors">Dr. Robert Kim, Dr. Sarah Johnson, Prof. Ahmed Hassan</p>
                        <p class="research-abstract">Research on renewable energy systems and smart grid technologies to support sustainable urban development and reduce carbon emissions.</p>
                        <div class="research-sdgs">
                            <img src="../uploads/SDG/SDG 7 AFFORDABLE AND CLEAN ENERGY.jpg" alt="SDG 7" title="SDG 7">
                            <img src="../uploads/SDG/SDG 9 INDUSTRY, INNOVATION AND INFRASTRUCTURE.jpg" alt="SDG 9" title="SDG 9">
                        </div>
                        <div class="research-stats">
                            <span class="stat">📄 8 Publications</span>
                            <span class="stat">🏆 2 Awards</span>
                            <span class="stat">👥 6 Researchers</span>
                        </div>
                    </div>
                    <div class="research-actions">
                        <button class="action-btn primary">View Details</button>
                        <button class="action-btn secondary">Download Report</button>
                    </div>
                </div>

                <div class="research-item">
                    <div class="research-header">
                        <div class="completion-badge">Completed</div>
                        <div class="completion-date">Oct 2024</div>
                    </div>
                    <div class="research-body">
                        <h4>Community Health Intervention Program</h4>
                        <p class="research-authors">Dr. Elena Rodriguez, Prof. Ahmed Hassan, Dr. Lisa Park</p>
                        <p class="research-abstract">A comprehensive study on improving healthcare access in underserved communities through mobile health clinics and preventive care programs.</p>
                        <div class="research-sdgs">
                            <img src="../uploads/SDG/SDG 3 GOOD HEALTH AND WELL-BEING.jpg" alt="SDG 3" title="SDG 3">
                            <img src="../uploads/SDG/SDG 1 NO POVERTY.jpg" alt="SDG 1" title="SDG 1">
                        </div>
                        <div class="research-stats">
                            <span class="stat">📄 15 Publications</span>
                            <span class="stat">🏆 4 Awards</span>
                            <span class="stat">👥 10 Researchers</span>
                        </div>
                    </div>
                    <div class="research-actions">
                        <button class="action-btn primary">View Details</button>
                        <button class="action-btn secondary">Download Report</button>
                    </div>
                </div>

                <div class="research-item">
                    <div class="research-header">
                        <div class="completion-badge">Completed</div>
                        <div class="completion-date">Sep 2024</div>
                    </div>
                    <div class="research-body">
                        <h4>Sustainable Urban Development Initiative</h4>
                        <p class="research-authors">Prof. John Chen, Dr. Sarah Johnson, Dr. Maria Santos</p>
                        <p class="research-abstract">Development of sustainable urban planning models focusing on green infrastructure, waste management, and community resilience.</p>
                        <div class="research-sdgs">
                            <img src="../uploads/SDG/SDG 11 SUSTAINABLE CITIES AND COMMUNITIES.jpg" alt="SDG 11" title="SDG 11">
                            <img src="../uploads/SDG/SDG 9 INDUSTRY, INNOVATION AND INFRASTRUCTURE.jpg" alt="SDG 9" title="SDG 9">
                        </div>
                        <div class="research-stats">
                            <span class="stat">📄 10 Publications</span>
                            <span class="stat">🏆 1 Award</span>
                            <span class="stat">👥 7 Researchers</span>
                        </div>
                    </div>
                    <div class="research-actions">
                        <button class="action-btn primary">View Details</button>
                        <button class="action-btn secondary">Download Report</button>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="pagination">
                <button class="page-btn" onclick="previousPage()">← Previous</button>
                <div class="page-numbers">
                    <button class="page-btn active">1</button>
                    <button class="page-btn">2</button>
                    <button class="page-btn">3</button>
                    <button class="page-btn">...</button>
                    <button class="page-btn">45</button>
                </div>
                <button class="page-btn" onclick="nextPage()">Next →</button>
            </div>
        </div>
    </div>
</div>

<style>
.archive-content {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.archive-stats-card {
    background: white;
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 24px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.stats-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.stats-header h2 {
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

.last-updated {
    font-size: 14px;
    color: #64748b;
    background: #f1f5f9;
    padding: 6px 12px;
    border-radius: 8px;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.stat-item {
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

.stat-trend {
    font-size: 12px;
    font-weight: 600;
}

.stat-trend.positive {
    color: #10b981;
}

.archive-controls {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 24px;
    margin-bottom: 24px;
}

.search-section, .filter-section {
    background: white;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.search-section h3, .filter-section h3 {
    font-size: 16px;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 12px;
}

.search-container {
    display: flex;
    gap: 8px;
}

.search-container input {
    flex: 1;
    padding: 10px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
}

.search-btn, .apply-filter-btn, .reset-filter-btn {
    padding: 10px 16px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-btn, .apply-filter-btn {
    background: #10b981;
    color: white;
}

.reset-filter-btn {
    background: #f1f5f9;
    color: #64748b;
    border: 1px solid #e2e8f0;
}

.filter-controls {
    display: flex;
    gap: 12px;
    align-items: center;
}

.filter-controls select {
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
    background: white;
}

.archive-grid {
    background: white;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.archive-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.archive-header h3 {
    font-size: 20px;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

.view-options {
    display: flex;
    gap: 4px;
}

.view-btn {
    padding: 8px 12px;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    color: #64748b;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.3s ease;
}

.view-btn.active {
    background: #10b981;
    color: white;
    border-color: #10b981;
}

.research-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 20px;
    margin-bottom: 24px;
}

.research-item {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    transition: all 0.3s ease;
}

.research-item:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.research-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.completion-badge {
    padding: 4px 8px;
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
}

.completion-date {
    font-size: 12px;
    color: #64748b;
    background: #f1f5f9;
    padding: 4px 8px;
    border-radius: 4px;
}

.research-body h4 {
    font-size: 16px;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 8px 0;
}

.research-authors {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 8px;
}

.research-abstract {
    font-size: 13px;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 12px;
}

.research-sdgs {
    display: flex;
    gap: 6px;
    margin-bottom: 12px;
}

.research-sdgs img {
    width: 24px;
    height: 24px;
    border-radius: 4px;
    object-fit: cover;
}

.research-stats {
    display: flex;
    gap: 16px;
    margin-bottom: 16px;
}

.research-stats .stat {
    font-size: 11px;
    color: #64748b;
}

.research-actions {
    display: flex;
    gap: 8px;
}

.action-btn {
    padding: 6px 12px;
    border: none;
    border-radius: 6px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.action-btn.primary {
    background: #10b981;
    color: white;
}

.action-btn.secondary {
    background: #f1f5f9;
    color: #64748b;
    border: 1px solid #e2e8f0;
}

.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
}

.page-btn {
    padding: 8px 12px;
    border: 1px solid #e2e8f0;
    background: white;
    color: #64748b;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.3s ease;
}

.page-btn:hover {
    background: #f1f5f9;
}

.page-btn.active {
    background: #10b981;
    color: white;
    border-color: #10b981;
}

.page-numbers {
    display: flex;
    gap: 4px;
}
</style>

<script>
function searchArchive() {
    const searchTerm = document.getElementById('archiveSearch').value.toLowerCase();
    console.log('Searching archive for:', searchTerm);
    // Implementation for search functionality
}

function applyFilters() {
    const yearFilter = document.getElementById('yearFilter').value;
    const sdgFilter = document.getElementById('sdgFilter').value;
    console.log('Applying filters:', { year: yearFilter, sdg: sdgFilter });
    // Implementation for filter functionality
}

function resetFilters() {
    document.getElementById('yearFilter').value = '';
    document.getElementById('sdgFilter').value = '';
    document.getElementById('archiveSearch').value = '';
    console.log('Filters reset');
}

function setView(viewType) {
    document.querySelectorAll('.view-btn').forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    console.log('Switching to view:', viewType);
    // Implementation for view switching
}

function previousPage() {
    console.log('Going to previous page');
}

function nextPage() {
    console.log('Going to next page');
}
</script>

<?php include '../footer.php'; ?>
