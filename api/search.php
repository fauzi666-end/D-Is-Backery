<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

header('Content-Type: application/json');

$q = trim((string)($_GET['q'] ?? ''));

if (strlen($q) < 2) {
    echo json_encode([]);
    exit;
}

try {
    // Split search terms
    $terms = array_filter(explode(' ', $q), function($t) {
        return strlen($t) > 1; // Ignore single chars
    });
    
    if (empty($terms)) {
        $terms = [$q];
    }

    // 1. Try STRICT search (AND) - all terms must appear
    $sql = "SELECT id, name, price, image_url FROM products WHERE is_active = 1";
    $clauses = [];
    $params = [];
    
    foreach ($terms as $i => $term) {
        $clauses[] = "(name LIKE :term{$i}_name OR description LIKE :term{$i}_desc)";
        $params[":term{$i}_name"] = "%$term%";
        $params[":term{$i}_desc"] = "%$term%";
    }
    
    if (!empty($clauses)) {
        $sql .= " AND " . implode(' AND ', $clauses);
    }
    
    $sql .= " LIMIT 10";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $results = $stmt->fetchAll();
    
    // 2. Fallback to FUZZY search (OR) - if strict search yields no results
    //    and we have multiple terms
    if (count($results) === 0 && count($terms) > 1) {
         $sql = "SELECT id, name, price, image_url FROM products WHERE is_active = 1";
         $clauses = [];
         $params = [];
         foreach ($terms as $i => $term) {
             $clauses[] = "(name LIKE :term{$i}_name OR description LIKE :term{$i}_desc)";
             $params[":term{$i}_name"] = "%$term%";
             $params[":term{$i}_desc"] = "%$term%";
         }
         $sql .= " AND (" . implode(' OR ', $clauses) . ")";
         $sql .= " LIMIT 10";
         
         $stmt = $pdo->prepare($sql);
         $stmt->execute($params);
         $results = $stmt->fetchAll();
    }
    
    // Format for frontend
    $data = array_map(function($p) {
        return [
            'id' => (int)$p['id'],
            'name' => (string)$p['name'],
            'price' => (int)$p['price'],
            'image' => !empty($p['image_url']) ? asset_url($p['image_url']) : null,
            'url' => base_url('/product.php?id=' . $p['id'])
        ];
    }, $results);
    
    echo json_encode($data);
} catch (Throwable $e) {
    // Log error if needed, but return generic error
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
}
