<?php
require_once '../includes/init.php';
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents('php://input'), true);
$action = $data['action'] ?? '';

switch ($action) {
    case 'update':
        $cart_id = $data['cart_id'];
        $quantity = $data['quantity'];
        
        $query = "UPDATE cart SET quantity = ? WHERE cart_id = ? AND user_id = ?";
        $stmt = $db->prepare($query);
        $success = $stmt->execute([$quantity, $cart_id, $_SESSION['user_id']]);
        
        echo json_encode(['success' => $success]);
        break;

    case 'remove':
        $cart_id = $data['cart_id'];
        
        $query = "DELETE FROM cart WHERE cart_id = ? AND user_id = ?";
        $stmt = $db->prepare($query);
        $success = $stmt->execute([$cart_id, $_SESSION['user_id']]);
        
        echo json_encode(['success' => $success]);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
}
?> 