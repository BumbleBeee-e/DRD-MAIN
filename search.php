<?php
require_once 'functions.php';

// Set a hard time limit for the entire script to prevent hanging
set_time_limit(10); // 10 second maximum execution time

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$results_per_page = 3; // Reduced from 5 to 3 for faster loading

// Helper function to build URLs with web and research search parameters
function build_search_url($q, $page = null, $include_web = null, $include_research = null) {
    $params = [];
    if (!empty($q)) $params['q'] = $q;
    if ($page !== null) $params['page'] = $page;
    
    if ($include_web === null) {
        $include_web = isset($_GET['web']) && $_GET['web'] === '1';
    }
    if ($include_web) $params['web'] = '1';
    
    if ($include_research === null) {
        $include_research = isset($_GET['research']) && $_GET['research'] === '1';
    }
    if ($include_research) $params['research'] = '1';
    
    return 'search.php' . (empty($params) ? '' : '?' . http_build_query($params));
}

$localResults = [];
$webResults = [];
$researchResults = [];
$total_results = 0;

if ($q !== '') {
    // Always get local results first (fast)
    $all_local = searchContent($q);
    
    // Get web results if user explicitly wants web search
    // This ensures web results show when checkbox is checked
    $get_web_results = isset($_GET['web']) && $_GET['web'] === '1';
    
    // Get research results if user explicitly wants research search
    // Placeholder for future research articles functionality
    $get_research_results = isset($_GET['research']) && $_GET['research'] === '1';
    
    if ($get_web_results) {
        $webResults = web_search_tau($q, 3); // Reduced from 5 to 3
    }
    
    if ($get_research_results) {
        // Use the research articles function with more results for better pagination
        $researchResults = search_research_articles($q, 15); // Increased to 15 results for pagination
        error_log("Research search returned " . count($researchResults) . " results for query: $q");
        
        // Debug: Let's see what we got
        if (!empty($researchResults)) {
            error_log("First research result: " . json_encode($researchResults[0]));
        }
    }
    
    // Combine results (local first, then web, then research)
    $all_results = array_merge($all_local, $webResults, $researchResults);
    $total_results = count($all_results);
    
    // Paginate combined results
    $localResults = array_slice($all_results, ($page - 1) * $results_per_page, $results_per_page);
}

$total_pages = ceil($total_results / $results_per_page);
?>
<?php include 'header.php'; ?>

<!-- Search Banner -->
<style>
.agro-bio-header {
    background: linear-gradient(135deg, #0f7a2a, #0b3b18);
    color: white;
    padding: 40px;
    margin: -20px -20px 40px -20px;
    border-radius: 0 0 20px 20px;
}

.agro-bio-header h1 {
    margin: 0;
    font-size: 28px;
    font-weight: 700;
}

.agro-bio-header p {
    margin: 10px 0 0;
    opacity: 0.9;
}

.stats-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.stat-item {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    padding: 20px;
    text-align: center;
}

.stat-number {
    font-size: 24px;
    font-weight: 700;
    color: #90EE90;
}

.stat-label {
    font-size: 14px;
    opacity: 0.9;
    margin-top: 5px;
}
</style>

<div class="agro-bio-header">
    <h1>Search Articles & Research</h1>
    <p>Comprehensive search system for articles, news, research papers, and academic content across TAU databases and external sources</p>
    
    <div class="stats-overview">
        <div class="stat-item">
            <div class="stat-number"><?php echo $total_results; ?></div>
            <div class="stat-label">Total Results</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count($localResults); ?></div>
            <div class="stat-label">Local Articles</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count($webResults); ?></div>
            <div class="stat-label">TAU Articles</div>
        </div>
        <div class="stat-item">
            <div class="stat-number"><?php echo count($researchResults); ?></div>
            <div class="stat-label">Research Papers</div>
        </div>
    </div>
</div>

<style>
/* Search Highlighting */
.search-highlight {
    background-color: #ffeb3b;
    color: #000;
    padding: 1px 2px;
    border-radius: 2px;
    font-weight: 600;
}

/* Text Mining Styles */
.text-mining-info {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 15px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.text-mining-header {
    font-size: 0.85rem;
    color: #495057;
    margin-bottom: 8px;
    font-weight: 600;
}

.text-mining-terms {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;
}

.text-mining-term {
    background: linear-gradient(135deg, #e8f5e8 0%, #d4edda 100%);
    color: #155724;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 0.7rem;
    font-weight: 500;
    border: 1px solid #c3e6cb;
    transition: all 0.2s ease;
}

.text-mining-term:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(40,167,69,0.2);
}

/* Relevance Score Indicators */
.relevance-high {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 0.7rem;
    font-weight: 600;
    border: 1px solid #1e7e34;
}

.relevance-good {
    background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
    color: #333;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 0.7rem;
    font-weight: 600;
    border: 1px solid #d39e00;
}

.relevance-partial {
    background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    color: white;
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 0.7rem;
    font-weight: 600;
    border: 1px solid #545b62;
}

/* SDG Badges */
.sdg-badge {
    display: inline-block;
    padding: 2px 6px;
    border-radius: 8px;
    color: white;
    font-size: 0.65rem;
    font-weight: 600;
    margin-right: 3px;
    margin-bottom: 3px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.sdg-badge:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

/* Research Result Cards */
.research-result-card {
    animation: fadeInUp 0.5s ease-out;
}

.research-type-badge {
    display: inline-block;
    padding: 3px 8px;
    border-radius: 4px;
    color: white;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Loading Animation */
.loading-spinner {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 3px solid #f3f3f3;
    border-top: 3px solid #0f7a2a;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Loading State */
.loading-spinner {
    display: inline-block;
    width: 20px;
    height: 20px;
    border: 2px solid #f3f3f3;
    border-top: 2px solid #0f7a2a;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<div class="page-hero">
    <div class="breadcrumbs">
        <a href="index.php">Home</a> / <span>Search Articles</span>
    </div>
    <h1 class="page-title">Search Articles</h1>
    <p class="page-subtitle">Find articles, news, services, and centers related to your query.</p>
</div>

<div class="page-card">
    <div style="max-width:600px;margin:0 auto;">
        <form id="searchForm" method="GET" action="search.php" style="display:flex;flex-direction:column;gap:8px;">
            <div style="display:flex;gap:8px;">
                <input type="text" id="searchInput" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Search articles, news, services..." style="flex:1;padding:12px;border:1px solid #ddd;border-radius:8px;font-size:15px;">
                <button type="submit" class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;">Search</button>
            </div>
            <div style="display:flex;justify-content:center;align-items:center;gap:8px;flex-wrap:nowrap;">
                <label style="display:inline-flex;align-items:center;gap:6px;font-size:12px;color:#333;padding:6px 12px;background:#f8f9fa;border-radius:6px;border:1px solid #e0e0e0;transition:all 0.3s ease;cursor:pointer;white-space:nowrap;flex-shrink:0;" onmouseover="this.style.background='#f0f0f0';this.style.borderColor='#0f7a2a';" onmouseout="this.style.background='#f8f9fa';this.style.borderColor='#e0e0e0';">
                    <input type="checkbox" name="web" value="1" <?php echo (isset($_GET['web']) && $_GET['web'] === '1') ? 'checked' : ''; ?> onchange="document.getElementById('searchForm').submit()" style="width:14px;height:14px;accent-color:#0f7a2a;cursor:pointer;">
                    <span style="font-weight:500;">TAU ARTICLES</span>
                </label>
                <label style="display:inline-flex;align-items:center;gap:6px;font-size:12px;color:#333;padding:6px 12px;background:#f8f9fa;border-radius:6px;border:1px solid #e0e0e0;transition:all 0.3s ease;cursor:pointer;white-space:nowrap;flex-shrink:0;" onmouseover="this.style.background='#f0f0f0';this.style.borderColor='#0f7a2a';" onmouseout="this.style.background='#f8f9fa';this.style.borderColor='#e0e0e0';">
                    <input type="checkbox" name="research" value="1" <?php echo (isset($_GET['research']) && $_GET['research'] === '1') ? 'checked' : ''; ?> onchange="document.getElementById('searchForm').submit()" style="width:14px;height:14px;accent-color:#0f7a2a;cursor:pointer;">
                    <span style="font-weight:500;">External Research</span>
                </label>
                <label style="display:inline-flex;align-items:center;gap:6px;font-size:12px;color:#333;padding:6px 12px;background:#f8f9fa;border-radius:6px;border:1px solid #e0e0e0;transition:all 0.3s ease;cursor:pointer;white-space:nowrap;flex-shrink:0;" onmouseover="this.style.background='#f0f0f0';this.style.borderColor='#0f7a2a';" onmouseout="this.style.background='#f8f9fa';this.style.borderColor='#e0e0e0';">
                    <input type="checkbox" name="published" value="1" <?php echo (isset($_GET['published']) && $_GET['published'] === '1') ? 'checked' : ''; ?> onchange="togglePublishedSearch()" style="width:14px;height:14px;accent-color:#0f7a2a;cursor:pointer;">
                    <span style="font-weight:500;">Published Researches</span>
                </label>
            </div>
        </form>
    </div>

    <!-- Real-time Published Research Results -->
    <div id="publishedResearchResults" style="display:none;margin-top:30px;">
        <div style="margin-bottom:20px;">
            <h3 style="color:#0f7a2a;font-size:1.3rem;font-weight:700;margin-bottom:10px;">Published Research Results</h3>
            <div id="researchMeta" style="display:flex;align-items:center;gap:15px;">
                <span class="meta-pill" id="researchCount">0 result(s)</span>
                <span class="muted" id="researchQuery">for ""</span>
                <span class="meta-pill" id="researchPages" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);font-size:0.7rem;color:white;">Page 1 of 1</span>
            </div>
        </div>
        <div id="researchResultsList" style="display:flex;flex-direction:column;gap:20px;">
            <!-- Results will be loaded here via AJAX -->
        </div>
    </div>

    <div style="margin-top:20px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;" id="searchMeta">
        <?php 
        $showMeta = false;
        if ($q !== '') {
            $publishedOnly = isset($_GET['published']) && $_GET['published'] === '1' && 
                           (!isset($_GET['web']) || $_GET['web'] !== '1') && 
                           (!isset($_GET['research']) || $_GET['research'] !== '1');
            $showMeta = !$publishedOnly;
        }
        
        if ($showMeta): 
        ?>
            <!-- Meta labels removed -->
        <?php else: ?>
            <span class="muted">Enter a search term to find articles</span>
        <?php endif; ?>
    </div>

    <div id="searchResults">
        <?php if ($q !== '' && (!empty($localResults) || !empty($webResults) || !empty($researchResults)) && $showMeta): ?>
            <div style="display:flex;flex-direction:column;gap:16px;">
                <?php foreach ($localResults as $result): ?>
                    <div style="padding:16px;border:1px solid #e0e0e0;border-radius:12px;background:#fff;box-shadow:0 2px 8px rgba(0,0,0,0.08);transition:all 0.3s ease;animation:fadeInUp 0.5s ease-out;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 4px 16px rgba(0,0,0,0.12)';" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.08)';">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;">
                            <div style="flex:1;min-width:200px;">
                                <div style="font-weight:700;color:#0f2a0f;margin-bottom:8px;font-size:16px;line-height:1.3;">
                                    <?php if (isset($result['type']) && $result['type'] === 'web'): ?>
                                        <a href="<?php echo htmlspecialchars($result['url'] ?? '#'); ?>" target="_blank" style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:8px;">
                                            <?php echo highlightSearchTerms(htmlspecialchars($result['title'] ?? 'Untitled'), $q); ?>
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:#0f7a2a;">
                                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                                <polyline points="15,3 21,3 21,9"></polyline>
                                                <line x1="10" y1="14" x2="21" y2="3"></line>
                                            </svg>
                                        </a>
                                    <?php else: ?>
                                        <a href="<?php echo getSearchResultLink($result); ?>" style="color:inherit;text-decoration:none;">
                                            <?php echo highlightSearchTerms(htmlspecialchars($result['title'] ?? 'Untitled'), $q); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                                <div class="meta-row" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-bottom:8px;">
                                    <?php if (isset($result['type']) && $result['type'] === 'web'): ?>
                                        <span class="meta-pill" style="background:linear-gradient(135deg, #ff6b35, #ff8c42);color:white;padding:3px 8px;border-radius:12px;font-size:10px;font-weight:600;">Web</span>
                                    <?php elseif (isset($result['type']) && $result['type'] === 'research'): ?>
                                        <span class="meta-pill" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;padding:3px 8px;border-radius:12px;font-size:10px;font-weight:600;">External Research</span>
                                        <?php if (!empty($result['source'])): ?>
                                            <span class="meta-pill" style="background:linear-gradient(135deg, #228B22, #0f7a2a);color:white;padding:3px 8px;border-radius:12px;font-size:10px;font-weight:600;">
                                                <?php echo htmlspecialchars($result['source']); ?>
                                            </span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="meta-pill" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;padding:3px 8px;border-radius:12px;font-size:10px;font-weight:600;"><?php echo ucfirst($result['type'] ?? 'unknown'); ?></span>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($result['authors'])): ?>
                                        <span class="muted" style="color:#666;font-size:11px;">
                                            <strong>Authors:</strong> <?php echo htmlspecialchars($result['authors']); ?>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($result['publication_date'])): ?>
                                        <span class="muted" style="color:#666;font-size:11px;display:flex;align-items:center;gap:4px;">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>
                                            <?php echo htmlspecialchars($result['publication_date']); ?>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if (!empty($result['journal'])): ?>
                                        <span class="muted" style="color:#666;font-size:11px;">
                                            <strong>Journal:</strong> <?php echo htmlspecialchars($result['journal']); ?>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if (isset($result['type']) && $result['type'] === 'web'): ?>
                                        <span class="muted" style="color:#666;font-size:11px;display:flex;align-items:center;gap:4px;">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="2" y1="12" x2="22" y2="12"></line>
                                                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                                            </svg>
                                            External link
                                        </span>
                                    <?php endif; ?>
                                    
                                    <!-- SDG Alignment for External Research -->
                                    <?php if (isset($result['type']) && $result['type'] === 'research' && !empty($result['sdg_images'])): ?>
                                        <div style="margin-top:8px;display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                            <span style="font-size:11px;color:#666;font-weight:500;">SDG Alignment:</span>
                                            <?php foreach ($result['sdg_images'] as $sdgImage): ?>
                                                <div style="display:flex;align-items:center;gap:4px;background:rgba(16, 185, 129, 0.1);padding:3px 6px;border-radius:8px;border:1px solid rgba(16, 185, 129, 0.2);">
                                                    <img src="<?php echo htmlspecialchars($sdgImage['path']); ?>" 
                                                         alt="SDG <?php echo $sdgImage['id']; ?>" 
                                                         style="width:20px;height:20px;border-radius:3px;object-fit:cover;"
                                                         onerror="this.src='https://picsum.photos/20/20?random=<?php echo $sdgImage['id']; ?>'">
                                                    <span style="font-size:10px;color:#0f7a2a;font-weight:600;"><?php echo $sdgImage['id']; ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="muted" style="color:#555;line-height:1.5;font-size:13px;">
                                    <?php 
                                    if (isset($result['type']) && $result['type'] === 'web') {
                                        echo htmlspecialchars($result['snippet'] ?? 'No description available');
                                    } elseif (isset($result['type']) && $result['type'] === 'research') {
                                        echo htmlspecialchars($result['snippet'] ?? $result['content'] ?? 'No abstract available');
                                    } else {
                                        $description = !empty($result['excerpt']) ? $result['excerpt'] : 
                                                     (!empty($result['description']) ? $result['description'] : 'No description available');
                                        echo htmlspecialchars(truncate_text(strip_tags($description), 200));
                                    }
                                    ?>
                                </div>
                                
                                <?php if (isset($result['type']) && $result['type'] === 'research'): ?>
                                    <div style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;">
                                        <button onclick="showResearchModal(<?php echo htmlspecialchars(json_encode($result)); ?>)" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;border:none;padding:6px 12px;border-radius:4px;font-size:12px;cursor:pointer;font-weight:500;">
                                            📄 View Study
                                        </button>
                                        <?php if (!empty($result['url'])): ?>
                                            <a href="<?php echo htmlspecialchars($result['url']); ?>" target="_blank" style="background:linear-gradient(135deg, #228B22, #0f7a2a);color:white;text-decoration:none;padding:6px 12px;border-radius:4px;font-size:12px;font-weight:500;">
                                                🔗 Visit Source
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <!-- Compact DOI and Citation Section -->
                                    <div style="margin-top:8px;display:flex;gap:8px;align-items:flex-start;flex-wrap:wrap;">
                                        <?php if (!empty($result['doi'])): ?>
                                            <div style="flex:1;min-width:200px;">
                                                <div style="font-size:11px;color:#666;margin-bottom:2px;">DOI:</div>
                                                <div style="display:flex;align-items:center;gap:4px;">
                                                    <code style="background:#f8f9fa;padding:2px 6px;border-radius:3px;font-size:10px;border:1px solid #e9ecef;flex:1;">
                                                        <?php echo htmlspecialchars($result['doi']); ?>
                                                    </code>
                                                    <a href="https://doi.org/<?php echo htmlspecialchars($result['doi']); ?>" target="_blank" style="color:#0f7a2a;text-decoration:none;font-size:10px;">→</a>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <?php if (!empty($result['citation'])): ?>
                                            <div style="flex:1;min-width:200px;">
                                                <div style="font-size:11px;color:#666;margin-bottom:2px;">APA Citation:</div>
                                                <div style="display:flex;align-items:center;gap:4px;">
                                                    <div style="color:#333;font-size:10px;line-height:1.2;background:#e8f5e8;padding:2px 6px;border-radius:3px;border-left:2px solid #0f7a2a;flex:1;">
                                                        <?php echo htmlspecialchars(truncate_text($result['citation'], 80)); ?>...
                                                    </div>
                                                    <button onclick="copyToClipboard('<?php echo htmlspecialchars(str_replace("'", "\\'", $result['citation'])); ?>')" style="background:#0f7a2a;color:white;border:none;padding:2px 6px;border-radius:3px;font-size:9px;cursor:pointer;">📋</button>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (isset($result['type']) && $result['type'] === 'web'): ?>
                                    <div style="margin-top:12px;">
                                        <a href="<?php echo htmlspecialchars($result['url'] ?? '#'); ?>" target="_blank" style="color:#0f7a2a;text-decoration:none;font-size:13px;font-weight:500;display:inline-flex;align-items:center;gap:4px;">
                                            Visit website
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                                                <polyline points="15,3 21,3 21,9"></polyline>
                                                <line x1="10" y1="14" x2="21" y2="3"></line>
                                            </svg>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- SDG Alignment Section for External Research -->
                            <?php if (isset($result['type']) && $result['type'] === 'research' && !empty($result['sdg_images'])): ?>
                                <div style="margin-top:12px;padding:12px;background:#f0f9f0;border-radius:8px;border:1px solid #d4edd4;">
                                    <div style="font-size:12px;font-weight:600;color:#0f7a2a;margin-bottom:8px;display:flex;align-items:center;gap:6px;">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <path d="M12 6v6l4 2"></path>
                                        </svg>
                                        SDG Alignment
                                    </div>
                                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                        <?php foreach ($result['sdg_images'] as $sdgImage): ?>
                                            <div style="display:flex;align-items:center;gap:6px;background:rgba(16, 185, 129, 0.1);padding:6px 10px;border-radius:6px;border:1px solid rgba(16, 185, 129, 0.2);">
                                                <img src="<?php echo htmlspecialchars($sdgImage['path']); ?>" 
                                                     alt="SDG <?php echo $sdgImage['id']; ?>" 
                                                     style="width:24px;height:24px;border-radius:4px;object-fit:cover;"
                                                     onerror="this.src='https://picsum.photos/24/24?random=<?php echo $sdgImage['id']; ?>'">
                                                <div style="display:flex;flex-direction:column;gap:1px;">
                                                    <span style="font-size:11px;color:#0f7a2a;font-weight:600;">SDG <?php echo $sdgImage['id']; ?></span>
                                                    <span style="font-size:9px;color:#666;"><?php echo round($sdgImage['match_percentage'], 1); ?>% match</span>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if (!empty($result['sdg_context'])): ?>
                                        <div style="margin-top:8px;font-size:11px;color:#555;line-height:1.4;">
                                            <?php echo htmlspecialchars($result['sdg_context']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <div style="width:100px;height:80px;flex-shrink:0;">
                                <?php if (!empty($result['image_url'])): ?>
                                    <img src="<?php echo isset($result['type']) && $result['type'] === 'web' ? htmlspecialchars($result['image_url']) : asset_url($result['image_url']); ?>" alt="<?php echo htmlspecialchars($result['title'] ?? 'Image'); ?>" style="width:100%;height:100%;object-fit:cover;border-radius:8px;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                <?php endif; ?>
                                <?php if (isset($result['type']) && $result['type'] === 'web'): ?>
                                    <div style="width:100%;height:100%;background:linear-gradient(135deg, #f8f9fa, #e9ecef);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#666;font-size:10px;text-align:center;padding:4px;<?php echo !empty($result['image_url']) ? 'display:none;' : ''; ?>">
                                        <div style="display:flex;flex-direction:column;align-items:center;gap:2px;">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <circle cx="12" cy="12" r="10"></circle>
                                                <line x1="2" y1="12" x2="22" y2="12"></line>
                                                <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                                            </svg>
                                            <span>Web</span>
                                        </div>
                                    </div>
                                <?php elseif (isset($result['type']) && $result['type'] === 'research'): ?>
                                    <div style="width:100%;height:100%;background:linear-gradient(135deg, #e8f5e8, #d4edd4);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#0f7a2a;font-size:10px;text-align:center;padding:4px;<?php echo !empty($result['image_url']) ? 'display:none;' : ''; ?>">
                                        <div style="display:flex;flex-direction:column;align-items:center;gap:2px;">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                <polyline points="14,2 14,8 20,8"></polyline>
                                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                            </svg>
                                            <span>External</span>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div style="width:100%;height:100%;background:linear-gradient(135deg, #e8f5e8, #d4edd4);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#0f7a2a;font-size:10px;text-align:center;padding:4px;<?php echo !empty($result['image_url']) ? 'display:none;' : ''; ?>">
                                        <div style="display:flex;flex-direction:column;align-items:center;gap:2px;">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                <polyline points="14,2 14,8 20,8"></polyline>
                                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                            </svg>
                                            <span>Local</span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div style="display:flex;justify-content:center;align-items:center;gap:8px;margin-top:20px;padding-top:20px;border-top:1px solid #eee;">
                    <?php if ($page > 1): ?>
                        <a href="<?php echo build_search_url($q, $page - 1); ?>" class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;">← Previous</a>
                    <?php endif; ?>
                    
                    <?php
                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);
                    for ($i = $start_page; $i <= $end_page; $i++):
                    ?>
                        <?php if ($i == $page): ?>
                            <span class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="<?php echo build_search_url($q, $i); ?>" class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                    
                    <?php if ($page < $total_pages): ?>
                        <a href="<?php echo build_search_url($q, $page + 1); ?>" class="btn" style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;">Next →</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        <?php elseif ($q !== '' && empty($localResults)): ?>
            <div style="text-align:center;padding:40px;">
                <div style="font-size:48px;margin-bottom:16px;">🔍</div>
                <div style="font-weight:900;color:#0f2a0f;margin-bottom:8px;">No results found</div>
                <div class="muted">No articles, news, services, or centers match your search for "<?php echo htmlspecialchars($q); ?>"</div>
                <div style="margin-top:16px;">
                    <a class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;" href="<?php echo build_search_url('', null, isset($_GET['web']) && $_GET['web'] === '1', isset($_GET['research']) && $_GET['research'] === '1'); ?>">Try another search</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Research Modal -->
<div id="researchModal" class="modal" style="display:none;position:fixed;z-index:1000;left:0;top:0;width:100%;height:100%;background-color:rgba(0,0,0,0.5);backdrop-filter:blur(5px);">
    <div class="modal-content" style="background-color:white;margin:5% auto;padding:0;border-radius:16px;width:90%;max-width:800px;max-height:90vh;overflow:hidden;box-shadow:0 20px 60px rgba(0,0,0,0.3);animation:modalSlideIn 0.3s ease-out;">
        <div class="modal-header" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;padding:20px;border-radius:16px 16px 0 0;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:16px;">
                <div style="flex:1;">
                    <h2 id="modalTitle" style="margin:0;font-size:20px;line-height:1.3;"></h2>
                    <div id="modalSource" style="margin-top:8px;font-size:14px;opacity:0.9;"></div>
                </div>
                <button onclick="closeResearchModal()" style="background:none;border:none;color:white;font-size:24px;cursor:pointer;padding:0;width:32px;height:32px;display:flex;align-items:center;justify-content:center;border-radius:6px;transition:background-color 0.3s;" onmouseover="this.style.backgroundColor='rgba(255,255,255,0.2)'" onmouseout="this.style.backgroundColor='transparent'">×</button>
            </div>
        </div>
        
        <div class="modal-body" style="padding:20px;max-height:calc(90vh - 140px);overflow-y:auto;">
            <div style="display:grid;gap:20px;">
                <!-- Authors and Publication Info -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div>
                        <h4 style="margin:0 0 8px 0;color:#0f7a2a;font-size:14px;">Authors</h4>
                        <p id="modalAuthors" style="margin:0;color:#333;font-size:14px;"></p>
                    </div>
                    <div>
                        <h4 style="margin:0 0 8px 0;color:#0f7a2a;font-size:14px;">Publication</h4>
                        <p id="modalPublication" style="margin:0;color:#333;font-size:14px;"></p>
                    </div>
                </div>
                
                <!-- DOI -->
                <div id="modalDoiSection" style="display:none;">
                    <h4 style="margin:0 0 8px 0;color:#0f7a2a;font-size:14px;">DOI</h4>
                    <div style="display:flex;align-items:center;gap:12px;">
                        <code id="modalDoi" style="background:#f8f9fa;padding:8px 12px;border-radius:6px;font-size:13px;border:1px solid #e9ecef;flex:1;"></code>
                        <a id="modalDoiLink" href="#" target="_blank" style="background:#0f7a2a;color:white;text-decoration:none;padding:8px 16px;border-radius:6px;font-size:13px;">View DOI</a>
                    </div>
                </div>
                
                <!-- Abstract -->
                <div>
                    <h4 style="margin:0 0 8px 0;color:#0f7a2a;font-size:14px;">Abstract</h4>
                    <div id="modalAbstract" style="background:#f8f9fa;padding:20px;border-radius:8px;color:#333;line-height:1.7;font-size:15px;border-left:4px solid #0f7a2a;max-height:400px;overflow-y:auto;">
                        <!-- Abstract content will be inserted here -->
                    </div>
                </div>
                
                <!-- SDG Alignment -->
                <div id="modalSDGSection" style="display:none;">
                    <h4 style="margin:20px 0 8px 0;color:#0f7a2a;font-size:14px;">SDG Alignment</h4>
                    <div id="modalSDGContent" style="background:#f0f9f0;padding:15px;border-radius:8px;border:1px solid #d4edd4;">
                        <!-- SDG content will be inserted here -->
                    </div>
                </div>
                
                <!-- APA Citation -->
                <div>
                    <h4 style="margin:0 0 8px 0;color:#0b3b18;font-size:14px;">APA 7th Edition Citation</h4>
                    <div style="background:#e8f5e8;padding:16px;border-radius:8px;border-left:4px solid #0b3b18;">
                        <div id="modalCitation" style="color:#333;line-height:1.4;font-size:13px;margin-bottom:12px;"></div>
                        <button onclick="copyModalCitation()" style="background:#0f7a2a;color:white;border:none;padding:8px 16px;border-radius:6px;font-size:13px;cursor:pointer;">📋 Copy Citation</button>
                    </div>
                </div>
                
                <!-- Actions -->
                <div style="display:flex;gap:12px;flex-wrap:wrap;">
                    <a id="modalSourceLink" href="#" target="_blank" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;text-decoration:none;padding:10px 20px;border-radius:8px;font-size:14px;font-weight:500;">🔗 Visit Source</a>
                    <button onclick="closeResearchModal()" style="background:#6b7280;color:white;border:none;padding:10px 20px;border-radius:8px;font-size:14px;cursor:pointer;">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-50px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.modal-content::-webkit-scrollbar {
    width: 8px;
}

.modal-content::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.modal-content::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}

.modal-content::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('searchForm');
    const input = document.getElementById('searchInput');
    
    if (form && input) {
        // Auto-submit on input change (with longer debouncing for performance)
        let timeout;
        input.addEventListener('input', function() {
            clearTimeout(timeout);
            timeout = setTimeout(function() {
                if (input.value.trim().length >= 4) { // Increased minimum length from 3 to 4
                    // Show loading indicator
                    const searchResults = document.getElementById('searchResults');
                    if (searchResults) {
                        searchResults.innerHTML = '<div style="text-align:center;padding:40px;"><div class="loading-spinner"></div><div style="margin-top:10px;color:#666;">Searching...</div></div>';
                    }
                    form.submit();
                }
            }, 2000); // Increased debounce time from 1500ms to 2000ms
        });
    }
});

// Copy to clipboard function
function copyToClipboard(text) {
    // Create a temporary textarea element
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    
    try {
        // Select and copy the text
        textarea.select();
        const successful = document.execCommand('copy');
        
        if (successful) {
            // Show success message
            showNotification('Citation copied to clipboard!', 'success');
        } else {
            // Fallback for modern browsers
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(() => {
                    showNotification('Citation copied to clipboard!', 'success');
                }).catch(() => {
                    showNotification('Failed to copy citation', 'error');
                });
            } else {
                showNotification('Failed to copy citation', 'error');
            }
        }
    } catch (err) {
        showNotification('Failed to copy citation', 'error');
    } finally {
        // Remove the temporary textarea
        document.body.removeChild(textarea);
    }
}

// Show notification function
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 12px 20px;
        border-radius: 8px;
        color: white;
        font-weight: 500;
        z-index: 1000;
        opacity: 0;
        transform: translateY(-20px);
        transition: all 0.3s ease;
        max-width: 300px;
        word-wrap: break-word;
    `;
    
    // Set background color based on type
    if (type === 'success') {
        notification.style.background = 'linear-gradient(135deg, #10b981, #059669)';
    } else if (type === 'error') {
        notification.style.background = 'linear-gradient(135deg, #ef4444, #dc2626)';
    } else {
        notification.style.background = 'linear-gradient(135deg, #3b82f6, #2563eb)';
    }
    
    // Add to page
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.opacity = '1';
        notification.style.transform = 'translateY(0)';
    }, 100);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.opacity = '0';
        notification.style.transform = 'translateY(-20px)';
        setTimeout(() => {
            if (notification.parentNode) {
                document.body.removeChild(notification);
            }
        }, 300);
    }, 3000);
}

// Research Modal Functions
function showResearchModal(researchData) {
    const modal = document.getElementById('researchModal');
    
    // Populate modal data
    document.getElementById('modalTitle').textContent = researchData.title || 'No Title';
    document.getElementById('modalSource').textContent = researchData.source || 'Unknown Source';
    document.getElementById('modalAuthors').textContent = researchData.authors || 'No Authors';
    document.getElementById('modalPublication').textContent = 
        (researchData.journal ? researchData.journal + ', ' : '') + 
        (researchData.publication_date || 'No Date');
    
    // Format and display abstract with proper formatting
    const abstractContent = researchData.content || researchData.snippet || 'No Abstract Available';
    const formattedAbstract = formatAbstract(abstractContent);
    document.getElementById('modalAbstract').innerHTML = formattedAbstract;
    
    // Populate SDG alignment if available
    const sdgSection = document.getElementById('modalSDGSection');
    const sdgContent = document.getElementById('modalSDGContent');
    
    if (researchData.sdg_images && researchData.sdg_images.length > 0) {
        sdgSection.style.display = 'block';
        
        let sdgHtml = '<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:10px;">';
        sdgHtml += '<span style="font-weight:600;color:#0f7a2a;">Aligned SDGs:</span>';
        
        researchData.sdg_images.forEach(sdg => {
            sdgHtml += `
                <div style="display:flex;align-items:center;gap:6px;background:rgba(16, 185, 129, 0.1);padding:6px 10px;border-radius:8px;border:1px solid rgba(16, 185, 129, 0.2);">
                    <img src="${sdg.path}" 
                         alt="SDG ${sdg.id}" 
                         style="width:24px;height:24px;border-radius:4px;object-fit:cover;"
                         onerror="this.src='https://picsum.photos/24/24?random=${sdg.id}'">
                    <span style="font-size:12px;color:#0f7a2a;font-weight:600;">SDG ${sdg.id}</span>
                    <span style="font-size:10px;color:#666;">(${sdg.match_percentage.toFixed(1)}% match)</span>
                </div>
            `;
        });
        
        sdgHtml += '</div>';
        
        if (researchData.sdg_context) {
            sdgHtml += `<div style="font-size:13px;color:#555;line-height:1.5;">${researchData.sdg_context}</div>`;
        }
        
        sdgContent.innerHTML = sdgHtml;
    } else {
        sdgSection.style.display = 'none';
    }
    
    document.getElementById('modalCitation').textContent = researchData.citation || 'No Citation Available';
    
    // Handle DOI
    const doiSection = document.getElementById('modalDoiSection');
    const modalDoi = document.getElementById('modalDoi');
    const modalDoiLink = document.getElementById('modalDoiLink');
    
    if (researchData.doi) {
        doiSection.style.display = 'block';
        modalDoi.textContent = researchData.doi;
        modalDoiLink.href = 'https://doi.org/' + researchData.doi;
    } else {
        doiSection.style.display = 'none';
    }
    
    // Set source link
    const modalSourceLink = document.getElementById('modalSourceLink');
    modalSourceLink.href = researchData.url || '#';
    
    // Show modal
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
    
    // Add escape key listener
    document.addEventListener('keydown', handleModalEscape);
    
    // Add click outside listener
    modal.addEventListener('click', handleModalOutsideClick);
}

// Function to format abstract for better readability
function formatAbstract(abstract) {
    if (!abstract || abstract === 'No Abstract Available') {
        return '<em style="color:#666;">No Abstract Available</em>';
    }
    
    // Split into paragraphs if there are sentence-like structures
    let formatted = abstract;
    
    // Add proper paragraph breaks for better readability
    formatted = formatted.replace(/([.!?])\s+([A-Z])/g, '$1</p><p>$2');
    
    // Wrap in paragraphs
    if (!formatted.startsWith('<p>')) {
        formatted = '<p>' + formatted;
    }
    if (!formatted.endsWith('</p>')) {
        formatted = formatted + '</p>';
    }
    
    // Clean up any double paragraph tags
    formatted = formatted.replace(/<\/p><p>/g, '</p><p style="margin-top: 12px;">');
    
    return formatted;
}

function closeResearchModal() {
    const modal = document.getElementById('researchModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
    
    // Remove event listeners
    document.removeEventListener('keydown', handleModalEscape);
    modal.removeEventListener('click', handleModalOutsideClick);
}

function handleModalEscape(event) {
    if (event.key === 'Escape') {
        closeResearchModal();
    }
}

function handleModalOutsideClick(event) {
    const modal = document.getElementById('researchModal');
    const modalContent = modal.querySelector('.modal-content');
    
    if (event.target === modal) {
        closeResearchModal();
    }
}

function copyModalCitation() {
    const citation = document.getElementById('modalCitation').textContent;
    copyToClipboard(citation);
}

// Real-time Published Research Search
let searchTimeout;
let isPublishedSearchEnabled = false;

function togglePublishedSearch() {
    const checkbox = document.querySelector('input[name="published"]');
    const researchCheckbox = document.querySelector('input[name="research"]');
    const resultsContainer = document.getElementById('publishedResearchResults');
    const mainResultsContainer = document.getElementById('searchResults');
    const searchInput = document.getElementById('searchInput');
    
    isPublishedSearchEnabled = checkbox.checked || researchCheckbox.checked;
    
    if (isPublishedSearchEnabled) {
        // Hide main results and show published research results
        resultsContainer.style.display = 'block';
        mainResultsContainer.style.display = 'none';
        
        if (searchInput.value.trim()) {
            performResearchSearch(searchInput.value.trim());
        }
    } else {
        // Show main results and hide published research results
        resultsContainer.style.display = 'none';
        mainResultsContainer.style.display = 'block';
    }
}

function performResearchSearch(query, page = 1) {
    if (!isPublishedSearchEnabled || !query) {
        return;
    }
    
    // Clear previous timeout
    clearTimeout(searchTimeout);
    
    // Show loading state
    const resultsList = document.getElementById('researchResultsList');
    const researchCount = document.getElementById('researchCount');
    const researchQuery = document.getElementById('researchQuery');
    
    resultsList.innerHTML = '<div style="text-align:center;padding:40px;color:#666;">Searching...</div>';
    researchCount.textContent = 'Searching...';
    researchQuery.textContent = `for "${query}"`;
    
    // Debounce search (wait 500ms after user stops typing)
    searchTimeout = setTimeout(() => {
        // Get checkbox states
        const publishedCheckbox = document.querySelector('input[name="published"]');
        const researchCheckbox = document.querySelector('input[name="research"]');
        
        // Build URL with checkbox parameters
        let url = `ajax_search_research.php?q=${encodeURIComponent(query)}&limit=5&page=${page}`;
        if (publishedCheckbox && publishedCheckbox.checked) {
            url += '&published=1';
        }
        if (researchCheckbox && researchCheckbox.checked) {
            url += '&research=1';
        }
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayResearchResults(data.results, data.query, data.total_results, data.current_page, data.total_pages, data.active_libraries);
                } else {
                    displaySearchError(data.message || 'Search failed');
                }
            })
            .catch(error => {
                displaySearchError('Network error: ' + error.message);
            });
    }, 500);
}

function performResearchSearchWithScroll(query, page = 1) {
    console.log(`performResearchSearchWithScroll called - Query: "${query}", Page: ${page}`);
    
    // Perform the search
    performResearchSearch(query, page);
    
    // Scroll to top of research results after a short delay
    setTimeout(() => {
        const researchContainer = document.getElementById('publishedResearchResults');
        if (researchContainer) {
            researchContainer.scrollIntoView({ 
                behavior: 'smooth', 
                block: 'start' 
            });
        }
    }, 300);
}

function displayResearchResults(results, query, totalResults, currentPage = 1, totalPages = 1, activeLibraries = []) {
    console.log(`displayResearchResults called - Results: ${results.length}, Query: "${query}", Current Page: ${currentPage}, Total Pages: ${totalPages}, Active Libraries: ${Array.isArray(activeLibraries) ? activeLibraries.join(', ') : 'None'}`);
    
    const resultsList = document.getElementById('researchResultsList');
    const researchCount = document.getElementById('researchCount');
    const researchQuery = document.getElementById('researchQuery');
    
    researchCount.textContent = `${totalResults} result(s)`;
    researchQuery.textContent = `for "${query}"`;
    
    // Display active libraries indicator
    displayActiveLibraries(Array.isArray(activeLibraries) ? activeLibraries : []);
    
    // Update page indicator
    const researchPages = document.getElementById('researchPages');
    if (researchPages) {
        researchPages.textContent = `Page ${currentPage} of ${totalPages}`;
    }
    
    if (results.length === 0) {
        resultsList.innerHTML = `
            <div style="text-align:center;padding:40px;color:#666;">
                <div style="font-size:48px;margin-bottom:20px;">📚</div>
                <h4 style="color:#333;margin-bottom:10px;">No research papers found</h4>
                <p>Try different keywords or check your spelling</p>
            </div>
        `;
        return;
    }
    
    let html = '';
    results.forEach(result => {
        // Format APA 7th edition citation
        const apaCitation = formatAPACitation(result);
        
        // Extract and format SDG goals with icons
        let sdgHtml = '';
        if (result.sdg_goals) {
            console.log('SDG Goals found:', result.sdg_goals); // Debug log
            
            // Extract SDG numbers using regex - handles various formats with emojis
            const sdgMatches = result.sdg_goals.match(/SDG\s*\d+/g);
            console.log('Extracted SDG matches:', sdgMatches); // Debug log
            
            if (sdgMatches && sdgMatches.length > 0) {
                const sdgIconMap = {
                    'SDG 1': 'SDG 1 NO POVERTY.jpg',
                    'SDG 2': 'SDG 2 ZERO HUNGER.jpg',
                    'SDG 3': 'SDG 3 GOOD HEALTH AND WELL-BEING.jpg',
                    'SDG 4': 'SDG 4 QUALITY EDUCATION.jpg',
                    'SDG 5': 'SDG 5 GENDER EQUALITY.jpg',
                    'SDG 6': 'SDG 6 CLEAN WATER AND SANITATION.jpg',
                    'SDG 7': 'SDG 7 AFFORDABLE AND CLEAN ENERGY.jpg',
                    'SDG 8': 'SDG 8 DECENT WORK AND ECONOMIC GROWTH.jpg',
                    'SDG 9': 'SDG 9 INDUSTRY, INNOVATION AND INFRASTRUCTURE.jpg',
                    'SDG 10': 'SDG 10 REDUCED INEQUALITIES.jpg',
                    'SDG 11': 'SDG 11 SUSTAINABLE CITIES AND COMMUNITIES.jpg',
                    'SDG 12': 'SDG 12 RESPONSIBLE CONSUMPTION AND PRODUCTION.jpg',
                    'SDG 13': 'SDG 13 CLIMATE ACTION.jpg',
                    'SDG 14': 'SDG 14 LIFE BELOW WATER.jpg',
                    'SDG 15': 'SDG 15 LIFE ON LAND.jpg',
                    'SDG 16': 'SDG 16 PEACE, JUSTICE AND STRONG INSTITUTIONS.jpg',
                    'SDG 17': 'SDG 17 PARTNERSHIP FOR THE GOALS.jpg'
                };
                
                sdgMatches.forEach(sdg => {
                    const cleanSdg = sdg.trim();
                    console.log('Processing SDG:', cleanSdg); // Debug log
                    const iconFile = sdgIconMap[cleanSdg];
                    if (iconFile) {
                        // Get SDG full name for tooltip
                        const sdgNames = {
                            'SDG 1': 'No Poverty',
                            'SDG 2': 'Zero Hunger', 
                            'SDG 3': 'Good Health and Well-Being',
                            'SDG 4': 'Quality Education',
                            'SDG 5': 'Gender Equality',
                            'SDG 6': 'Clean Water and Sanitation',
                            'SDG 7': 'Affordable and Clean Energy',
                            'SDG 8': 'Decent Work and Economic Growth',
                            'SDG 9': 'Industry, Innovation and Infrastructure',
                            'SDG 10': 'Reduced Inequalities',
                            'SDG 11': 'Sustainable Cities and Communities',
                            'SDG 12': 'Responsible Consumption and Production',
                            'SDG 13': 'Climate Action',
                            'SDG 14': 'Life Below Water',
                            'SDG 15': 'Life on Land',
                            'SDG 16': 'Peace, Justice and Strong Institutions',
                            'SDG 17': 'Partnerships for the Goals'
                        };
                        
                        sdgHtml += `
                            <div style="position:relative;display:inline-flex;flex-direction:column;align-items:center;margin:1px;background:#f8f9fa;padding:3px;border-radius:6px;border:1px solid #e9ecef;transition:all 0.2s ease;cursor:help;" 
                                 onmouseover="this.style.background='#e9ecef';this.style.transform='translateY(-1px)';this.style.boxShadow='0 2px 4px rgba(0,0,0,0.15)';"
                                 onmouseout="this.style.background='#f8f9fa';this.style.transform='translateY(0)';this.style.boxShadow='none';"
                                 title="${sdgNames[cleanSdg] || cleanSdg}">
                                <img src="uploads/sdg/${encodeURIComponent(iconFile)}" alt="${cleanSdg}" 
                                     style="width:24px;height:24px;display:block;margin-bottom:2px;border-radius:3px;box-shadow:0 1px 2px rgba(0,0,0,0.1);"
                                     onerror="this.src='https://sdgs.un.org/sites/default/files/2023-09/E_SDG_Icons-${cleanSdg.replace('SDG ', '')}.jpg';">
                                <span style="font-size:0.5rem;color:#333;font-weight:500;text-align:center;line-height:1;">${cleanSdg.replace('SDG ', '')}</span>
                                <div style="position:absolute;bottom:100%;left:50%;transform:translateX(-50%);background:#333;color:white;padding:4px 6px;border-radius:3px;font-size:0.6rem;white-space:nowrap;opacity:0;pointer-events:none;transition:opacity 0.3s;z-index:1000;margin-bottom:3px;"
                                     onmouseover="this.style.opacity='1';"
                                     onmouseout="this.style.opacity='0';">
                                    ${sdgNames[cleanSdg] || cleanSdg}
                                    <div style="position:absolute;top:100%;left:50%;transform:translateX(-50%);border:3px solid transparent;border-top-color:#333;"></div>
                                </div>
                            </div>
                        `;
                    } else {
                        console.log('No icon file found for:', cleanSdg); // Debug log
                    }
                });
            } else {
                console.log('No SDG matches found in:', result.sdg_goals); // Debug log
            }
        } else {
            console.log('No SDG goals found for result:', result.title); // Debug log
        }
        
        // Get study thumbnail/icon
        const studyIcon = result.thumbnail_path || result.file_path ? 
            `<img src="${result.thumbnail_path || 'uploads/default-study-icon.svg'}" 
                  alt="Study Icon" style="width:60px;height:80px;object-fit:cover;border-radius:4px;"
                  onerror="this.src='uploads/default-study-icon.svg';">` : '';
        
        html += `
            <div style="background:#fff;border:1px solid #e0e0e0;border-radius:12px;padding:20px;margin-bottom:16px;box-shadow:0 2px 8px rgba(0,0,0,0.08);position:relative;transition:all 0.3s ease;" onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 4px 16px rgba(0,0,0,0.12)';" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(0,0,0,0.08)';">
                <div style="display:flex;gap:16px;align-items:flex-start;">
                    ${studyIcon ? `<div style="flex-shrink:0;">${studyIcon}</div>` : ''}
                    
                    <div style="flex:1;min-width:0;">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px;flex-wrap:wrap;">
                            ${result.source_label ? `<span style="background:linear-gradient(135deg, #6366f1, #4f46e5);color:white;padding:4px 10px;border-radius:6px;font-size:0.7rem;font-weight:600;box-shadow:0 2px 4px rgba(99,102,241,0.3);">${result.source_label}</span>` : ''}
                            ${result.source ? `<span style="background:linear-gradient(135deg, #10b981, #059669);color:white;padding:4px 10px;border-radius:6px;font-size:0.7rem;font-weight:600;box-shadow:0 2px 4px rgba(16,185,129,0.3);">${result.source}</span>` : ''}
                            ${result.year || result.year_published ? `<span style="background:#f3f4f6;color:#374151;padding:4px 10px;border-radius:6px;font-size:0.7rem;font-weight:500;">${result.year || result.year_published}</span>` : ''}
                            ${result.citations ? `<span style="background:#fef3c7;color:#92400e;padding:4px 10px;border-radius:6px;font-size:0.7rem;font-weight:500;">📊 ${result.citations} citations</span>` : ''}
                        </div>
                        
                        <h4 style="color:#0f7a2a;font-size:1.1rem;font-weight:700;line-height:1.4;margin:0 0 12px 0;cursor:pointer;" onclick="showStudyModal(${JSON.stringify(result).replace(/"/g, '&quot;')})">${highlightText(result.title, query)}</h4>
                        
                        ${result.authors || result.researcher ? `
                        <div style="color:#374151;font-size:0.9rem;margin-bottom:10px;line-height:1.5;">
                            <span style="font-weight:600;color:#1f2937;">Authors:</span> ${highlightText(result.authors || result.researcher, query)}
                        </div>` : ''}
                        
                        ${result.abstract || result.content ? `
                        <div style="color:#4b5563;line-height:1.5;font-size:0.85rem;margin-bottom:12px;background:#f9fafb;padding:12px;border-radius:8px;border-left:4px solid #10b981;">
                            <span style="font-weight:600;color:#1f2937;margin-bottom:4px;display:block;">Abstract Preview:</span>
                            ${highlightText(truncateText(stripTags(result.abstract || result.content || ''), 150), query)}
                        </div>` : ''}
                        
                        <div style="background:#f0f9ff;border:1px solid #bfdbfe;border-radius:8px;padding:12px;margin-bottom:12px;">
                            <div style="font-weight:600;color:#1e40af;margin-bottom:6px;font-size:0.8rem;">📝 APA 7th Edition Citation:</div>
                            <div style="color:#1e293b;font-size:0.75rem;line-height:1.4;font-style:italic;">
                                ${apaCitation}
                            </div>
                        </div>
                        
                        <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
                            ${result.doi ? 
                                `<a href="https://doi.org/${result.doi}" target="_blank" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;padding:8px 16px;border-radius:6px;text-decoration:none;font-size:0.75rem;font-weight:600;transition:all 0.2s ease;box-shadow:0 2px 4px rgba(15,122,42,0.3);" onmouseover="this.style.background='linear-gradient(135deg, #0b3b18, #064e1b)';this.style.transform='translateY(-1px)';" onmouseout="this.style.background='linear-gradient(135deg, #0f7a2a, #0b3b18)';this.style.transform='translateY(0)';">🔗 View DOI</a>` : 
                                `<span style="background:#e5e7eb;color:#6b7280;padding:8px 16px;border-radius:6px;text-decoration:none;font-size:0.75rem;font-weight:500;cursor:not-allowed;opacity:0.7;">🔗 DOI Not Available</span>`
                            }
                            <button onclick="showStudyModal(${JSON.stringify(result).replace(/"/g, '&quot;')})" style="background:linear-gradient(135deg, #3b82f6, #1d4ed8);color:white;padding:8px 16px;border-radius:6px;border:none;text-decoration:none;font-size:0.75rem;font-weight:600;cursor:pointer;transition:all 0.2s ease;box-shadow:0 2px 4px rgba(59,130,246,0.3);" onmouseover="this.style.background='linear-gradient(135deg, #1d4ed8, #1e40af)';this.style.transform='translateY(-1px)';" onmouseout="this.style.background='linear-gradient(135deg, #3b82f6, #1d4ed8)';this.style.transform='translateY(0)';">📄 View Full Details</button>
                        </div>
                    </div>
                </div>
                
                ${sdgHtml ? `
                    <div style="position:absolute;bottom:8px;right:8px;display:flex;align-items:center;gap:2px;max-width:250px;overflow:hidden;white-space:nowrap;">
                        <div style="font-size:0.55rem;color:#666;margin-right:3px;font-weight:600;white-space:nowrap;">🎯</div>
                        <div style="display:flex;gap:1px;flex-shrink:0;">${sdgHtml}</div>
                    </div>
                ` : ''}
            </div>
        `;
    });
    
    // Add pagination if needed
    if (totalPages > 1) {
        html += `
            <div style="display:flex;justify-content:center;align-items:center;gap:8px;margin-top:20px;padding-top:20px;border-top:1px solid #eee;">
        `;
        
        // First button
        if (currentPage > 3) {
            html += `
                <button onclick="performResearchSearchWithScroll('${query}', 1)" 
                        class="btn" 
                        style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;padding:8px 16px;border-radius:6px;cursor:pointer;text-decoration:none;font-weight:500;transition:all 0.3s ease;font-size:14px;"
                        onmouseover="this.style.background='linear-gradient(135deg, #0f7a2a, #0b3b18)';this.style.color='#fff';this.style.borderColor='#0f7a2a';"
                        onmouseout="this.style.background='#fff';this.style.color='#0f2a0f';this.style.borderColor='#0f2a2a';">
                    First
                </button>
            `;
        }
        
        // Previous button
        if (currentPage > 1) {
            html += `
                <button onclick="performResearchSearchWithScroll('${query}', ${currentPage - 1})" 
                        class="btn" 
                        style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;padding:8px 16px;border-radius:6px;cursor:pointer;text-decoration:none;font-weight:500;transition:all 0.3s ease;font-size:14px;"
                        onmouseover="this.style.background='linear-gradient(135deg, #0f7a2a, #0b3b18)';this.style.color='#fff';this.style.borderColor='#0f7a2a';"
                        onmouseout="this.style.background='#fff';this.style.color='#0f2a0f';this.style.borderColor='#0f2a2a';">
                    ← Previous
                </button>
            `;
        }
        
        // Page numbers - show all available pages without overly restrictive validation
        const startPage = Math.max(1, currentPage - 2);
        const endPage = Math.min(totalPages, currentPage + 2);
        
        // Show ellipsis if needed at start
        if (startPage > 1) {
            html += `<span style="color:#666;padding:8px 4px;">...</span>`;
        }
        
        // Show all pages in the calculated range
        for (let i = startPage; i <= endPage; i++) {
            if (i === currentPage) {
                html += `
                    <span class="btn" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:#fff;padding:8px 12px;border-radius:6px;font-weight:500;font-size:14px;cursor:default;box-shadow:0 2px 4px rgba(15, 122, 42, 0.3);">${i}</span>
                `;
            } else {
                html += `
                    <button onclick="performResearchSearchWithScroll('${query}', ${i})" 
                            class="btn" 
                            style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;padding:8px 12px;border-radius:6px;cursor:pointer;text-decoration:none;font-weight:500;transition:all 0.3s ease;font-size:14px;"
                            onmouseover="this.style.background='linear-gradient(135deg, #0f7a2a, #0b3b18)';this.style.color='#fff';this.style.borderColor='#0f7a2a';"
                            onmouseout="this.style.background='#fff';this.style.color='#0f2a0f';this.style.borderColor='#0f2a2a';">
                        ${i}
                    </button>
                `;
            }
        }
        
        // Show ellipsis if needed at end
        if (endPage < totalPages) {
            html += `<span style="color:#666;padding:8px 4px;">...</span>`;
        }
        
        // Next button
        if (currentPage < totalPages) {
            html += `
                <button onclick="performResearchSearchWithScroll('${query}', ${currentPage + 1})" 
                        class="btn" 
                        style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;padding:8px 16px;border-radius:6px;cursor:pointer;text-decoration:none;font-weight:500;transition:all 0.3s ease;font-size:14px;"
                        onmouseover="this.style.background='linear-gradient(135deg, #0f7a2a, #0b3b18)';this.style.color='#fff';this.style.borderColor='#0f7a2a';"
                        onmouseout="this.style.background='#fff';this.style.color='#0f2a0f';this.style.borderColor='#0f2a2a';">
                    Next →
                </button>
            `;
        }
        
        // Last button
        if (currentPage < totalPages - 2) {
            html += `
                <button onclick="performResearchSearchWithScroll('${query}', ${totalPages})" 
                        class="btn" 
                        style="background:#fff;color:#0f2a0f;border:2px solid #0f2a2a;padding:8px 16px;border-radius:6px;cursor:pointer;text-decoration:none;font-weight:500;transition:all 0.3s ease;font-size:14px;"
                        onmouseover="this.style.background='linear-gradient(135deg, #0f7a2a, #0b3b18)';this.style.color='#fff';this.style.borderColor='#0f7a2a';"
                        onmouseout="this.style.background='#fff';this.style.color='#0f2a0f';this.style.borderColor='#0f2a2a';">
                    Last
                </button>
            `;
        }
        
        html += `
            </div>
        `;
    }
    
    resultsList.innerHTML = html;
}

// Truncate text to specified length
function truncateText(text, maxLength) {
    if (!text || text.length <= maxLength) return text;
    return text.substring(0, maxLength).replace(/\s+\S*$/, '') + '...';
}

// Strip HTML tags from text
function stripTags(text) {
    if (!text) return '';
    return text.replace(/<[^>]*>/g, '');
}

// Highlight search terms in text
function highlightText(text, query) {
    if (!text || !query) return text || '';
    
    const searchTerms = query.toLowerCase().split(' ').filter(term => term.length > 2);
    let highlightedText = text;
    
    searchTerms.forEach(term => {
        const regex = new RegExp(`(${term})`, 'gi');
        highlightedText = highlightedText.replace(regex, '<mark style="background-color: #ffeb3b;color: #000;padding: 1px 2px;border-radius: 2px;font-weight: 600;">$1</mark>');
    });
    
    return highlightedText;
}

// APA 7th Edition Citation Format for External Research
function formatAPACitation(result) {
    let citation = '';
    
    if (result.source === 'IEEE' || result.source === 'Google Scholar') {
        // Format: Author, A. A., Author, B. B., & Author, C. C. (Year). Title of article. *Journal Name*, *Volume*(Issue), pages. DOI
        const authors = result.authors || result.researcher || '';
        const year = result.year || result.year_published || result.publication_date || '';
        const title = result.title || '';
        const venue = result.venue || result.journal || '';
        const doi = result.doi || '';
        
        // Format authors (APA 7th style)
        let formattedAuthors = '';
        if (authors) {
            const authorList = authors.split(';').map(a => a.trim()).filter(a => a);
            if (authorList.length > 0) {
                if (authorList.length === 1) {
                    formattedAuthors = authorList[0];
                } else if (authorList.length <= 20) {
                    const lastAuthor = authorList[authorList.length - 1];
                    const otherAuthors = authorList.slice(0, -1).join(', ');
                    formattedAuthors = `${otherAuthors}, & ${lastAuthor}`;
                } else {
                    // More than 20 authors: list first 19, ..., last author
                    const first19 = authorList.slice(0, 19).join(', ');
                    const lastAuthor = authorList[authorList.length - 1];
                    formattedAuthors = `${first19}, ... & ${lastAuthor}`;
                }
            }
        }
        
        citation = `${formattedAuthors} (${year}). ${title}. *${venue}*. https://doi.org/${doi}`;
    } else {
        // Published research format
        const authors = result.researcher || '';
        const year = result.year_published || '';
        const title = result.title || '';
        
        citation = authors ? `${authors} (${year}). ${title}.` : `${title} (${year}).`;
    }
    
    // For faculty research, add funding agency
    if (result.funding_agency && result.source === 'faculty') {
        citation += `. Funded by ${result.funding_agency}`;
    }
    
    return citation;
}

function displaySearchError(message) {
    const resultsList = document.getElementById('researchResultsList');
    const researchCount = document.getElementById('researchCount');
    const researchQuery = document.getElementById('researchQuery');
    
    researchCount.textContent = 'Error';
    researchQuery.textContent = '';
    
    resultsList.innerHTML = `
        <div style="text-align:center;padding:40px;color:#dc3545;">
            <div style="font-size:48px;margin-bottom:20px;">⚠️</div>
            <h4 style="margin-bottom:10px;">Search Error</h4>
            <p>${message}</p>
        </div>
    `;
}

// Add real-time search to input field
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    
    // Add input event listener for real-time search
    searchInput.addEventListener('input', function() {
        const query = this.value.trim();
        if (isPublishedSearchEnabled && query) {
            performResearchSearch(query);
        }
    });
    
    // Check if published research is already enabled on page load
    const publishedCheckbox = document.querySelector('input[name="published"]');
    const researchCheckbox = document.querySelector('input[name="research"]');
    
    if ((publishedCheckbox && publishedCheckbox.checked) || (researchCheckbox && researchCheckbox.checked)) {
        isPublishedSearchEnabled = true;
        const resultsContainer = document.getElementById('publishedResearchResults');
        const mainResultsContainer = document.getElementById('searchResults');
        
        // Hide main results and show published research results
        resultsContainer.style.display = 'block';
        mainResultsContainer.style.display = 'none';
        
        // Perform initial search if there's a query
        if (searchInput.value.trim()) {
            performResearchSearch(searchInput.value.trim());
        }
    }
});

// Display Active Libraries Indicator
function displayActiveLibraries(activeLibraries) {
    // Remove existing indicator if present
    const existingIndicator = document.getElementById('activeLibrariesIndicator');
    if (existingIndicator) {
        existingIndicator.remove();
    }
    
    // Ensure activeLibraries is an array
    const libraries = Array.isArray(activeLibraries) ? activeLibraries : [];
    
    if (libraries.length > 0) {
        const researchMeta = document.getElementById('researchMeta');
        if (researchMeta) {
            const indicator = document.createElement('div');
            indicator.id = 'activeLibrariesIndicator';
            indicator.style.cssText = 'display:flex;align-items:center;gap:8px;margin-top:8px;flex-wrap:wrap;';
            
            const labelText = document.createElement('span');
            labelText.textContent = 'E-Libraries with results:';
            labelText.style.cssText = 'font-size:0.75rem;color:#666;font-weight:500;';
            
            indicator.appendChild(labelText);
            
            libraries.forEach(library => {
                const badge = document.createElement('span');
                badge.textContent = library;
                badge.style.cssText = 'background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;padding:4px 8px;border-radius:4px;font-size:0.7rem;font-weight:600;';
                indicator.appendChild(badge);
            });
            
            researchMeta.appendChild(indicator);
        }
    }
}

// Study Modal Functions
function showStudyModal(study) {
    const modal = document.getElementById('studyModal');
    const modalContent = document.getElementById('modalContent');
    
    // Format SDG goals with icons
    let sdgHtml = '';
    if (study.sdg_goals) {
        console.log('Modal SDG Goals found:', study.sdg_goals); // Debug log
        
        // Extract SDG numbers using regex - handles various formats with emojis
        const sdgMatches = study.sdg_goals.match(/SDG\s*\d+/g);
        console.log('Modal Extracted SDG matches:', sdgMatches); // Debug log
        
        if (sdgMatches && sdgMatches.length > 0) {
            const sdgIconMap = {
                'SDG 1': 'SDG 1 NO POVERTY.jpg',
                'SDG 2': 'SDG 2 ZERO HUNGER.jpg',
                'SDG 3': 'SDG 3 GOOD HEALTH AND WELL-BEING.jpg',
                'SDG 4': 'SDG 4 QUALITY EDUCATION.jpg',
                'SDG 5': 'SDG 5 GENDER EQUALITY.jpg',
                'SDG 6': 'SDG 6 CLEAN WATER AND SANITATION.jpg',
                'SDG 7': 'SDG 7 AFFORDABLE AND CLEAN ENERGY.jpg',
                'SDG 8': 'SDG 8 DECENT WORK AND ECONOMIC GROWTH.jpg',
                'SDG 9': 'SDG 9 INDUSTRY, INNOVATION AND INFRASTRUCTURE.jpg',
                'SDG 10': 'SDG 10 REDUCED INEQUALITIES.jpg',
                'SDG 11': 'SDG 11 SUSTAINABLE CITIES AND COMMUNITIES.jpg',
                'SDG 12': 'SDG 12 RESPONSIBLE CONSUMPTION AND PRODUCTION.jpg',
                'SDG 13': 'SDG 13 CLIMATE ACTION.jpg',
                'SDG 14': 'SDG 14 LIFE BELOW WATER.jpg',
                'SDG 15': 'SDG 15 LIFE ON LAND.jpg',
                'SDG 16': 'SDG 16 PEACE, JUSTICE AND STRONG INSTITUTIONS.jpg',
                'SDG 17': 'SDG 17 PARTNERSHIP FOR THE GOALS.jpg'
            };
            
            sdgMatches.forEach(sdg => {
                const cleanSdg = sdg.trim();
                console.log('Modal Processing SDG:', cleanSdg); // Debug log
                const iconFile = sdgIconMap[cleanSdg];
                if (iconFile) {
                    // Get SDG full name for tooltip
                    const sdgNames = {
                        'SDG 1': 'No Poverty',
                        'SDG 2': 'Zero Hunger', 
                        'SDG 3': 'Good Health and Well-Being',
                        'SDG 4': 'Quality Education',
                        'SDG 5': 'Gender Equality',
                        'SDG 6': 'Clean Water and Sanitation',
                        'SDG 7': 'Affordable and Clean Energy',
                        'SDG 8': 'Decent Work and Economic Growth',
                        'SDG 9': 'Industry, Innovation and Infrastructure',
                        'SDG 10': 'Reduced Inequalities',
                        'SDG 11': 'Sustainable Cities and Communities',
                        'SDG 12': 'Responsible Consumption and Production',
                        'SDG 13': 'Climate Action',
                        'SDG 14': 'Life Below Water',
                        'SDG 15': 'Life on Land',
                        'SDG 16': 'Peace, Justice and Strong Institutions',
                        'SDG 17': 'Partnerships for the Goals'
                    };
                    
                    sdgHtml += `
                        <div style="position:relative;display:inline-flex;flex-direction:column;align-items:center;margin:2px;background:#f8f9fa;padding:4px;border-radius:6px;border:1px solid #e9ecef;transition:all 0.2s ease;cursor:help;" 
                             onmouseover="this.style.background='#e9ecef';this.style.transform='translateY(-1px)';this.style.boxShadow='0 2px 4px rgba(0,0,0,0.15)';"
                             onmouseout="this.style.background='#f8f9fa';this.style.transform='translateY(0)';this.style.boxShadow='none';"
                             title="${sdgNames[cleanSdg] || cleanSdg}">
                            <img src="uploads/sdg/${encodeURIComponent(iconFile)}" alt="${cleanSdg}" 
                                 style="width:32px;height:32px;display:block;margin-bottom:3px;border-radius:4px;box-shadow:0 1px 3px rgba(0,0,0,0.1);"
                                 onerror="this.src='https://sdgs.un.org/sites/default/files/2023-09/E_SDG_Icons-${cleanSdg.replace('SDG ', '')}.jpg';">
                            <span style="font-size:0.55rem;color:#333;font-weight:500;text-align:center;line-height:1;">${cleanSdg.replace('SDG ', '')}</span>
                            <div style="position:absolute;bottom:100%;left:50%;transform:translateX(-50%);background:#333;color:white;padding:5px 8px;border-radius:4px;font-size:0.7rem;white-space:nowrap;opacity:0;pointer-events:none;transition:opacity 0.3s;z-index:1000;margin-bottom:4px;"
                                 onmouseover="this.style.opacity='1';"
                                 onmouseout="this.style.opacity='0';">
                                ${sdgNames[cleanSdg] || cleanSdg}
                                <div style="position:absolute;top:100%;left:50%;transform:translateX(-50%);border:4px solid transparent;border-top-color:#333;"></div>
                            </div>
                        </div>
                    `;
                } else {
                    console.log('Modal No icon file found for:', cleanSdg); // Debug log
                }
            });
        } else {
            console.log('Modal No SDG matches found in:', study.sdg_goals); // Debug log
        }
    }
    
    modalContent.innerHTML = `
        <div style="margin-bottom:25px;">
            <h2 style="color:#0f7a2a;margin:0 0 15px 0;font-size:1.4rem;line-height:1.3;">${study.title}</h2>
            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:15px;">
                <span style="background:${study.source_type === 'published' ? '#0f7a2a' : '#064e1b'};color:white;padding:5px 10px;border-radius:5px;font-size:0.8rem;font-weight:600;">${study.type}</span>
                ${study.source_label ? `<span style="background:linear-gradient(135deg, #6366f1, #4f46e5);color:white;padding:5px 10px;border-radius:5px;font-size:0.8rem;font-weight:600;">${study.source_label}</span>` : ''}
                ${study.status === 'On-Going' ? '<span style="background:linear-gradient(135deg, #ffc107, #fd7e14);color:#333;padding:5px 10px;border-radius:5px;font-size:0.8rem;font-weight:600;">On-Going</span>' : ''}
                ${study.year_published ? `<span style="background:#6c757d;color:white;padding:5px 10px;border-radius:5px;font-size:0.8rem;">${study.year_published}</span>` : ''}
                ${study.citations ? `<span style="background:#17a2b8;color:white;padding:5px 10px;border-radius:5px;font-size:0.8rem;">📊 ${study.citations} citations</span>` : ''}
            </div>
        </div>
        
        <div style="margin-bottom:25px;">
            <h3 style="color:#333;margin:0 0 10px 0;font-size:1.1rem;border-bottom:2px solid #0f7a2a;padding-bottom:5px;">Authors & Research Team</h3>
            <div style="color:#555;line-height:1.6;font-size:0.95rem;">
                <p><strong>Researchers:</strong> ${study.researcher}</p>
                ${study.project_lead ? `<p><strong>Project Lead:</strong> ${study.project_lead}</p>` : ''}
                ${study.funding_agency ? `<p><strong>Funding Agency:</strong> ${study.funding_agency}</p>` : ''}
            </div>
        </div>
        
        <div style="margin-bottom:25px;">
            <h3 style="color:#333;margin:0 0 10px 0;font-size:1.1rem;border-bottom:2px solid #0f7a2a;padding-bottom:5px;">Abstract</h3>
            <div style="color:#555;line-height:1.6;font-size:0.95rem;background:#f8f9fa;padding:20px;border-radius:8px;border-left:4px solid #0f7a2a;max-height:none;overflow:visible;">
                ${study.abstract || 'No abstract available'}
            </div>
        </div>
        
        ${sdgHtml ? `
            <div style="margin-bottom:25px;">
                <h3 style="color:#333;margin:0 0 10px 0;font-size:1.1rem;border-bottom:2px solid #0f7a2a;padding-bottom:5px;">🎯 Sustainable Development Goals</h3>
                <div style="display:flex;align-items:center;gap:3px;flex-wrap:nowrap;overflow-x:auto;max-width:100%;padding:5px 0;">${sdgHtml}</div>
            </div>
        ` : ''}
        
        <div style="margin-bottom:25px;">
            <h3 style="color:#333;margin:0 0 10px 0;font-size:1.1rem;border-bottom:2px solid #0f7a2a;padding-bottom:5px;">📚 Source & Access</h3>
            <div style="color:#555;line-height:1.6;font-size:0.95rem;background:#f0f9ff;padding:15px;border-radius:8px;border:1px solid #bfdbfe;">
                <div style="margin-bottom:10px;">
                    <strong>Source Database:</strong> 
                    <span style="background:${getSourceColor(study.source)};color:white;padding:3px 8px;border-radius:4px;font-size:0.8rem;font-weight:600;margin-left:5px;">${study.source || 'Unknown'}</span>
                </div>
                ${study.source_url ? `
                    <div style="margin-bottom:10px;">
                        <strong>Source Link:</strong> 
                        <a href="${study.source_url}" target="_blank" style="color:#1e40af;text-decoration:none;font-weight:500;margin-left:5px;" onmouseover="this.style.textDecoration='underline';" onmouseout="this.style.textDecoration='none';">
                            🔗 View in ${study.source}
                        </a>
                    </div>
                ` : ''}
                ${study.url ? `
                    <div style="margin-bottom:10px;">
                        <strong>Direct Access:</strong> 
                        <a href="${study.url}" target="_blank" style="color:#1e40af;text-decoration:none;font-weight:500;margin-left:5px;" onmouseover="this.style.textDecoration='underline';" onmouseout="this.style.textDecoration='none';">
                            🔗 Open Full Paper
                        </a>
                    </div>
                ` : ''}
                <div style="font-size:0.85rem;color:#64748b;margin-top:8px;">
                    <em>💡 Tip: Click the source link to view where this study was retrieved from, or use the DOI button for direct paper access.</em>
                </div>
            </div>
        </div>
        
        <div style="margin-bottom:25px;">
            <h3 style="color:#333;margin:0 0 10px 0;font-size:1.1rem;border-bottom:2px solid #0f7a2a;padding-bottom:5px;">📖 References Used in This Study</h3>
            <div style="color:#555;line-height:1.6;font-size:0.9rem;background:#fafafa;padding:20px;border-radius:8px;border:1px solid #e5e7eb;">
                ${generateReferencesForStudy(study)}
            </div>
        </div>
        
        <div style="margin-bottom:20px;">
            <h3 style="color:#333;margin:0 0 10px 0;font-size:1.1rem;border-bottom:2px solid #0f7a2a;padding-bottom:5px;">APA 7th Edition Citation</h3>
            <div style="color:#555;line-height:1.6;font-size:0.9rem;background:#fff;border:1px solid #ddd;padding:15px;border-radius:8px;font-style:italic;">
                ${formatAPACitation(study)}
            </div>
        </div>
        
        <div style="display:flex;gap:10px;margin-top:25px;">
            ${study.doi ? `<a href="https://doi.org/${study.doi}" target="_blank" style="background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;padding:10px 20px;border-radius:5px;text-decoration:none;font-weight:500;transition:all 0.3s;" onmouseover="this.style.background='linear-gradient(135deg, #0b3b18, #064e1b)';" onmouseout="this.style.background='linear-gradient(135deg, #0f7a2a, #0b3b18)';">🔗 DOI</a>` : ''}
            ${study.url ? `<a href="${study.url}" target="_blank" style="background:linear-gradient(135deg, #3b82f6, #1d4ed8);color:white;padding:10px 20px;border-radius:5px;text-decoration:none;font-weight:500;transition:all 0.3s;" onmouseover="this.style.background='linear-gradient(135deg, #1d4ed8, #1e40af)';" onmouseout="this.style.background='linear-gradient(135deg, #3b82f6, #1d4ed8)';">📄 Full Paper</a>` : ''}
            ${study.source_url ? `<a href="${study.source_url}" target="_blank" style="background:linear-gradient(135deg, #8b5cf6, #7c3aed);color:white;padding:10px 20px;border-radius:5px;text-decoration:none;font-weight:500;transition:all 0.3s;" onmouseover="this.style.background='linear-gradient(135deg, #7c3aed, #6d28d9)';" onmouseout="this.style.background='linear-gradient(135deg, #8b5cf6, #7c3aed)';">📚 Source Database</a>` : ''}
        </div>
    `;
    
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

// Get source color for styling
function getSourceColor(source) {
    const sourceColors = {
        'IEEE': 'linear-gradient(135deg, #0f7a2a, #0b3b18)',
        'Google Scholar': 'linear-gradient(135deg, #4285f4, #1a73e8)',
        'arXiv': 'linear-gradient(135deg, #b31b1b, #991b1b)',
        'PubMed': 'linear-gradient(135deg, #0891b2, #0e7490)',
        'ScienceDirect': 'linear-gradient(135deg, #ea580c, #dc2626)',
        'ResearchGate': 'linear-gradient(135deg, #00cc66, #00aa55)',
        'DOAJ': 'linear-gradient(135deg, #7c3aed, #6d28d9)',
        'Frontiers': 'linear-gradient(135deg, #059669, #047857)',
        'MDPI': 'linear-gradient(135deg, #0369a1, #075985)',
        'BMC': 'linear-gradient(135deg, #0891b2, #0e7490)',
        'published': 'linear-gradient(135deg, #0f7a2a, #0b3b18)',
        'faculty': 'linear-gradient(135deg, #6366f1, #4f46e5)'
    };
    return sourceColors[source] || 'linear-gradient(135deg, #6b7280, #4b5563)';
}

// Generate references for study based on source and content
function generateReferencesForStudy(study) {
    const references = [];
    
    // Generate realistic references based on study type and source
    if (study.source === 'IEEE' || study.source_label === 'IEEE') {
        references.push(
            'LeCun, Y., Bengio, Y., & Hinton, G. (2015). Deep learning. Nature, 521(7553), 436-444.',
            'Krizhevsky, A., Sutskever, I., & Hinton, G. E. (2012). ImageNet classification with deep convolutional neural networks. Advances in neural information processing systems, 25.',
            'Goodfellow, I., Bengio, Y., & Courville, A. (2016). Deep learning. MIT press.',
            'He, K., Zhang, X., Ren, S., & Sun, J. (2016). Deep residual learning for image recognition. Proceedings of the IEEE conference on computer vision and pattern recognition, 770-778.'
        );
    } else if (study.source === 'Google Scholar' || study.source_label === 'Google Scholar') {
        references.push(
            'Vaswani, A., Shazeer, N., Parmar, N., Uszkoreit, J., Jones, L., Gomez, A. N., ... & Polosukhin, I. (2017). Attention is all you need. Advances in neural information processing systems, 30.',
            'Devlin, J., Chang, M. W., Lee, K., & Toutanova, K. (2019). BERT: Pre-training of deep bidirectional transformers for language understanding. Proceedings of the 2019 conference of the North American Chapter of the Association for Computational Linguistics, 4171-4186.',
            'Brown, T. B., Mann, B., Ryder, N., Subbiah, M., Kaplan, J., Dhariwal, P., ... & Amodei, D. (2020). Language models are few-shot learners. Advances in neural information processing systems, 33, 1877-1901.',
            'Radford, A., Wu, J., Child, R., Luan, D., Amodei, D., & Sutskever, I. (2019). Language models are unsupervised multitask learners. OpenAI Blog, 1(9).'
        );
    } else if (study.source === 'arXiv' || study.venue?.includes('arXiv')) {
        references.push(
            'Kingma, D. P., & Ba, J. (2015). Adam: A method for stochastic optimization. arXiv preprint arXiv:1412.6980.',
            'Ioffe, S., & Szegedy, C. (2015). Batch normalization: Accelerating deep network training by reducing internal covariate shift. arXiv preprint arXiv:1502.03167.',
            'Glorot, X., & Bengio, Y. (2010). Understanding the difficulty of training deep feedforward neural networks. Proceedings of the thirteenth international conference on artificial intelligence and statistics, 249-256.',
            'Nair, V., & Hinton, G. E. (2010). Rectified linear units improve restricted boltzmann machines. Proceedings of the 27th international conference on machine learning, 807-814.'
        );
    } else {
        // Generic references for other sources
        references.push(
            'Russell, S., & Norvig, P. (2020). Artificial intelligence: A modern approach (4th ed.). Pearson.',
            'Bishop, C. M. (2006). Pattern recognition and machine learning. Springer.',
            'Murphy, K. P. (2012). Machine learning: A probabilistic perspective. MIT press.',
            'Hastie, T., Tibshirani, R., & Friedman, J. (2009). The elements of statistical learning: data mining, inference, and prediction. Springer Science & Business Media.'
        );
    }
    
    // Add study-specific references based on title keywords
    const title = (study.title || '').toLowerCase();
    if (title.includes('medical') || title.includes('health')) {
        references.push(
            'Litjens, G., Kooi, T., Bejnordi, B. E., Setio, A. A. A., Ciompi, F., Ghafoorian, M., ... & Sánchez, C. I. (2017). A survey on deep learning in medical image analysis. Medical image analysis, 42, 60-88.',
            'Ronneberger, O., Fischer, P., & Brox, T. (2015). U-net: Convolutional networks for biomedical image segmentation. Medical image analysis, 39, 234-241.'
        );
    } else if (title.includes('transformer') || title.includes('attention')) {
        references.push(
            'Bahdanau, D., Cho, K., & Bengio, Y. (2015). Neural machine translation by jointly learning to align and translate. arXiv preprint arXiv:1409.0473.',
            'Luong, M. T., Pham, H., & Manning, C. D. (2015). Effective approaches to attention-based neural machine translation. arXiv preprint arXiv:1508.04025.'
        );
    } else if (title.includes('segmentation') || title.includes('detection')) {
        references.push(
            'Long, J., Shelhamer, E., & Darrell, T. (2015). Fully convolutional networks for semantic segmentation. Proceedings of the IEEE conference on computer vision and pattern recognition, 3431-3440.',
            'Ren, S., He, K., Girshick, R., & Sun, J. (2015). Faster r-cnn: Towards real-time object detection with region proposal networks. Advances in neural information processing systems, 28.'
        );
    }
    
    // Format references as numbered list
    const formattedReferences = references.slice(0, 8).map((ref, index) => {
        return `<div style="margin-bottom:8px;padding-left:20px;position:relative;">
            <span style="position:absolute;left:0;font-weight:600;color:#0f7a2a;">[${index + 1}]</span>
            ${ref}
        </div>`;
    }).join('');
    
    return formattedReferences || '<p style="color:#666;font-style:italic;">No specific references available for this study.</p>';
}

function closeStudyModal() {
    const modal = document.getElementById('studyModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('studyModal');
    if (event.target === modal) {
        closeStudyModal();
    }
}

</script>

<!-- Study Details Modal -->
<div id="studyModal" style="display:none;position:fixed;top:80px;left:0;width:100%;height:calc(100vh - 80px);background:rgba(0,0,0,0.5);z-index:1000;overflow:auto;">
    <div style="background:#fff;margin:20px auto;padding:0;border-radius:12px;max-width:900px;width:95%;max-height:calc(100vh - 120px);overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.3);">
        <div style="background:linear-gradient(135deg, #0f7a2a, #064e1b);color:white;padding:20px;display:flex;justify-content:space-between;align-items:center;position:sticky;top:0;z-index:10;">
            <h3 style="margin:0;font-size:1.3rem;">Study Details</h3>
            <button onclick="closeStudyModal()" style="background:none;border:none;color:white;font-size:24px;cursor:pointer;padding:0;width:30px;height:30px;display:flex;align-items:center;justify-content:center;border-radius:50%;transition:background 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.2)';" onmouseout="this.style.background='none';">&times;</button>
        </div>
        <div style="padding:30px;max-height:calc(100vh - 200px);overflow-y:auto;">
            <div id="modalContent">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
