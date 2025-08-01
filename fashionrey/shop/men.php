<?php 
require_once '../includes/header.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Fetch men's products
$query = "SELECT * FROM products WHERE category_id = 1";
$stmt = $db->prepare($query);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main class="container mx-auto px-4 py-8">
    <!-- Category Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">Men's Collection</h1>
        <p class="text-gray-600">Discover our latest men's fashion collection</p>
    </div>

    <!-- Filters and Sort -->
    <div class="flex justify-between items-center mb-8">
        <div class="flex space-x-4">
            <select class="border rounded-lg px-4 py-2">
                <option>Filter by Size</option>
                <option>S</option>
                <option>M</option>
                <option>L</option>
                <option>XL</option>
            </select>
            <select class="border rounded-lg px-4 py-2">
                <option>Filter by Price</option>
                <option>Under $50</option>
                <option>$50 - $100</option>
                <option>Over $100</option>
            </select>
        </div>
        <select class="border rounded-lg px-4 py-2">
            <option>Sort by Latest</option>
            <option>Price: Low to High</option>
            <option>Price: High to Low</option>
        </select>
    </div>

    <!-- Products Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
        <?php foreach($products as $product): ?>
            <div class="product-card bg-white rounded-lg shadow-md overflow-hidden">
                <div class="relative group">
                    <div class="w-full h-64 bg-gray-200"></div>
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 
                                transition-opacity duration-300 flex items-center justify-center">
                        <button class="quick-view bg-white text-royal px-4 py-2 rounded-lg">
                            Quick View
                        </button>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-semibold mb-2"><?php echo $product['name']; ?></h3>
                    <p class="text-royal text-xl font-bold mb-4">
                        $<?php echo number_format($product['price'], 2); ?>
                    </p>
                    <button class="add-to-cart w-full bg-royal text-white py-2 rounded-lg
                                hover:bg-royal-dark transition duration-300">
                        Add to Cart
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Pagination -->
    <div class="flex justify-center mt-12">
        <nav class="inline-flex rounded-lg shadow">
            <a href="#" class="px-3 py-2 border border-gray-300 rounded-l-lg hover:bg-gray-50">Previous</a>
            <a href="#" class="px-3 py-2 border-t border-b border-gray-300 bg-royal text-white">1</a>
            <a href="#" class="px-3 py-2 border border-gray-300 hover:bg-gray-50">2</a>
            <a href="#" class="px-3 py-2 border border-gray-300 hover:bg-gray-50">3</a>
            <a href="#" class="px-3 py-2 border border-gray-300 rounded-r-lg hover:bg-gray-50">Next</a>
        </nav>
    </div>
</main>

<?php require_once '../includes/footer.php'; ?> 