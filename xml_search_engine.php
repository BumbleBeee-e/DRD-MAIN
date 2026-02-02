<?php
// Clean output buffer to prevent any HTML/whitespace before JSON
if (ob_get_length()) ob_clean();

// Suppress all errors and warnings
error_reporting(0);
ini_set('display_errors', 0);

// XML-based Search Engine with Text Mining
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');

require_once 'functions.php';

class XMLSearchEngine {
    private $db;
    private $stopWords = [
        'the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for', 'of', 'with', 'by', 
        'is', 'are', 'was', 'were', 'be', 'been', 'being', 'have', 'has', 'had', 'do', 'does', 'did',
        'will', 'would', 'shall', 'should', 'can', 'could', 'may', 'might', 'must', 'ought',
        'this', 'that', 'these', 'those', 'i', 'you', 'he', 'she', 'it', 'we', 'they', 'me', 'him', 'her', 'us', 'them',
        'what', 'which', 'who', 'whom', 'whose', 'where', 'when', 'why', 'how', 'if', 'as', 'because', 'since', 'until', 'while'
    ];
    
    public function __construct() {
        $database = new ResearchDatabase();
        $this->db = $database->getConnection();
    }
    
    // Advanced text mining with stemming and synonyms
    public function mineText($query) {
        $query = strtolower(trim($query));
        
        // Remove stop words
        $words = array_filter(explode(' ', $query), function($word) {
            return !in_array($word, $this->stopWords) && strlen($word) > 2;
        });
        
        // Apply stemming (simple version)
        $stemmedWords = array_map([$this, 'stemWord'], $words);
        
        // Get synonyms
        $synonyms = $this->getSynonyms($words);
        
        // Combine all terms
        $allTerms = array_unique(array_merge($words, $stemmedWords, $synonyms));
        
        return [
            'original' => $query,
            'terms' => $allTerms,
            'weights' => $this->calculateWeights($words, $stemmedWords, $synonyms)
        ];
    }
    
    // Simple stemming algorithm
    private function stemWord($word) {
        $word = strtolower($word);
        
        // Remove common suffixes
        $suffixes = ['ing', 'ed', 'er', 'est', 'ly', 'tion', 'sion', 'ness', 'ment', 'ity', 'ant', 'ent', 'ion', 'ou', 'is', 'al', 'ous', 'ive', 'ize', 'ise'];
        
        foreach ($suffixes as $suffix) {
            if (substr($word, -strlen($suffix)) === $suffix && strlen($word) > strlen($suffix) + 2) {
                return substr($word, 0, -strlen($suffix));
            }
        }
        
        return $word;
    }
    
    // Get synonyms for agricultural and research terms
    private function getSynonyms($words) {
        $synonymMap = [
            'agriculture' => ['farming', 'cultivation', 'crop', 'harvest', 'agricultural', 'husbandry'],
            'research' => ['study', 'investigation', 'analysis', 'examination', 'experiment', 'inquiry'],
            'sustainable' => ['eco-friendly', 'environmental', 'green', 'conservation', 'renewable'],
            'technology' => ['tech', 'innovation', 'digital', 'automation', 'modern', 'advanced'],
            'education' => ['learning', 'teaching', 'academic', 'instruction', 'curriculum', 'pedagogy'],
            'climate' => ['weather', 'environment', 'atmospheric', 'temperature', 'climatic'],
            'water' => ['irrigation', 'hydro', 'moisture', 'hydration', 'aquatic', 'watery'],
            'soil' => ['earth', 'land', 'ground', 'dirt', 'terrain', 'earthy'],
            'plant' => ['crop', 'vegetation', 'flora', 'botanical', 'herb', 'vegetable'],
            'animal' => ['livestock', 'creature', 'fauna', 'beast', 'zoological'],
            'food' => ['nutrition', 'diet', 'sustenance', 'provisions', 'edible'],
            'health' => ['wellness', 'medical', 'fitness', 'wellbeing', 'healthy'],
            'development' => ['growth', 'progress', 'advancement', 'improvement', 'evolution'],
            'management' => ['administration', 'supervision', 'control', 'oversight', 'governance'],
            'quality' => ['standard', 'excellence', 'superior', 'premium', 'high-quality'],
            'production' => ['manufacturing', 'creation', 'output', 'yield', 'generation'],
            'system' => ['framework', 'structure', 'method', 'approach', 'methodology'],
            'analysis' => ['examination', 'evaluation', 'assessment', 'review', 'study'],
            'data' => ['information', 'statistics', 'figures', 'metrics', 'dataset'],
            'model' => ['framework', 'pattern', 'example', 'prototype', 'template'],
            'method' => ['technique', 'procedure', 'process', 'approach', 'methodology'],
            'result' => ['outcome', 'finding', 'conclusion', 'effect', 'consequence'],
            'carbon' => ['carbonaceous', 'carbon-based', 'co2', 'carbon dioxide'],
            'organic' => ['natural', 'biological', 'eco', 'environmental'],
            'chemical' => ['substance', 'compound', 'synthetic', 'artificial'],
            'biological' => ['bio', 'living', 'organism', 'organic'],
            'environmental' => ['eco', 'green', 'sustainable', 'environment'],
            'energy' => ['power', 'fuel', 'renewable', 'solar', 'wind'],
            'efficiency' => ['effective', 'optimal', 'productive', 'efficient'],
            'impact' => ['effect', 'influence', 'consequence', 'outcome'],
            'assessment' => ['evaluation', 'analysis', 'review', 'study'],
            'performance' => ['achievement', 'result', 'outcome', 'success'],
            'innovation' => ['invention', 'creation', 'new', 'novel'],
            'digital' => ['electronic', 'computer', 'online', 'virtual'],
            'modern' => ['contemporary', 'current', 'advanced', 'new'],
            'traditional' => ['conventional', 'classical', 'old', 'established'],
            'natural' => ['organic', 'environmental', 'eco', 'green'],
            'artificial' => ['synthetic', 'man-made', 'manufactured', 'fake'],
            'experimental' => ['test', 'trial', 'research', 'study'],
            'theoretical' => ['conceptual', 'academic', 'scholarly', 'theoretical']
        ];
        
        $synonyms = [];
        foreach ($words as $word) {
            $word = strtolower($word);
            if (isset($synonymMap[$word])) {
                $synonyms = array_merge($synonyms, $synonymMap[$word]);
            }
        }
        
        return array_unique($synonyms);
    }
    
    // Calculate term weights for relevance scoring
    private function calculateWeights($originalWords, $stemmedWords, $synonyms) {
        $weights = [];
        
        // Original words get highest weight
        foreach ($originalWords as $word) {
            $weights[$word] = 1.0;
        }
        
        // Stemmed words get medium weight
        foreach ($stemmedWords as $word) {
            if (!isset($weights[$word])) {
                $weights[$word] = 0.8;
            }
        }
        
        // Synonyms get lower weight
        foreach ($synonyms as $word) {
            if (!isset($weights[$word])) {
                $weights[$word] = 0.6;
            }
        }
        
        return $weights;
    }
    
    // Perform intelligent search
    public function search($query, $limit = 10) {
        if (!$this->db) {
            return ['success' => false, 'message' => 'Database connection failed'];
        }
        
        $minedData = $this->mineText($query);
        $terms = $minedData['terms'];
        $weights = $minedData['weights'];
        
        if (empty($terms)) {
            return ['success' => false, 'message' => 'No valid search terms'];
        }
        
        // Search published research
        $publishedResults = $this->searchPublished($terms, $weights, $limit);
        
        // Search faculty research
        $facultyResults = $this->searchFaculty($terms, $weights, $limit);
        
        // Combine and rank results
        $allResults = array_merge($publishedResults, $facultyResults);
        
        // Sort by relevance score
        usort($allResults, function($a, $b) {
            return $b['relevance_score'] <=> $a['relevance_score'];
        });
        
        return [
            'success' => true,
            'query' => $query,
            'mined_terms' => $minedData,
            'total_results' => count($allResults),
            'results' => array_slice($allResults, 0, $limit)
        ];
    }
    
    // Search published research with relevance scoring
    private function searchPublished($terms, $weights, $limit) {
        $results = [];
        
        try {
            $sql = "SELECT id, title, researcher_s, project_lead, journal, doi, year_published, abstract, sdg_map, scopus_index, file_path, thumbnail_path, citations 
                    FROM published";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($rows as $row) {
                $score = $this->calculateRelevanceScore($row, $terms, $weights);
                
                if ($score > 0) {
                    $results[] = [
                        'id' => $row['id'],
                        'title' => $this->highlightTerms($row['title'], $terms),
                        'researcher' => $this->highlightTerms($row['researcher_s'], $terms),
                        'project_lead' => $this->highlightTerms($row['project_lead'], $terms),
                        'abstract' => $this->truncateAndHighlight($row['abstract'], $terms),
                        'journal' => $this->highlightTerms($row['journal'], $terms),
                        'doi' => $row['doi'],
                        'year_published' => $row['year_published'],
                        'sdg_map' => $row['sdg_map'],
                        'scopus_index' => $row['scopus_index'],
                        'file_path' => $row['file_path'],
                        'thumbnail_path' => $row['thumbnail_path'],
                        'citations' => $row['citations'],
                        'source' => 'published',
                        'type' => 'Published Research',
                        'relevance_score' => $score
                    ];
                }
            }
        } catch (Exception $e) {
            // Log error but continue
        }
        
        return $results;
    }
    
    // Search faculty research with relevance scoring
    private function searchFaculty($terms, $weights, $limit) {
        $results = [];
        
        try {
            $sql = "SELECT id, title, researcher_s, project_lead, funding_agency, year_completed, abstract, sdg_map, file_path, ipr, funds, funding 
                    FROM faculty_research";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($rows as $row) {
                $score = $this->calculateRelevanceScore($row, $terms, $weights);
                
                if ($score > 0) {
                    $results[] = [
                        'id' => $row['id'],
                        'title' => $this->highlightTerms($row['title'], $terms),
                        'researcher' => $this->highlightTerms($row['researcher_s'], $terms),
                        'project_lead' => $this->highlightTerms($row['project_lead'], $terms),
                        'abstract' => $this->truncateAndHighlight($row['abstract'], $terms),
                        'funding_agency' => $this->highlightTerms($row['funding_agency'], $terms),
                        'year_completed' => $row['year_completed'],
                        'sdg_map' => $row['sdg_map'],
                        'file_path' => $row['file_path'],
                        'ipr' => $row['ipr'],
                        'funds' => $row['funds'],
                        'funding' => $row['funding'],
                        'source' => 'faculty',
                        'type' => 'Faculty Research',
                        'relevance_score' => $score
                    ];
                }
            }
        } catch (Exception $e) {
            // Log error but continue
        }
        
        return $results;
    }
    
    // Calculate relevance score based on term frequency and position
    private function calculateRelevanceScore($row, $terms, $weights) {
        $score = 0;
        $fields = ['title', 'researcher_s', 'project_lead', 'abstract', 'sdg_map', 'journal', 'doi', 'funding_agency'];
        
        foreach ($fields as $field) {
            if (isset($row[$field])) {
                $fieldValue = strtolower($row[$field]);
                
                foreach ($terms as $term) {
                    $term = strtolower($term);
                    $weight = isset($weights[$term]) ? $weights[$term] : 0.5;
                    
                    // Count occurrences
                    $count = substr_count($fieldValue, $term);
                    
                    // Title gets highest multiplier
                    $multiplier = 1.0;
                    if ($field === 'title') $multiplier = 3.0;
                    elseif ($field === 'researcher_s') $multiplier = 2.0;
                    elseif ($field === 'abstract') $multiplier = 1.5;
                    elseif ($field === 'sdg_map') $multiplier = 1.2;
                    
                    // Bonus for exact matches
                    if (strpos($fieldValue, $term) !== false) {
                        $score += $count * $weight * $multiplier;
                    }
                }
            }
        }
        
        return round($score, 2);
    }
    
    // Highlight search terms in text
    private function highlightTerms($text, $terms) {
        if (empty($text) || empty($terms)) return htmlspecialchars($text);
        
        foreach ($terms as $term) {
            if (strlen($term) > 2) {
                $pattern = '/\b(' . preg_quote($term, '/') . ')\b/i';
                $text = preg_replace($pattern, '<mark class="search-highlight">$1</mark>', $text);
            }
        }
        
        return $text;
    }
    
    // Truncate abstract and highlight terms
    private function truncateAndHighlight($text, $terms) {
        if (empty($text)) return '';
        
        $highlighted = $this->highlightTerms($text, $terms);
        
        if (strlen($highlighted) > 300) {
            $truncated = substr($highlighted, 0, 300);
            
            // Don't cut in the middle of a highlighted term
            $lastMark = strrpos($truncated, '<mark');
            if ($lastMark !== false && $lastMark > 250) {
                $truncated = substr($truncated, 0, $lastMark);
            }
            
            return $truncated . '...';
        }
        
        return $highlighted;
    }
    
    // Generate XML response
    public function generateXML($data) {
        $xml = new SimpleXMLElement('<search_results/>');
        
        $xml->addChild('query', htmlspecialchars($data['query']));
        $xml->addChild('total_results', $data['total_results']);
        $xml->addChild('success', $data['success'] ? 'true' : 'false');
        
        if (isset($data['mined_terms'])) {
            $minedTerms = $xml->addChild('mined_terms');
            $minedTerms->addChild('original', htmlspecialchars($data['mined_terms']['original']));
            
            $termsNode = $minedTerms->addChild('terms');
            foreach ($data['mined_terms']['terms'] as $term) {
                $termsNode->addChild('term', htmlspecialchars($term));
            }
        }
        
        $resultsNode = $xml->addChild('results');
        foreach ($data['results'] as $result) {
            $resultNode = $resultsNode->addChild('result');
            $resultNode->addAttribute('id', $result['id']);
            $resultNode->addAttribute('source', $result['source']);
            $resultNode->addAttribute('relevance', $result['relevance_score']);
            
            foreach ($result as $key => $value) {
                if ($key !== 'id' && $key !== 'source' && $key !== 'relevance_score') {
                    $resultNode->addChild($key, htmlspecialchars(strip_tags($value)));
                }
            }
        }
        
        return $xml->asXML();
    }
}

// Handle AJAX request
$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$format = isset($_GET['format']) ? strtolower($_GET['format']) : 'json';
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;

if (empty($query)) {
    $response = [
        'success' => false,
        'message' => 'Empty search query',
        'results' => []
    ];
} else {
    $searchEngine = new XMLSearchEngine();
    $response = $searchEngine->search($query, $limit);
}

// Return response in requested format
if ($format === 'xml') {
    header('Content-Type: application/xml; charset=utf-8');
    echo $searchEngine->generateXML($response);
} else {
    echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
?>
