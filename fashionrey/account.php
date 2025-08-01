<?php
require_once 'includes/init.php';

// Redirect if not logged in
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

// Fetch user data
$query = "SELECT * FROM users WHERE user_id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch recent orders
$order_query = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT 5";
$order_stmt = $db->prepare($order_query);
$order_stmt->execute([$_SESSION['user_id']]);
$recent_orders = $order_stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/header.php';

$success_message = '';
$error_message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    // Validate inputs
    if (empty($first_name) || empty($last_name) || empty($email)) {
        $error_message = "Please fill in all required fields.";
    } else {
        try {
            // Check if email already exists (excluding current user)
            $check_email = "SELECT user_id FROM users WHERE email = ? AND user_id != ?";
            $check_stmt = $db->prepare($check_email);
            $check_stmt->execute([$email, $_SESSION['user_id']]);
            
            if ($check_stmt->rowCount() > 0) {
                $error_message = "Email already exists.";
            } else {
                // Update user information
                $update_query = "UPDATE users SET 
                                first_name = ?, 
                                last_name = ?, 
                                email = ?, 
                                phone = ? 
                                WHERE user_id = ?";
                
                $update_stmt = $db->prepare($update_query);
                if ($update_stmt->execute([$first_name, $last_name, $email, $phone, $_SESSION['user_id']])) {
                    $success_message = "Profile updated successfully!";
                    // Refresh user data
                    $stmt->execute([$_SESSION['user_id']]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                } else {
                    $error_message = "Failed to update profile.";
                }
            }
        } catch (PDOException $e) {
            $error_message = "An error occurred. Please try again.";
        }
    }
}
?>

<main class="container mx-auto px-4 py-12">
    <div class="max-w-6xl mx-auto">
        <!-- Profile Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex items-center space-x-4">
                <div class="w-20 h-20 bg-royal text-white rounded-full flex items-center justify-center text-2xl font-bold">
                    <?php echo strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)); ?>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                    </h1>
                    <p class="text-gray-600"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Account Navigation -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <nav class="divide-y divide-gray-200">
                        <a href="#profile" class="block px-6 py-4 text-royal hover:bg-gray-50">
                            <i class="fas fa-user-circle mr-2"></i>Profile Information
                        </a>
                        <a href="#orders" class="block px-6 py-4 text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-shopping-bag mr-2"></i>Order History
                        </a>
                        <a href="#addresses" class="block px-6 py-4 text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-map-marker-alt mr-2"></i>Addresses
                        </a>
                        <a href="#wishlist" class="block px-6 py-4 text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-heart mr-2"></i>Wishlist
                        </a>
                        <a href="logout.php" class="block px-6 py-4 text-red-600 hover:bg-gray-50">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="md:col-span-2 space-y-8">
                <!-- Profile Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Profile Information</h2>

                    <?php if ($success_message): ?>
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
                            <p><?php echo $success_message; ?></p>
                        </div>
                    <?php endif; ?>

                    <?php if ($error_message): ?>
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6">
                            <p><?php echo $error_message; ?></p>
                        </div>
                    <?php endif; ?>

                    <form class="space-y-6" method="POST" action="account.php">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                                <input type="text" 
                                       name="first_name"
                                       value="<?php echo htmlspecialchars($user['first_name']); ?>" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-royal focus:border-royal">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                                <input type="text" 
                                       name="last_name"
                                       value="<?php echo htmlspecialchars($user['last_name']); ?>" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-royal focus:border-royal">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" 
                                   name="email"
                                   value="<?php echo htmlspecialchars($user['email']); ?>" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-royal focus:border-royal">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                            <input type="tel" 
                                   name="phone"
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-royal focus:border-royal">
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" 
                                    class="bg-royal text-white px-6 py-2 rounded-lg hover:bg-royal-dark transition-colors">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Recent Orders -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Recent Orders</h2>
                    <?php if(empty($recent_orders)): ?>
                        <p class="text-gray-600 text-center py-4">No orders found</p>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach($recent_orders as $order): ?>
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="font-medium">Order #<?php echo $order['order_id']; ?></span>
                                        <span class="text-sm text-gray-600">
                                            <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">
                                            Status: <span class="text-royal"><?php echo ucfirst($order['status']); ?></span>
                                        </span>
                                        <span class="font-medium">
                                            $<?php echo number_format($order['total_amount'], 2); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?> 