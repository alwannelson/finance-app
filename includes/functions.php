<?php
require_once __DIR__ . '/../config/database.php';

function getDashboardData($user_id) {
    $db = Database::getInstance();
    
    $sql = "SELECT 
                COALESCE(SUM(CASE WHEN category = 'income' THEN amount ELSE 0 END), 0) AS total_income,
                COALESCE(SUM(CASE WHEN category = 'expense' THEN amount ELSE 0 END), 0) AS total_expense,
                COALESCE(SUM(CASE WHEN category = 'income' THEN amount ELSE -amount END), 0) AS balance
            FROM transactions 
            WHERE user_id = ?";
    
    return $db->fetchOne($sql, [$user_id]);
}

function getTransactions($user_id, $limit = 20) {
    $db = Database::getInstance();
    
    $sql = "SELECT 
                id,
                category,
                amount,
                description,
                DATE_FORMAT(transaction_date, '%d-%m-%Y %H:%i') AS formatted_date,
                transaction_date
            FROM transactions 
            WHERE user_id = ? 
            ORDER BY transaction_date DESC 
            LIMIT ?";
    
    return $db->fetchAll($sql, [$user_id, $limit]);
}

function getTransactionDetail($transaction_id, $user_id) {
    $db = Database::getInstance();
    
    $sql = "SELECT 
                id,
                category,
                amount,
                description,
                DATE_FORMAT(transaction_date, '%d %M %Y %H:%i') AS formatted_date,
                transaction_date
            FROM transactions 
            WHERE id = ? AND user_id = ?";
    
    return $db->fetchOne($sql, [$transaction_id, $user_id]);
}

function addTransaction($user_id, $category, $amount, $description = '') {
    $db = Database::getInstance();
    
    $data = [
        'user_id' => $user_id,
        'category' => $category,
        'amount' => $amount,
        'description' => $description,
        'transaction_date' => date('Y-m-d H:i:s')
    ];
    
    return $db->insert('transactions', $data);
}
?>