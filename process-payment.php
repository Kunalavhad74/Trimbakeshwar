<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    if (empty($input['name']) || empty($input['amount']) || empty($input['category'])) {
        echo json_encode(['success' => false, 'error' => 'Please fill all required fields']);
        exit;
    }
    
    // Prepare payment data
    $payment_data = [
        'name' => trim($input['name']),
        'phone' => trim($input['phone'] ?? ''),
        'email' => trim($input['email'] ?? ''),
        'amount' => floatval($input['amount']),
        'category' => trim($input['category']),
        'purpose' => trim($input['purpose'] ?? ''),
        'anonymous' => isset($input['anonymous']) ? 1 : 0
    ];
    
    // Initiate Razorpay payment
    $result = initiateRazorpayPayment($conn, $payment_data);
    
    echo json_encode($result);
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
?>