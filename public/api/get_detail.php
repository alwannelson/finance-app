<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');

protectRoute();
$user = getCurrentUser();

$transaction_id = (int) ($_GET['id'] ?? 0);

if ($transaction_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID transaksi tidak valid']);
    exit();
}

$transaction = getTransactionDetail($transaction_id, $user['id']);

if (!$transaction) {
    echo json_encode(['success' => false, 'message' => 'Transaksi tidak ditemukan']);
    exit();
}

echo json_encode([
    'success' => true,
    'data' => $transaction
]);
?>