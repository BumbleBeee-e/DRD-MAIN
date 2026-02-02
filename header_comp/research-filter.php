<?php include '../header.php'; ?>

<link rel="stylesheet" href="analytics-styles.css">

<div class="analytics-page">
    <!-- Banner Section -->
    <div class="analytics-banner">
        <div class="banner-content">
            <h1 class="banner-title">🔍 SDG Research Filter</h1>
            <p class="banner-subtitle">Advanced filtering system for SDG-aligned research projects</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="filter-content">
        <!-- Filter Controls -->
        <div class="filter-controls-card">
            <div class="filter-header">
                <h2>🎯 Filter Research</h2>
                <button class="reset-btn" onclick="resetFilters()">Reset All</button>
            </div>
            
            <div class="filter-sections">
                <!-- SDG Selection -->
                <div class="filter-section">
                    <h3>🌍 Sustainable Development Goals</h3>
                    <div class="sdg-filter-grid">
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg1" value="1" onchange="applyFilters()">
                            <label for="sdg1">
                                <img src="../uploads/SDG/SDG 1 NO POVERTY.jpg" alt="SDG 1">
                                <span>SDG 1</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg2" value="2" onchange="applyFilters()">
                            <label for="sdg2">
                                <img src="../uploads/SDG/SDG 2 ZERO HUNGER.jpg" alt="SDG 2">
                                <span>SDG 2</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg3" value="3" onchange="applyFilters()">
                            <label for="sdg3">
                                <img src="../uploads/SDG/SDG 3 GOOD HEALTH AND WELL-BEING.jpg" alt="SDG 3">
                                <span>SDG 3</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg4" value="4" onchange="applyFilters()">
                            <label for="sdg4">
                                <img src="../uploads/SDG/SDG 4 QUALITY EDUCATION.jpg" alt="SDG 4">
                                <span>SDG 4</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg5" value="5" onchange="applyFilters()">
                            <label for="sdg5">
                                <img src="../uploads/SDG/SDG 5 GENDER EQUALITY.jpg" alt="SDG 5">
                                <span>SDG 5</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg6" value="6" onchange="applyFilters()">
                            <label for="sdg6">
                                <img src="../uploads/SDG/SDG 6 CLEAN WATER AND SANITATION.jpg" alt="SDG 6">
                                <span>SDG 6</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg7" value="7" onchange="applyFilters()">
                            <label for="sdg7">
                                <img src="../uploads/SDG/SDG 7 AFFORDABLE AND CLEAN ENERGY.jpg" alt="SDG 7">
                                <span>SDG 7</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg8" value="8" onchange="applyFilters()">
                            <label for="sdg8">
                                <img src="../uploads/SDG/SDG 8 DECENT WORK AND ECONOMIC GROWTH.jpg" alt="SDG 8">
                                <span>SDG 8</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg9" value="9" onchange="applyFilters()">
                            <label for="sdg9">
                                <img src="../uploads/SDG/SDG 9 INDUSTRY, INNOVATION AND INFRASTRUCTURE.jpg" alt="SDG 9">
                                <span>SDG 9</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg10" value="10" onchange="applyFilters()">
                            <label for="sdg10">
                                <img src="../uploads/SDG/SDG 10 REDUCED INEQUALITIES.jpg" alt="SDG 10">
                                <span>SDG 10</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg11" value="11" onchange="applyFilters()">
                            <label for="sdg11">
                                <img src="../uploads/SDG/SDG 11 SUSTAINABLE CITIES AND COMMUNITIES.jpg" alt="SDG 11">
                                <span>SDG 11</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg12" value="12" onchange="applyFilters()">
                            <label for="sdg12">
                                <img src="../uploads/SDG/SDG 12 RESPONSIBLE CONSUMPTION AND PRODUCTION.jpg" alt="SDG 12">
                                <span>SDG 12</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg13" value="13" onchange="applyFilters()">
                            <label for="sdg13">
                                <img src="../uploads/SDG/SDG 113 CLIMATE ACTION.jpg" alt="SDG 13">
                                <span>SDG 13</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg14" value="14" onchange="applyFilters()">
                            <label for="sdg14">
                                <img src="../uploads/SDG/SDG 14 LIFE BELOW WATER.jpg" alt="SDG 14">
                                <span>SDG 14</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg15" value="15" onchange="applyFilters()">
                            <label for="sdg15">
                                <img src="../uploads/SDG/SDG 15 LIFE ON LAND.jpg" alt="SDG 15">
                                <span>SDG 15</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg16" value="16" onchange="applyFilters()">
                            <label for="sdg16">
                                <img src="../uploads/SDG/SDG 16 PEACE, JUSTICE AND STRONG INSTITUTIONS.jpg" alt="SDG 16">
                                <span>SDG 16</span>
                            </label>
                        </div>
                        <div class="sdg-filter-item">
                            <input type="checkbox" id="sdg17" value="17" onchange="applyFilters()">
                            <label for="sdg17">
                                <img src="../uploads/SDG/SDG 17 PARTNERSHIP FOR THE GOALS.jpg" alt="SDG 17">
                                <span>SDG 17</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Additional Filters -->
                <div class="filter-section">
                    <h3>📅 Time Period</h3>
                    <div class="filter-row">
                        <select id="yearFilter" onchange="applyFilters()">
                            <option value="">All Years</option>
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                            <option value="2022">2022</option>
                            <option value="2021">2021</option>
                            <option value="2020">2020</option>
                        </select>
                        <select id="statusFilter" onchange="applyFilters()">
                            <option value="">All Status</option>
                            <option value="completed">Completed</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="planned">Planned</option>
                        </select>
                    </div>
                </div>

                <div class="filter-section">
                    <h3>🔍 Search</h3>
                    <div class="search-container">
                        <input type="text" id="searchInput" placeholder="Search research titles, authors, or keywords..." onkeyup="applyFilters()">
                        <button class="search-btn" onclick="applyFilters()">🔍</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Section -->
        <div class="results-section">
            <div class="results-header">
                <h2>📊 Filter Results</h2>
                <div class="results-info">
                    <span id="resultCount">873</span> research projects found
                </div>
            </div>

            <div class="results-grid" id="resultsGrid">
                <!-- Sample Research Cards -->
                <div class="research-card">
                    <div class="research-header">
                        <div class="research-sdgs">
                            <img src="../uploads/SDG/SDG 3 GOOD HEALTH AND WELL-BEING.jpg" alt="SDG 3" title="SDG 3">
                            <img src="../uploads/SDG/SDG 1 NO POVERTY.jpg" alt="SDG 1" title="SDG 1">
                        </div>
                        <div class="research-status completed">Completed</div>
                    </div>
                    <div class="research-body">
                        <h3>Community Health Intervention Program</h3>
                        <p class="research-authors">Dr. Maria Santos, Prof. John Chen</p>
                        <p class="research-description">A comprehensive study on improving healthcare access in underserved communities through mobile health clinics and preventive care programs.</p>
                        <div class="research-meta">
                            <span class="meta-item">📅 2024</span>
                            <span class="meta-item">👥 5 Researchers</span>
                            <span class="meta-item">📄 12 Publications</span>
                        </div>
                    </div>
                    <div class="research-actions">
                        <button class="action-btn primary">View Details</button>
                        <button class="action-btn secondary">Download Report</button>
                    </div>
                </div>

                <div class="research-card">
                    <div class="research-header">
                        <div class="research-sdgs">
                            <img src="../uploads/SDG/SDG 9 INDUSTRY, INNOVATION AND INFRASTRUCTURE.jpg" alt="SDG 9" title="SDG 9">
                            <img src="../uploads/SDG/SDG 7 AFFORDABLE AND CLEAN ENERGY.jpg" alt="SDG 7" title="SDG 7">
                        </div>
                        <div class="research-status ongoing">Ongoing</div>
                    </div>
                    <div class="research-body">
                        <h3>Sustainable Energy Infrastructure Development</h3>
                        <p class="research-authors">Dr. Robert Kim, Dr. Sarah Johnson</p>
                        <p class="research-description">Research on renewable energy systems and smart grid technologies to support sustainable urban development and reduce carbon emissions.</p>
                        <div class="research-meta">
                            <span class="meta-item">📅 2024</span>
                            <span class="meta-item">👥 8 Researchers</span>
                            <span class="meta-item">📄 6 Publications</span>
                        </div>
                    </div>
                    <div class="research-actions">
                        <button class="action-btn primary">View Details</button>
                        <button class="action-btn secondary">Download Report</button>
                    </div>
                </div>

                <div class="research-card">
                    <div class="research-header">
                        <div class="research-sdgs">
                            <img src="../uploads/SDG/SDG 2 ZERO HUNGER.jpg" alt="SDG 2" title="SDG 2">
                            <img src="../uploads/SDG/SDG 1 NO POVERTY.jpg" alt="SDG 1" title="SDG 1">
                        </div>
                        <div class="research-status ongoing">Ongoing</div>
                    </div>
                    <div class="research-body">
                        <h3>Agricultural Innovation for Food Security</h3>
                        <p class="research-authors">Dr. Elena Rodriguez, Prof. Ahmed Hassan</p>
                        <p class="research-description">Development of drought-resistant crop varieties and sustainable farming practices to enhance food security in vulnerable regions.</p>
                        <div class="research-meta">
                            <span class="meta-item">📅 2024</span>
                            <span class="meta-item">👥 6 Researchers</span>
                            <span class="meta-item">📄 8 Publications</span>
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
                    <button class="page-btn">25</button>
                </div>
                <button class="page-btn" onclick="nextPage()">Next →</button>
            </div>
        </div>
    </div>
</div>

<style>
.filter-content {
    max-width: 1400px;
    margin: 0 auto;
    padding: 20px;
}

.filter-controls-card {
    background: white;
    border-radius: 16px;
    padding: 30px;
    margin-bottom: 24px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.filter-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.filter-header h2 {
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

.reset-btn {
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    color: #64748b;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.reset-btn:hover {
    background: #e2e8f0;
}

.filter-sections {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.filter-section h3 {
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 16px;
}

.sdg-filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 12px;
}

.sdg-filter-item {
    position: relative;
}

.sdg-filter-item input[type="checkbox"] {
    position: absolute;
    opacity: 0;
}

.sdg-filter-item label {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    padding: 8px;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.sdg-filter-item label:hover {
    border-color: #10b981;
    background: rgba(16, 185, 129, 0.05);
}

.sdg-filter-item input[type="checkbox"]:checked + label {
    border-color: #10b981;
    background: rgba(16, 185, 129, 0.1);
}

.sdg-filter-item img {
    width: 40px;
    height: 40px;
    border-radius: 6px;
    object-fit: cover;
}

.sdg-filter-item span {
    font-size: 10px;
    font-weight: 600;
    color: #64748b;
}

.filter-row {
    display: flex;
    gap: 16px;
}

.filter-row select {
    flex: 1;
    padding: 10px 12px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 14px;
    background: white;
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

.search-btn {
    padding: 10px 16px;
    background: #10b981;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
}

.results-section {
    background: white;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.results-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.results-header h2 {
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
}

.results-info {
    font-size: 14px;
    color: #64748b;
}

#resultCount {
    font-weight: 700;
    color: #10b981;
}

.results-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 20px;
    margin-bottom: 24px;
}

.research-card {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    transition: all 0.3s ease;
}

.research-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.research-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.research-sdgs {
    display: flex;
    gap: 6px;
}

.research-sdgs img {
    width: 24px;
    height: 24px;
    border-radius: 4px;
    object-fit: cover;
}

.research-status {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
}

.research-status.completed {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
}

.research-status.ongoing {
    background: rgba(245, 158, 11, 0.1);
    color: #f59e0b;
}

.research-body h3 {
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

.research-description {
    font-size: 13px;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 12px;
}

.research-meta {
    display: flex;
    gap: 16px;
    margin-bottom: 16px;
}

.meta-item {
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
function applyFilters() {
    // Get selected SDGs
    const selectedSDGs = [];
    for (let i = 1; i <= 17; i++) {
        const checkbox = document.getElementById(`sdg${i}`);
        if (checkbox && checkbox.checked) {
            selectedSDGs.push(i);
        }
    }
    
    const yearFilter = document.getElementById('yearFilter').value;
    const statusFilter = document.getElementById('statusFilter').value;
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    
    console.log('Applying filters:', {
        sdgs: selectedSDGs,
        year: yearFilter,
        status: statusFilter,
        search: searchTerm
    });
    
    // Update result count (simulated)
    let count = 873;
    if (selectedSDGs.length > 0) count = Math.floor(count * 0.3);
    if (yearFilter) count = Math.floor(count * 0.7);
    if (statusFilter) count = Math.floor(count * 0.8);
    if (searchTerm) count = Math.floor(count * 0.5);
    
    document.getElementById('resultCount').textContent = count;
}

function resetFilters() {
    // Reset all checkboxes
    for (let i = 1; i <= 17; i++) {
        const checkbox = document.getElementById(`sdg${i}`);
        if (checkbox) checkbox.checked = false;
    }
    
    // Reset selects
    document.getElementById('yearFilter').value = '';
    document.getElementById('statusFilter').value = '';
    document.getElementById('searchInput').value = '';
    
    // Reset result count
    document.getElementById('resultCount').textContent = '873';
}

function previousPage() {
    console.log('Going to previous page');
}

function nextPage() {
    console.log('Going to next page');
}
</script>

<?php include '../footer.php'; ?>
