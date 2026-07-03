<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

protectRoute();
$user = getCurrentUser();

$limit = (int) ($_GET['limit'] ?? 20);
$transactions = getTransactions($user['id'], $limit);

echo json_encode([
    'success' => true,
    'data' => $transactions
]);
?>