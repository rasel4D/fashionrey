<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

if(isset($_GET['search'])) {
    $search = '%' . $_GET['search'] . '%';
    $query = "SELECT * FROM products WHERE name LIKE :search OR description LIKE :search LIMIT 10";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':search', $search);
    $stmt->execute();
    
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
}
?> 