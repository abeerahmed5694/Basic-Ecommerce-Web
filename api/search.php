<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/helpers.php';

header('Content-Type: application/json');

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
if (strlen($q) < 1) { echo json_encode(array()); exit; }

$search = sanitize($conn, $q);

// Fetch all active printers for fuzzy matching in PHP
$sql = "SELECT id, name, brand, model_number, printer_type, condition_status, discounted_price, image_path 
        FROM printers WHERE status = 'active'";
$result = $conn->query($sql);

if (!$result) {
    echo json_encode(array());
    exit;
}

$allPrinters = array();
while ($row = $result->fetch_assoc()) {
    $allPrinters[] = $row;
}

// Fuzzy matching function
function fuzzyScore($query, $target) {
    $query = strtolower(trim($query));
    $target = strtolower(trim($target));
    
    // Exact match
    if ($target === $query) return 100;
    
    // Contains exact query
    if (strpos($target, $query) !== false) return 90;
    
    // Starts with query
    if (strpos($target, $query) === 0) return 95;
    
    // Split query into words
    $queryWords = preg_split('/[\s\-_,.]+/', $query);
    $queryWords = array_filter($queryWords, function($w) { return strlen($w) >= 1; });
    
    if (empty($queryWords)) return 0;
    
    $totalScore = 0;
    $matchedWords = 0;
    
    foreach ($queryWords as $word) {
        $bestWordScore = 0;
        
        // Direct substring match in target
        if (strpos($target, $word) !== false) {
            $bestWordScore = max($bestWordScore, 80);
        }
        
        // SOUNDEX comparison
        $wordSoundex = soundex($word);
        
        // Split target into words and compare each
        $targetWords = preg_split('/[\s\-_,.]+/', $target);
        foreach ($targetWords as $tw) {
            if (strlen($tw) < 1) continue;
            $twLower = strtolower($tw);
            
            // Exact word match
            if ($twLower === $word) {
                $bestWordScore = max($bestWordScore, 85);
                continue;
            }
            
            // Target word starts with query word
            if (strpos($twLower, $word) === 0) {
                $bestWordScore = max($bestWordScore, 75);
                continue;
            }
            
            // Query word starts with target word
            if (strpos($word, $twLower) === 0) {
                $bestWordScore = max($bestWordScore, 70);
                continue;
            }
            
            // Soundex match
            if (soundex($twLower) === $wordSoundex) {
                $bestWordScore = max($bestWordScore, 65);
                continue;
            }
            
            // Levenshtein distance
            $maxLen = max(strlen($word), strlen($twLower));
            if ($maxLen <= 0) continue;
            
            $dist = levenshtein($word, $twLower);
            $threshold = max(1, floor($maxLen * 0.45)); // Allow ~45% error
            
            if ($dist <= $threshold) {
                $score = (1 - ($dist / $maxLen)) * 60;
                $bestWordScore = max($bestWordScore, $score);
            }
            
            // Check initials/abbreviation (e.g. "ho" matching "HP")  
            if (strlen($word) >= 2 && strlen($word) <= 3 && strlen($twLower) >= 2) {
                $firstChars = substr($twLower, 0, strlen($word));
                $charDist = levenshtein($word, $firstChars);
                if ($charDist <= 1) {
                    $bestWordScore = max($bestWordScore, 55);
                }
            }
        }
        
        if ($bestWordScore > 0) {
            $matchedWords++;
        }
        $totalScore += $bestWordScore;
    }
    
    $wordCount = count($queryWords);
    if ($wordCount === 0) return 0;
    
    // Weight: average score * coverage ratio
    $avgScore = $totalScore / $wordCount;
    $coverage = $matchedWords / $wordCount;
    
    return $avgScore * $coverage;
}

// Score each printer
$scored = array();
foreach ($allPrinters as $printer) {
    // Build searchable text from multiple fields
    $searchableFields = array(
        $printer['name'],
        $printer['brand'],
        $printer['model_number'],
        $printer['printer_type'],
        $printer['condition_status']
    );
    
    $bestScore = 0;
    
    // Score against individual fields
    foreach ($searchableFields as $field) {
        if (empty($field)) continue;
        $fieldScore = fuzzyScore($search, $field);
        $bestScore = max($bestScore, $fieldScore);
    }
    
    // Also score against combined text
    $combined = implode(' ', array_filter($searchableFields));
    $combinedScore = fuzzyScore($search, $combined);
    $bestScore = max($bestScore, $combinedScore);
    
    if ($bestScore > 15) { // Minimum threshold
        $printer['_score'] = $bestScore;
        $scored[] = $printer;
    }
}

// Sort by score descending
usort($scored, function($a, $b) {
    return $b['_score'] - $a['_score'];
});

// Return top 12 results, remove internal score
$results = array();
foreach (array_slice($scored, 0, 12) as $p) {
    unset($p['_score']);
    $results[] = $p;
}

echo json_encode($results);
