<?php
require_once 'functions.php';

echo "<h1>Diverse Research Articles Search (No AI/Machine Learning Focus)</h1>";

echo "<h2>Updated Research Sources</h2>";
echo "<p>The research articles search now includes 7 diverse academic databases and avoids AI/machine learning focus:</p>";

echo "<ul>";
echo "<li>✅ <strong>IEEE Xplore:</strong> Engineering and technology research</li>";
echo "<li>✅ <strong>Google Scholar:</strong> Broad academic coverage</li>";
echo "<li>✅ <strong>arXiv:</strong> Physics, mathematics, computer science</li>";
echo "<li>✅ <strong>DOAJ:</strong> Open access journals</li>";
echo "<li>✅ <strong>ResearchGate:</strong> Social networking for scientists</li>";
echo "<li>✅ <strong>PubMed:</strong> Biomedical and clinical research</li>";
echo "<li>✅ <strong>ScienceDirect:</strong> Multidisciplinary scientific research</li>";
echo "</ul>";

echo "<h2>General Research Topics (No AI/ML Focus)</h2>";
echo "<p>Mock results now generate diverse, general research topics based on user input:</p>";

$test_queries = [
    "climate change",
    "renewable energy", 
    "biotechnology",
    "nanotechnology",
    "materials science",
    "environmental science",
    "public health",
    "sustainable development"
];

foreach ($test_queries as $query) {
    echo "<h3>Query: '$query'</h3>";
    
    $results = search_research_articles($query, 5);
    
    echo "<div style='display:grid;gap:10px;margin-bottom:20px;'>";
    
    foreach ($results as $result) {
        echo "<div style='border:1px solid #ddd;padding:12px;border-radius:8px;background:#f9f9f9;'>";
        echo "<h4 style='color:#0f7a2a;margin:0 0 6px 0;font-size:14px;'>" . htmlspecialchars($result['title']) . "</h4>";
        echo "<div style='display:flex;gap:6px;margin-bottom:6px;'>";
        echo "<span style='background:linear-gradient(135deg, #0f7a2a, #0b3b18);color:white;padding:2px 6px;border-radius:8px;font-size:9px;'>Research</span>";
        echo "<span style='background:linear-gradient(135deg, #228B22, #0f7a2a);color:white;padding:2px 6px;border-radius:8px;font-size:9px;'>" . htmlspecialchars($result['source']) . "</span>";
        echo "</div>";
        echo "<p style='font-size:11px;color:#555;margin:0 0 6px 0;'><strong>Authors:</strong> " . htmlspecialchars($result['authors']) . "</p>";
        echo "<p style='font-size:11px;color:#555;margin:0 0 6px 0;'><strong>Abstract Preview:</strong> " . htmlspecialchars(truncate_text($result['content'], 150)) . "...</p>";
        echo "</div>";
    }
    
    echo "</div>";
}

echo "<h2>Topic Generation Examples</h2>";
echo "<table style='border-collapse:collapse;width:100%;margin:20px 0;'>";
echo "<tr><th style='border:1px solid #ddd;padding:8px;background:#f5f5f5;'>Search Query</th><th style='border:1px solid #ddd;padding:8px;background:#f5f5f5;'>Generated Topics</th></tr>";

foreach (['climate change', 'biotechnology', 'nanotechnology', 'public health'] as $query) {
    echo "<tr>";
    echo "<td style='border:1px solid #ddd;padding:8px;'><strong>$query</strong></td>";
    echo "<td style='border:1px solid #ddd;padding:8px;'>";
    echo "<ul style='margin:0;padding-left:20px;'>";
    echo "<li>Comprehensive Analysis of " . ucfirst($query) . " Methodologies</li>";
    echo "<li>Novel Approaches to " . ucfirst($query) . " Systems</li>";
    echo "<li>Advanced Frameworks for " . ucfirst($query) . " Applications</li>";
    echo "<li>Emerging Trends in " . ucfirst($query) . " Research</li>";
    echo "<li>Theoretical Foundations of " . ucfirst($query) . " Studies</li>";
    echo "</ul>";
    echo "</td>";
    echo "</tr>";
}

echo "</table>";

echo "<h2>New Research Sources Added</h2>";

echo "<h3>PubMed (Biomedical Research)</h3>";
echo "<ul>";
echo "<li><strong>Focus:</strong> Clinical studies, medical research, biomedical sciences</li>";
echo "<li><strong>Topics:</strong> Clinical outcomes, systematic reviews, evidence-based analysis</li>";
echo "<li><strong>API:</strong> PubMed E-utilities (real API with fallback)</li>";
echo "<li><strong>Citation:</strong> APA format with DOI links</li>";
echo "</ul>";

echo "<h3>ScienceDirect (Multidisciplinary)</h3>";
echo "<ul>";
echo "<li><strong>Focus:</strong> Multidisciplinary scientific research</li>";
echo "<li><strong>Topics:</strong> Integration analysis, emerging technologies, innovation</li>";
echo "<li><strong>API:</strong> Mock implementation (requires API key)</li>";
echo "<li><strong>Citation:</strong> APA format with DOI links</li>";
echo "</ul>";

echo "<h2>Code Inspiration from LiteratureSearch Class</h2>";
echo "<p>The updated system incorporates best practices from the provided LiteratureSearch class:</p>";

echo "<ul>";
echo "<li>✅ <strong>Multiple API Integration:</strong> Similar approach to searching multiple sources</li>";
echo "<li>✅ <strong>Error Handling:</strong> Comprehensive try-catch blocks for each source</li>";
echo "<li>✅ <strong>Fallback Results:</strong> Mock results when APIs fail</li>";
echo "<li>✅ <strong>Standardized Format:</strong> Consistent data structure across all sources</li>";
echo "<li>✅ <strong>Citation Generation:</strong> APA format for all research papers</li>";
echo "<li>✅ <strong>DOI Support:</strong> DOI extraction and linking</li>";
echo "<li>✅ <strong>Author Formatting:</strong> Proper author name handling</li>";
echo "</ul>";

echo "<h2>Benefits of Updated System</h2>";
echo "<ul>";
echo "<li>✅ <strong>Broader Coverage:</strong> 7 research databases instead of 5</li>";
echo "<li>✅ <strong>Biomedical Research:</strong> PubMed adds medical and clinical research</li>";
echo "<li>✅ <strong>Multidisciplinary:</strong> ScienceDirect covers all scientific fields</li>";
echo "<li>✅ <strong>No AI/ML Focus:</strong> General research topics for any query</li>";
echo "<li>✅ <strong>Professional Citations:</strong> Proper APA formatting for all sources</li>";
echo "<li>✅ <strong>Real APIs:</strong> PubMed and arXiv provide real research papers</li>";
echo "<li>✅ <strong>Better Structure:</strong> Inspired by professional literature search systems</li>";
echo "</ul>";

echo "<h2>Sample Research Topics by Field</h2>";

$fields = [
    'Biomedical' => ['clinical trials', 'drug discovery', 'medical imaging', 'public health'],
    'Engineering' => ['structural analysis', 'materials testing', 'process optimization', 'quality control'],
    'Environmental' => ['climate modeling', 'pollution control', 'sustainability', 'conservation'],
    'Physical Sciences' => ['particle physics', 'quantum mechanics', 'astronomy', 'materials science'],
    'Social Sciences' => ['economic analysis', 'social behavior', 'policy studies', 'education research']
];

foreach ($fields as $field => $topics) {
    echo "<h4>$field Research</h4>";
    echo "<p style='color:#666;'>";
    foreach ($topics as $topic) {
        echo "<span style='background:#e8f5e8;padding:4px 8px;border-radius:4px;margin:2px;display:inline-block;'>" . htmlspecialchars($topic) . "</span> ";
    }
    echo "</p>";
}

echo "<h2>Test Live Search</h2>";
echo "<p><a href='search.php?q=climate+change&research=1'>Test climate change research (no AI/ML)</a></p>";
echo "<p><a href='search.php?q=biotechnology&research=1'>Test biotechnology research</a></p>";
echo "<p><a href='search.php?q=nanotechnology&research=1'>Test nanotechnology research</a></p>";
echo "<p><a href='search.php?q=public+health&research=1'>Test public health research</a></p>";
echo "<p><small>Note: Results now come from 7 diverse sources with general research topics</small></p>";
?>
