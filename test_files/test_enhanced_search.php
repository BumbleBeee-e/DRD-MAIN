<?php
require_once 'functions.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Enhanced Search Results Design</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; }
        h1 { color: #0f2a0f; text-align: center; margin-bottom: 30px; }
        .search-result { padding: 20px; border: 1px solid #e0e0e0; border-radius: 16px; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 16px; transition: all 0.3s ease; }
        .search-result:hover { transform: translateY(-2px); box-shadow: 0 4px 16px rgba(0,0,0,0.12); }
        .result-content { display: flex; gap: 16px; align-items: flex-start; }
        .result-text { flex: 1; min-width: 250px; }
        .result-title { font-weight: 700; color: #0f2a0f; margin-bottom: 12px; font-size: 18px; line-height: 1.3; }
        .result-title a { color: inherit; text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .result-meta { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 12px; }
        .meta-pill { background: linear-gradient(135deg, #0f7a2a, #0b3b18); color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .meta-pill.web { background: linear-gradient(135deg, #ff6b35, #ff8c42); }
        .muted { color: #666; font-size: 13px; display: flex; align-items: center; gap: 4px; }
        .result-description { color: #555; line-height: 1.6; font-size: 14px; margin-bottom: 12px; }
        .visit-link { color: #0f7a2a; text-decoration: none; font-size: 13px; font-weight: 500; display: inline-flex; align-items: center; gap: 4px; }
        .result-image { width: 140px; height: 100px; flex-shrink: 0; }
        .result-image img { width: 100%; height: 100%; object-fit: cover; border-radius: 12px; }
        .image-placeholder { width: 100%; height: 100%; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #666; font-size: 12px; text-align: center; padding: 8px; }
        .web-placeholder { background: linear-gradient(135deg, #f8f9fa, #e9ecef); }
        .local-placeholder { background: linear-gradient(135deg, #e8f5e8, #d4edd4); color: #0f7a2a; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>Enhanced Search Results Design</h1>";

// Test with different search queries
$test_queries = ['research', 'scuaa', 'extension', 'admission'];

foreach ($test_queries as $query) {
    echo "<h2 style='color: #0f7a2a; margin-top: 40px;'>Search Results for: '$query'</h2>";
    
    $results = web_search_tau($query, 3);
    
    if (empty($results)) {
        echo "<p>No results found for '$query'</p>";
        continue;
    }
    
    foreach ($results as $result) {
        echo "<div class='search-result'>
            <div class='result-content'>
                <div class='result-text'>
                    <div class='result-title'>
                        <a href='" . htmlspecialchars($result['url'] ?? '#') . "' target='_blank'>
                            " . htmlspecialchars($result['title'] ?? 'Untitled') . "
                            <svg width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' style='color: #0f7a2a;'>
                                <path d='M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6'></path>
                                <polyline points='15,3 21,3 21,9'></polyline>
                                <line x1='10' y1='14' x2='21' y2='3'></line>
                            </svg>
                        </a>
                    </div>
                    <div class='result-meta'>
                        <span class='meta-pill web'>Web</span>
                        <span class='muted'>
                            <svg width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                                <circle cx='12' cy='12' r='10'></circle>
                                <line x1='2' y1='12' x2='22' y2='12'></line>
                                <path d='M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z'></path>
                            </svg>
                            External link
                        </span>
                    </div>
                    <div class='result-description'>
                        " . htmlspecialchars($result['snippet'] ?? 'No description available') . "
                    </div>
                    <div>
                        <a href='" . htmlspecialchars($result['url'] ?? '#') . "' target='_blank' class='visit-link'>
                            Visit website
                            <svg width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                                <path d='M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6'></path>
                                <polyline points='15,3 21,3 21,9'></polyline>
                                <line x1='10' y1='14' x2='21' y2='3'></line>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class='result-image'>";
        
        if (!empty($result['image_url'])) {
            echo "<img src='" . htmlspecialchars($result['image_url']) . "' alt='" . htmlspecialchars($result['title'] ?? 'Image') . "' onerror=\"this.style.display='none'; this.nextElementSibling.style.display='flex';\">";
        }
        
        echo "<div class='image-placeholder web-placeholder' " . (!empty($result['image_url']) ? "style='display:none;'" : "") . ">
            <div style='display:flex;flex-direction:column;align-items:center;gap:4px;'>
                <svg width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                    <circle cx='12' cy='12' r='10'></circle>
                    <line x1='2' y1='12' x2='22' y2='12'></line>
                    <path d='M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z'></path>
                </svg>
                <span>Web Preview</span>
            </div>
        </div>
        </div>
        </div>";
    }
}

echo "
    </div>
</body>
</html>";
?>
