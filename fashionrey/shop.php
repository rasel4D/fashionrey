<?php 
require_once 'includes/init.php';
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get category filter
$category = $_GET['category'] ?? 'all';
$sort = $_GET['sort'] ?? 'newest';

// Build query based on filters
$query = "SELECT p.*, c.name as category_name, 
          (SELECT image_url FROM product_images WHERE product_id = p.product_id AND is_primary = 1 LIMIT 1) as image_url 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.category_id 
          WHERE 1=1";

if ($category !== 'all') {
    $query .= " AND c.slug = ?";
}

// Add sorting
switch ($sort) {
    case 'price-low':
        $query .= " ORDER BY p.price ASC";
        break;
    case 'price-high':
        $query .= " ORDER BY p.price DESC";
        break;
    case 'newest':
    default:
        $query .= " ORDER BY p.created_at DESC";
}

$stmt = $db->prepare($query);
if ($category !== 'all') {
    $stmt->execute([$category]);
} else {
    $stmt->execute();
}
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all categories for filter
$cat_query = "SELECT * FROM categories WHERE parent_id IS NULL";
$cat_stmt = $db->prepare($cat_query);
$cat_stmt->execute();
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/header.php';
?>

<main class="container mx-auto px-4 py-12">
    <!-- Page Header -->
    <div class="bg-royal text-white py-16 mb-12">
        <div class="max-w-7xl mx-auto text-center">
            <h1 class="text-4xl font-bold mb-3">Shop Collection</h1>
            <p class="text-royal-100">Discover our latest fashion trends</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto">
        <!-- Filters and Sorting -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 space-y-4 md:space-y-0">
            <!-- Category Filter -->
            <div class="flex items-center space-x-4">
                <span class="text-gray-700">Filter by:</span>
                <select onchange="window.location.href='?category='+this.value+'&sort=<?php echo $sort; ?>'"
                        class="border border-gray-300 rounded-md px-4 py-2 focus:ring-royal focus:border-royal">
                    <option value="all" <?php echo $category === 'all' ? 'selected' : ''; ?>>All Categories</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?php echo $cat['slug']; ?>" 
                                <?php echo $category === $cat['slug'] ? 'selected' : ''; ?>>
                            <?php echo $cat['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Sort Options -->
            <div class="flex items-center space-x-4">
                <span class="text-gray-700">Sort by:</span>
                <select onchange="window.location.href='?category=<?php echo $category; ?>&sort='+this.value"
                        class="border border-gray-300 rounded-md px-4 py-2 focus:ring-royal focus:border-royal">
                    <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option>
                    <option value="price-low" <?php echo $sort === 'price-low' ? 'selected' : ''; ?>>Price: Low to High</option>
                    <option value="price-high" <?php echo $sort === 'price-high' ? 'selected' : ''; ?>>Price: High to Low</option>
                </select>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach($products as $product): ?>
                <div class="group">
                    <!-- Product Card -->
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <!-- Product Image -->
                        <div class="relative aspect-w-1 aspect-h-1">
                            <img src="<?php echo $product['image_url'] ?? 'assets/images/placeholder.jpg'; ?>" 
                                 alt="<?php echo htmlspecialchars($product['name']); ?>"
                                 class="w-full h-full object-cover object-center group-hover:opacity-75 transition-opacity">
                            <?php if($product['sale_price']): ?>
                                <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded-md text-sm">
                                    Sale
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Product Info -->
                        <div class="p-4">
                            <h3 class="text-sm font-medium text-gray-900">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </h3>
                            <p class="text-sm text-gray-500 mb-2">
                                <?php echo htmlspecialchars($product['category_name']); ?>
                            </p>
                            <div class="flex justify-between items-center">
                                <div>
                                    <?php if($product['sale_price']): ?>
                                        <span class="text-red-600 font-medium">
                                            $<?php echo number_format($product['sale_price'], 2); ?>
                                        </span>
                                        <span class="text-gray-500 line-through text-sm ml-2">
                                            $<?php echo number_format($product['price'], 2); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-gray-900 font-medium">
                                            $<?php echo number_format($product['price'], 2); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <button onclick="addToCart(<?php echo $product['product_id']; ?>)" 
                                        class="bg-royal text-white px-4 py-2 rounded-lg hover:bg-royal-dark 
                                               transition-colors text-sm">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if(empty($products)): ?>
            <div class="text-center py-12">
                <div class="text-gray-400 mb-4">
                    <i class="fas fa-box-open text-6xl"></i>
                </div>
                <h3 class="text-xl font-medium text-gray-900 mb-2">No Products Found</h3>
                <p class="text-gray-600">Try adjusting your filters or check back later.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
function addToCart(productId) {
    // Check if user is logged in
    <?php if(!isset($_SESSION['user_id'])): ?>
        window.location.href = 'login.php';
        return;
    <?php endif; ?>

    // Add to cart functionality
    fetch('<?php echo BASE_URL; ?>/api/add_to_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            product_id: productId,
            quantity: 1
        })
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // Update cart count in header
            document.querySelector('.cart-count').textContent = data.cart_count;
            alert('Product added to cart!');
        } else {
            alert(data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to add product to cart');
    });
}
</script>

<?php require_once 'includes/footer.php'; ?> 