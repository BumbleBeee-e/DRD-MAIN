<?php
require_once 'functions.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$q = isset($_GET['q']) ? trim((string) $_GET['q']) : '';
$q = preg_replace('/\s+/', ' ', $q);

$scope = isset($_GET['scope']) ? strtolower(trim((string) $_GET['scope'])) : 'all';
if (!in_array($scope, ['all', 'local', 'web'], true)) {
    $scope = 'all';
}

$allow_web = isset($_GET['allow_web']) ? (int) $_GET['allow_web'] : 0;

$cache_dir = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'drd_cache';
if (!is_dir($cache_dir)) {
    @mkdir($cache_dir, 0777, true);
}

$cache_get = function($key, $ttlSeconds) use ($cache_dir) {
    $file = $cache_dir . DIRECTORY_SEPARATOR . $key . '.json';
    if (!is_file($file)) return null;
    $raw = @file_get_contents($file);
    if ($raw === false) return null;
    $data = json_decode($raw, true);
    if (!is_array($data) || !isset($data['ts']) || !isset($data['data'])) return null;
    if ((time() - (int) $data['ts']) > (int) $ttlSeconds) return null;
    if (!is_array($data['data'])) return null;
    return $data['data'];
};

$cache_set = function($key, $value) use ($cache_dir) {
    $file = $cache_dir . DIRECTORY_SEPARATOR . $key . '.json';
    $payload = json_encode(['ts' => time(), 'data' => $value]);
    @file_put_contents($file, $payload, LOCK_EX);
};

if ($q === '' || mb_strlen($q) < 2) {
    echo json_encode([
        'query' => $q,
        'items' => [],
    ]);
    exit;
}

$directLinks = [
    [
        'source' => 'TAU',
        'label' => 'Direct',
        'title' => 'TAU R&D (Official Page)',
        'snippet' => 'Open the official TAU Research & Development page.',
        'url' => 'http://tau.edu.ph/index.php/research-extension-training/research-and-development',
        'modal_body' => 'Official TAU page for research and development information.',
        'score' => 2000,
    ],
    [
        'source' => 'Facebook',
        'label' => 'Direct',
        'title' => 'Search “' . $q . '” on TAU (Facebook)',
        'snippet' => 'Direct Facebook page search for posts containing your keyword.',
        'url' => 'https://www.facebook.com/tarlacagriculturaluniversity/search/?q=' . rawurlencode($q),
        'modal_body' => 'Opens TAU Facebook page search for: ' . $q,
        'score' => 1900,
    ],
    [
        'source' => 'Facebook',
        'label' => 'Direct',
        'title' => 'Search “' . $q . '” on TAUIPSU (Facebook)',
        'snippet' => 'Direct Facebook page search for posts containing your keyword.',
        'url' => 'https://www.facebook.com/TAUIPSU/search/?q=' . rawurlencode($q),
        'modal_body' => 'Opens TAUIPSU Facebook page search for: ' . $q,
        'score' => 1800,
    ],
    [
        'source' => 'Facebook',
        'label' => 'Direct',
        'title' => 'Search “' . $q . '” on TAU OARS (Facebook)',
        'snippet' => 'Direct Facebook page search for posts containing your keyword.',
        'url' => 'https://www.facebook.com/tau.oars/search/?q=' . rawurlencode($q),
        'modal_body' => 'Opens TAU OARS Facebook page search for: ' . $q,
        'score' => 1700,
    ],
    [
        'source' => 'Web',
        'label' => 'Direct',
        'title' => 'Search “' . $q . '” on TAU website (tau.edu.ph)',
        'snippet' => 'Direct web search restricted to tau.edu.ph for your keyword.',
        'url' => 'https://duckduckgo.com/?q=' . rawurlencode($q . ' site:tau.edu.ph'),
        'modal_body' => 'Opens a web search for: ' . $q . ' site:tau.edu.ph',
        'score' => 1600,
    ],
];

$localResults = [];
if ($scope === 'all' || $scope === 'local') {
    $localResults = searchContent($q);
}

$webQueryBase = $q . ' "Tarlac Agricultural University" research development';
$webQueries = [
    $webQueryBase,
    $q . ' site:tau.edu.ph research development',
    $q . ' site:facebook.com/tarlacagriculturaluniversity',
];

$webResults = [];
if ($scope === 'all' || $scope === 'web') {
    $cacheKey = 'web_search_' . md5(strtolower($q));
    $cacheTtl = 300;
    $cached = $cache_get($cacheKey, $cacheTtl);
    if (is_array($cached)) {
        $webResults = $cached;
    }

    // If web fetching isn't explicitly allowed (typing/real-time mode), return cached results
    // or fallback quickly to keep the UI responsive.
    if ($allow_web !== 1 && empty($webResults)) {
        $webResults = [
            [
                'type' => 'web',
                'source' => 'TAU',
                'title' => 'TAU - Research and Development (Official)',
                'snippet' => 'Official TAU page for research, extension, training, and research & development related information.',
                'url' => 'http://tau.edu.ph/index.php/research-extension-training/research-and-development',
            ],
            [
                'type' => 'web',
                'source' => 'Facebook',
                'title' => 'Tarlac Agricultural University (Facebook Page)',
                'snippet' => 'Official Facebook page of Tarlac Agricultural University.',
                'url' => 'https://www.facebook.com/tarlacagriculturaluniversity',
            ],
        ];
    }

    if ($allow_web === 1 && empty($webResults)) {
        $seen = [];
        foreach ($webQueries as $wq) {
            $batch = web_search_duckduckgo_html($wq, 3);
            if (empty($batch)) {
                $batch = web_search_duckduckgo($wq, 3);
            }

            foreach ($batch as $wr) {
                $url = $wr['url'] ?? '';
                if ($url === '') continue;
                if (isset($seen[$url])) continue;
                $seen[$url] = true;
                $webResults[] = $wr;
            }

            if (count($webResults) >= 6) break;
        }

        if (empty($webResults)) {
            $webResults = [
                [
                    'type' => 'web',
                    'source' => 'TAU',
                    'title' => 'TAU - Research and Development (Official)',
                    'snippet' => 'Official TAU page for research, extension, training, and research & development related information.',
                    'url' => 'http://tau.edu.ph/index.php/research-extension-training/research-and-development',
                ],
                [
                    'type' => 'web',
                    'source' => 'Facebook',
                    'title' => 'Tarlac Agricultural University (Facebook Page)',
                    'snippet' => 'Official Facebook page of Tarlac Agricultural University. Search inside the page for posts about research and development.',
                    'url' => 'https://www.facebook.com/tarlacagriculturaluniversity',
                ],
                [
                    'type' => 'web',
                    'source' => 'Facebook',
                    'title' => 'TAU IPSU (Facebook Page)',
                    'snippet' => 'TAU-related Facebook page that may contain announcements and research-related posts.',
                    'url' => 'https://www.facebook.com/TAUIPSU',
                ],
                [
                    'type' => 'web',
                    'source' => 'Facebook',
                    'title' => 'TAU OARS (Facebook Page)',
                    'snippet' => 'TAU OARS Facebook page. Useful for posts about academic and research programs.',
                    'url' => 'https://www.facebook.com/tau.oars',
                ],
            ];
        }

        $cache_set($cacheKey, $webResults);
    }
}

$slugMap = [
    'rkmc' => 'rkmc',
    'rrtc' => 'rrtc',
    'ccocrabl' => 'ccocrabl',
    'arec' => 'arec',
    'brtc' => 'brtc',
    'itso' => 'itso',
    'smart' => 'smart',
    'reo' => 'reo',
];

$guessSlug = function($text) use ($slugMap) {
    $t = strtolower(trim((string) $text));
    foreach ($slugMap as $needle => $slug) {
        if ($needle !== '' && strpos($t, $needle) !== false) {
            return $slug;
        }
    }
    return '';
};

$items = [];

foreach ($directLinks as $d) {
    $items[] = $d;
}

foreach ($localResults as $r) {
    $type = $r['type'] ?? '';
    $title = $r['title'] ?? '';
    $desc = $r['excerpt'] ?? ($r['description'] ?? '');
    $content = $r['content'] ?? '';
    $id = isset($r['id']) ? intval($r['id']) : 0;

    $url = '#';
    $label = '';
    if ($type === 'news') { $url = 'news-detail.php?id=' . $id; $label = 'News'; }
    if ($type === 'center') {
        $slug = $guessSlug($title);
        $url = 'center.php?c=' . ($slug !== '' ? $slug : 'rkmc');
        $label = 'Center';
    }
    if ($type === 'service') {
        $slug = $guessSlug($title);
        $url = 'service.php?s=' . ($slug !== '' ? $slug : 'rkmc');
        $label = 'Service';
    }

    $snippet = $desc !== '' ? $desc : truncate_text(strip_tags($content), 220);
    $modalBody = trim(strip_tags($content)) !== '' ? strip_tags($content) : strip_tags($snippet);

    $items[] = [
        'source' => 'Local',
        'label' => $label,
        'title' => $title,
        'snippet' => $snippet,
        'url' => $url,
        'modal_body' => $modalBody,
        'score' => (stripos((string) $title, $q) !== false ? 900 : 500),
    ];
}

foreach ($webResults as $wr) {
    $url = $wr['url'] ?? '';
    if (!is_string($url) || trim($url) === '') {
        continue;
    }
    $items[] = [
        'source' => $wr['source'] ?? 'Web',
        'label' => 'Web',
        'title' => $wr['title'] ?? 'TAU Result',
        'snippet' => $wr['snippet'] ?? '',
        'url' => $url,
        'modal_body' => ($wr['snippet'] ?? '') . "\n\nSource: " . $url,
        'score' => (stripos((string) ($wr['title'] ?? ''), $q) !== false ? 700 : 300),
    ];
}

usort($items, function($a, $b) {
    $sa = isset($a['score']) ? (int) $a['score'] : 0;
    $sb = isset($b['score']) ? (int) $b['score'] : 0;
    if ($sa === $sb) return 0;
    return ($sa > $sb) ? -1 : 1;
});

echo json_encode([
    'query' => $q,
    'items' => $items,
]);
