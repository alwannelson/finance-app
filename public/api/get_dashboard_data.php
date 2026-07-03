<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

protectRoute();
$user = getCurrentUser();

$data = getDashboardData($user['id']);

echo json_encode([
    'success' => true,
    'balance' => (float) ($data['balance'] ?? 0),
    'total_income' => (float) ($data['total_income'] ?? 0),
    'total_expense' => (float) ($data['total_expense'] ?? 0)
]);
?>