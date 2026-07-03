<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

// Pastikan user login
protectRoute();
$user = getCurrentUser();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

$category = $_POST['category'] ?? '';
$amount = (float) ($_POST['amount'] ?? 0);
$description = trim($_POST['description'] ?? '');

// Validasi
if (!in_array($category, ['income', 'expense'])) {
    echo json_encode(['success' => false, 'message' => 'Kategori tidak valid']);
    exit();
}

if ($amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Nominal harus lebih dari 0']);
    exit();
}

try {
    $transaction_id = addTransaction($user['id'], $category, $amount, $description);
    
    echo json_encode([
        'success' => true,
        'message' => 'Transaksi berhasil ditambahkan',
        'data' => ['id' => $transaction_id]
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan: ' . $e->getMessage()]);
}
?>