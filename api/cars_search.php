<?php
/**
 * JSON endpoint for live search.
 * GET params: make, model, year, min_price, max_price
 * Returns: {"ok":true,"count":N,"cars":[...]} or {"ok":false,"error":"..."}
 */
declare(strict_types=1);

require_once __DIR__ . '/../core/helpers.php';
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../app/models/Car.php';

header('Content-Type: application/json; charset=utf-8');

try {
    $filters = [
        'make'      => trim($_GET['make'] ?? ''),
        'model'     => trim($_GET['model'] ?? ''),
        'year'      => trim($_GET['year'] ?? ''),
        'min_price' => trim($_GET['min_price'] ?? ''),
        'max_price' => trim($_GET['max_price'] ?? ''),
    ];

    // Basic server-side validation
    if ($filters['year'] !== '' && (!ctype_digit($filters['year']) || (int)$filters['year'] < 1950)) {
        echo json_encode(['ok' => false, 'error' => 'Invalid year']);
        exit;
    }
    if ($filters['min_price'] !== '' && !is_numeric($filters['min_price'])) {
        echo json_encode(['ok' => false, 'error' => 'Invalid min price']);
        exit;
    }
    if ($filters['max_price'] !== '' && !is_numeric($filters['max_price'])) {
        echo json_encode(['ok' => false, 'error' => 'Invalid max price']);
        exit;
    }

    $cars = (new Car())->search($filters);

    // Escape outputs even in JSON responses (defense in depth)
    foreach ($cars as &$c) {
        $c['make']  = htmlspecialchars((string)$c['make'],  ENT_QUOTES, 'UTF-8');
        $c['model'] = htmlspecialchars((string)$c['model'], ENT_QUOTES, 'UTF-8');
        $c['image'] = htmlspecialchars(car_image((string)($c['image'] ?? '')), ENT_QUOTES, 'UTF-8');
    }
    unset($c);

    echo json_encode([
        'ok'    => true,
        'count' => count($cars),
        'cars'  => $cars,
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('cars_search.php: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Server error']);
}