<?php include '../header.php'; ?>

<link rel="stylesheet" href="analytics-styles.css">

<div class="analytics-page">
    <!-- Banner Section -->
    <div class="analytics-banner">
        <div class="banner-content">
            <h1 class="banner-title">🔍 Completed Research Filter</h1>
            <p class="banner-subtitle">Advanced filtering system for completed research projects and outcomes</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="filter-content">
        <!-- Filter Controls -->
        <div class="filter-controls-card">
            <div class="filter-header">
                <h2>🎯 Filter Completed Research</h2>
                <button class="reset-btn" onclick="resetFilters()">Reset All</button>
            </div>
            
            <div class="filter-sections">
                <!-- Search Section -->
                <div class="filter-section">
                    <h3>🔍 Search</h3>
                    <div class="search-container">
                        <input type="text" id="searchInput" placeholder="Search completed research titles, authors, or keywords..." onkeyup="applyFilters()">
                        <button class="search-btn" onclick="applyFilters()">🔍</button>
                    </div>
                </div>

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
                    <h3>📅 Completion Details</h3>
                    <div class="filter-row">
                        <select id="yearFilter" onchange="applyFilters()">
                            <option value="">All Years</option>
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                            <option value="2022">2022</option>
                            <option value="2021">2021</option>
                            <option value="2020">2020</option>
                        </select>
                        <select id="awardFilter" onchange="applyFilters()">
                            <option value="">All Projects</option>
                            <option value="awarded">Award Winning</option>
                            <option value="non-awarded">Non-Awarded</option>
                        </select>
                        <select id="departmentFilter" onchange="applyFilters()">
                            <option value="">All Departments</option>
                            <option value="agriculture">Agriculture</option>
                            <option value="engineering">Engineering</option>
                            <option value="health">Health Sciences</option>
                            <option value="environment">Environmental Science</option>
                            <option value="education">Education</option>
                        </select>
                    </div>
                </div>

                <div class="filter-section">
                    <h3>📊 Impact Metrics</h3>
                    <div class="filter-row">
                        <select id="impactFilter" onchange="applyFilters()">
                            <option value="">All Impact Levels</option>
                            <option value="high">High Impact</option>
                            <option value="medium">Medium Impact</option>
                            <option value="low">Low Impact</option>
                        </select>
                        <select id="publicationFilter" onchange="applyFilters()">
                            <option value="">All Publication Counts</option>
                            <option value="10+">10+ Publications</option>
                            <option value="5-10">5-10 Publications</option>
                            <option value="1-5">1-5 Publications</option>
                            <option value="0">No Publications</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Section -->
        <div class="results-section">
            <div class="results-header">
                <h2>📊 Filter Results</h2>
                <div class="results-info">
                    <span id="resultCount">892</span> completed projects found
                </div>
            </div>

            <div class="results-grid" id="resultsGrid">
                <!-- Sample Completed Research Cards -->
                <div class="research-card">
                    <div class="research-header">
                        <div class="research-sdgs">
                            <img src="../uploads/SDG/SDG 2 ZERO HUNGER.jpg" alt="SDG 2" title="SDG 2">
                            <img src="../uploads/SDG/SDG 1 NO POVERTY.jpg" alt="SDG 1" title="SDG 1">
                        </div>
                        <div class="research-status completed">Completed</div>
                        <div class="research-award">🏆 Award Winner</div>
                    </div>
                    <div class="research-body">
                        <h4>Agricultural Innovation for Food Security</h4>
                        <p class="research-authors">Dr. Maria Santos, Prof. John Chen, Dr. Robert Kim</p>
                        <p class="research-description">A comprehensive study on developing drought-resistant crop varieties and sustainable farming practices to enhance food security in vulnerable regions.</p>
                        <div class="research-meta">
                            <span class="meta-item">📅 Dec 2024</span>
                            <span class="meta-item">🏆 3 Awards</span>
                            <span class="meta-item">📄 12 Publications</span>
                            <span class="meta-item">👥 8 Researchers</span>
                        </div>
                        <div class="research-impact">
                            <div class="impact-badge high">High Impact</div>
                            <div class="impact-stats">
                                <span>50,000+ Beneficiaries</span>
                                <span>85% Yield Increase</span>
                            </div>
                        </div>
                    </div>
                    <div class="research-actions">
                        <button class="action-btn primary">View Details</button>
                        <button class="action-btn secondary">Download Report</button>
                        <button class="action-btn tertiary">View Success Story</button>
                    </div>
                </div>

                <div class="research-card">
                    <div class="research-header">
                        <div class="research-sdgs">
                            <img src="../uploads/SDG/SDG 7 AFFORDABLE AND CLEAN ENERGY.jpg" alt="SDG 7" title="SDG 7">
                            <img src="../uploads/SDG/SDG 9 INDUSTRY, INNOVATION AND INFRASTRUCTURE.jpg" alt="SDG 9" title="SDG 9">
                        </div>
                        <div class="research-status completed">Completed</div>
                        <div class="research-award">🏆 Award Winner</div>
                    </div>
                    <div class="research-body">
                        <h4>Renewable Energy Systems Development</h4>
                        <p class="research-authors">Dr. Robert Kim, Dr. Sarah Johnson, Prof. Ahmed Hassan</p>
                        <p class="research-description">Research on renewable energy systems and smart grid technologies to support sustainable urban development and reduce carbon emissions.</p>
                        <div class="research-meta">
                            <span class="meta-item">📅 Nov 2024</span>
                            <span class="meta-item">🏆 2 Awards</span>
                            <span class="meta-item">📄 8 Publications</span>
                            <span class="meta-item">👥 6 Researchers</span>
                        </div>
                        <div class="research-impact">
                            <div class="impact-badge high">High Impact</div>
                            <div class="impact-stats">
                                <span>10,000+ Households</span>
                                <span>40% Carbon Reduction</span>
                            </div>
                        </div>
                    </div>
                    <div class="research-actions">
                        <button class="action-btn primary">View Details</button>
                        <button class="action-btn secondary">Download Report</button>
                        <button class="action-btn tertiary">View Success Story</button>
                    </div>
                </div>

                <div class="research-card">
                    <div class="research-header">
                        <div class="research-sdgs">
                            <img src="../uploads/SDG/SDG 3 GOOD HEALTH AND WELL-BEING.jpg" alt="SDG 3" title="SDG 3">
                            <img src="../uploads/SDG/SDG 1 NO POVERTY.jpg" alt="SDG 1" title="SDG 1">
                        </div>
                        <div class="research-status completed">Completed</div>
                        <div class="research-award">🏆 Award Winner</div>
                    </div>
                    <div class="research-body">
                        <h4>Community Health Intervention Program</h4>
                        <p class="research-authors">Dr. Elena Rodriguez, Prof. Ahmed Hassan, Dr. Lisa Park</p>
                        <p class="research-description">A comprehensive study on improving healthcare access in underserved communities through mobile health clinics and preventive care programs.</p>
                        <div class="research-meta">
                            <span class="meta-item">📅 Oct 2024</span>
                            <span class="meta-item">🏆 4 Awards</span>
                            <span class="meta-item">📄 15 Publications</span>
                            <span class="meta-item">👥 10 Researchers</span>
                        </div>
                        <div class="research-impact">
                            <div class="impact-badge high">High Impact</div>
                            <div class="impact-stats">
                                <span>25,000+ Patients</span>
                                <span>60% Health Improvement</span>
                            </div>
                        </div>
                    </div>
                    <div class="research-actions">
                        <button class="action-btn primary">View Details</button>
                        <button class="action-btn secondary">Download Report</button>
                        <button class="action-btn tertiary">View Success Story</button>
                    </div>
                </div>

                <div class="research-card">
                    <div class="research-header">
                        <div class="research-sdgs">
                            <img src="../uploads/SDG/SDG 11 SUSTAINABLE CITIES AND COMMUNITIES.jpg" alt="SDG 11" title="SDG 11">
                            <img src="../uploads/SDG/SDG 9 INDUSTRY, INNOVATION AND INFRASTRUCTURE.jpg" alt="SDG 9" title="SDG 9">
                        </div>
                        <div class="research-status completed">Completed</div>
                    </div>
                    <div class="research-body">
                        <h4>Sustainable Urban Development Initiative</h4>
                        <p class="research-authors">Prof. John Chen, Dr. Sarah Johnson, Dr. Maria Santos</p>
                        <p class="research-description">Development of sustainable urban planning models focusing on green infrastructure, waste management, and community resilience.</p>
                        <div class="research-meta">
                            <span class="meta-item">📅 Sep 2024</span>
                            <span class="meta-item">🏆 1 Award</span>
                            <span class="meta-item">📄 10 Publications</span>
                            <span class="meta-item">👥 7 Researchers</span>
                        </div>
                        <div class="research-impact">
                            <div class="impact-badge medium">Medium Impact</div>
                            <div class="impact-stats">
                                <span>8 Cities Adopted</span>
                                <span>70% Waste Reduction</span>
                            </div>
                        </div>
                    </div>
                    <div class="research-actions">
                        <button class="action-btn primary">View Details</button>
                        <button class="action-btn secondary">Download Report</button>
                        <button class="action-btn tertiary">View Success Story</button>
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
                    <button class="page-btn">89</button>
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
    flex-wrap: wrap;
}

.filter-row select {
    flex: 1;
    min-width: 200px;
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
    flex-wrap: wrap;
    gap: 8px;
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

.research-award {
    font-size: 12px;
    color: #f59e0b;
    background: rgba(245, 158, 11, 0.1);
    padding: 2px 6px;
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

.research-description {
    font-size: 13px;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 12px;
}

.research-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 12px;
}

.meta-item {
    font-size: 11px;
    color: #64748b;
    background: #f1f5f9;
    padding: 4px 8px;
    border-radius: 4px;
}

.research-impact {
    margin-bottom: 16px;
}

.impact-badge {
    display: inline-block;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    font-weight: 600;
    margin-bottom: 8px;
}

.impact-badge.high {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
}

.impact-badge.medium {
    background: rgba(245, 158, 11, 0.1);
    color: #f59e0b;
}

.impact-badge.low {
    background: rgba(239, 68, 68, 0.1);
    color: #ef4444;
}

.impact-stats {
    display: flex;
    gap: 12px;
    font-size: 11px;
    color: #64748b;
}

.research-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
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

.action-btn.tertiary {
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fbbf24;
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
    const awardFilter = document.getElementById('awardFilter').value;
    const departmentFilter = document.getElementById('departmentFilter').value;
    const impactFilter = document.getElementById('impactFilter').value;
    const publicationFilter = document.getElementById('publicationFilter').value;
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    
    console.log('Applying filters:', {
        sdgs: selectedSDGs,
        year: yearFilter,
        award: awardFilter,
        department: departmentFilter,
        impact: impactFilter,
        publications: publicationFilter,
        search: searchTerm
    });
    
    // Update result count (simulated)
    let count = 892;
    if (selectedSDGs.length > 0) count = Math.floor(count * 0.3);
    if (yearFilter) count = Math.floor(count * 0.7);
    if (awardFilter) count = Math.floor(count * 0.8);
    if (departmentFilter) count = Math.floor(count * 0.6);
    if (impactFilter) count = Math.floor(count * 0.7);
    if (publicationFilter) count = Math.floor(count * 0.8);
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
    document.getElementById('awardFilter').value = '';
    document.getElementById('departmentFilter').value = '';
    document.getElementById('impactFilter').value = '';
    document.getElementById('publicationFilter').value = '';
    document.getElementById('searchInput').value = '';
    
    // Reset result count
    document.getElementById('resultCount').textContent = '892';
}

function previousPage() {
    console.log('Going to previous page');
}

function nextPage() {
    console.log('Going to next page');
}
</script>

<?php include '../footer.php'; ?>
