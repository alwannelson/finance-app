<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

protectRoute();
$user = getCurrentUser();

$limit = (int) ($_GET['limit'] ?? 20);
$transactions = getTransactions($user['id'], $limit);

echo json_encode([
    'success' => true,
    'data' => $transactions
]);
?>