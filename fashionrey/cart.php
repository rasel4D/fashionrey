<?php 
require_once 'includes/init.php';
require_once 'config/database.php';
require_once 'includes/header.php';

$database = new Database();
$db = $database->getConnection();

// Get cart items if user is logged in
$cart_items = [];
$subtotal = 0;

if(isset($_SESSION['user_id'])) {
    // Check if cart table exists
    try {
        $query = "SELECT c.*, p.name, p.price, p.image_url 
                  FROM cart c 
                  JOIN products p ON c.product_id = p.product_id 
                  WHERE c.user_id = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$_SESSION['user_id']]);
        $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // If table doesn't exist, just show empty cart
        $cart_items = [];
    }
}
?>

<main class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Shopping Cart</h1>
            <a href="<?php echo BASE_URL; ?>/shop/men.php" 
               class="text-royal hover:text-royal-dark">
                <i class="fas fa-arrow-left mr-2"></i>Continue Shopping
            </a>
        </div>

        <?php if(empty($cart_items)): ?>
            <!-- Empty Cart State -->
            <div class="bg-white rounded-lg shadow-md p-8 text-center">
                <div class="text-gray-400 mb-4">
                    <i class="fas fa-shopping-cart text-6xl"></i>
                </div>
                <h2 class="text-2xl font-semibold text-gray-900 mb-4">Your cart is empty</h2>
                <p class="text-gray-600 mb-8">Looks like you haven't added any items to your cart yet.</p>
                <a href="<?php echo BASE_URL; ?>/shop/men.php" 
                   class="inline-block bg-royal text-white px-6 py-3 rounded-lg hover:bg-royal-dark transition-colors">
                    Start Shopping
                </a>
            </div>
        <?php else: ?>
            <!-- Cart Items -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
                        <div class="p-6">
                            <div class="flow-root">
                                <ul class="divide-y divide-gray-200">
                                    <?php foreach($cart_items as $item): 
                                        $subtotal += $item['price'] * $item['quantity'];
                                    ?>
                                        <li class="py-6 flex">
                                            <!-- Product Image -->
                                            <div class="flex-shrink-0 w-24 h-24 border border-gray-200 rounded-md overflow-hidden">
                                                <img src="<?php echo $item['image_url']; ?>" 
                                                     alt="<?php echo $item['name']; ?>"
                                                     class="w-full h-full object-cover">
                                            </div>

                                            <!-- Product Details -->
                                            <div class="ml-4 flex-1 flex flex-col">
                                                <div>
                                                    <div class="flex justify-between text-base font-medium text-gray-900">
                                                        <h3><?php echo $item['name']; ?></h3>
                                                        <p class="ml-4">$<?php echo number_format($item['price'], 2); ?></p>
                                                    </div>
                                                    <p class="mt-1 text-sm text-gray-500">
                                                        Size: <?php echo $item['size']; ?>
                                                    </p>
                                                </div>
                                                <div class="flex-1 flex items-end justify-between text-sm">
                                                    <!-- Quantity Selector -->
                                                    <div class="flex items-center space-x-2">
                                                        <label for="quantity" class="text-gray-500">Qty</label>
                                                        <select class="quantity-select border border-gray-300 rounded-md p-1"
                                                                data-cart-id="<?php echo $item['cart_id']; ?>">
                                                            <?php for($i = 1; $i <= 10; $i++): ?>
                                                                <option value="<?php echo $i; ?>" 
                                                                        <?php echo $i == $item['quantity'] ? 'selected' : ''; ?>>
                                                                    <?php echo $i; ?>
                                                                </option>
                                                            <?php endfor; ?>
                                                        </select>
                                                    </div>

                                                    <!-- Remove Button -->
                                                    <button type="button" 
                                                            class="font-medium text-royal hover:text-royal-dark remove-item"
                                                            data-cart-id="<?php echo $item['cart_id']; ?>">
                                                        <i class="fas fa-trash-alt mr-1"></i>Remove
                                                    </button>
                                                </div>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                        <h2 class="text-lg font-medium text-gray-900 mb-4">Order Summary</h2>
                        <div class="flow-root">
                            <div class="space-y-4">
                                <div class="flex justify-between">
                                    <span class="text-base text-gray-600">Subtotal</span>
                                    <span class="text-base font-medium text-gray-900">
                                        $<?php echo number_format($subtotal, 2); ?>
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-base text-gray-600">Shipping</span>
                                    <span class="text-base font-medium text-gray-900">Free</span>
                                </div>
                                <div class="border-t border-gray-200 pt-4 flex justify-between">
                                    <span class="text-lg font-medium text-gray-900">Total</span>
                                    <span class="text-lg font-medium text-gray-900">
                                        $<?php echo number_format($subtotal, 2); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-6">
                            <a href="checkout.php" 
                               class="w-full bg-royal text-white px-6 py-3 rounded-lg font-medium 
                                      hover:bg-royal-dark transition-colors text-center block">
                                Proceed to Checkout
                            </a>
                        </div>
                        <div class="mt-4 text-center">
                            <p class="text-sm text-gray-600">
                                <i class="fas fa-lock mr-1"></i>
                                Secure checkout powered by Stripe
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<!-- Cart Update Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update quantity
    document.querySelectorAll('.quantity-select').forEach(select => {
        select.addEventListener('change', function() {
            const cartId = this.dataset.cartId;
            const quantity = this.value;
            
            fetch('<?php echo BASE_URL; ?>/api/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'update',
                    cart_id: cartId,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    location.reload();
                }
            });
        });
    });

    // Remove item
    document.querySelectorAll('.remove-item').forEach(button => {
        button.addEventListener('click', function() {
            const cartId = this.dataset.cartId;
            
            fetch('<?php echo BASE_URL; ?>/api/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'remove',
                    cart_id: cartId
                })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    location.reload();
                }
            });
        });
    });
});
</script>

<?php require_once 'includes/footer.php'; ?> 