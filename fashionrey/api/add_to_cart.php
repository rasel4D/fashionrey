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

if (!isset($data['product_id']) || !isset($data['size'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

try {
    // Check if item already exists in cart
    $check_query = "SELECT cart_id, quantity FROM cart 
                    WHERE user_id = ? AND product_id = ? AND size = ?";
    $check_stmt = $db->prepare($check_query);
    $check_stmt->execute([$_SESSION['user_id'], $data['product_id'], $data['size']]);
    $existing_item = $check_stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing_item) {
        // Update quantity if item exists
        $query = "UPDATE cart SET quantity = quantity + 1 
                  WHERE cart_id = ?";
        $stmt = $db->prepare($query);
        $success = $stmt->execute([$existing_item['cart_id']]);
    } else {
        // Add new item if it doesn't exist
        $query = "INSERT INTO cart (user_id, product_id, size, quantity) 
                  VALUES (?, ?, ?, 1)";
        $stmt = $db->prepare($query);
        $success = $stmt->execute([
            $_SESSION['user_id'],
            $data['product_id'],
            $data['size']
        ]);
    }

    // Get updated cart count
    $count_query = "SELECT SUM(quantity) as count FROM cart WHERE user_id = ?";
    $count_stmt = $db->prepare($count_query);
    $count_stmt->execute([$_SESSION['user_id']]);
    $count = $count_stmt->fetch(PDO::FETCH_ASSOC)['count'] ?? 0;

    echo json_encode([
        'success' => $success,
        'cart_count' => (int)$count,
        'message' => 'Item added to cart successfully'
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error occurred'
    ]);
}
?> 