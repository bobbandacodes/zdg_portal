<?php
/**
 * API endpoint - Fetch all active companies
 */
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';

try {
    $pdo  = getDBConnection();
    $stmt = $pdo->query("SELECT id, name, slug, tagline, description, logo, website, email, phone, address FROM companies WHERE is_active = 1 ORDER BY sort_order ASC");
    $companies = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'data'    => $companies
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Failed to load companies.'
    ]);
}
