<?php 
require_once 'includes/header.php';
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Fetch featured products
$query = "SELECT * FROM products LIMIT 8";
$stmt = $db->prepare($query);
$stmt->execute();
$featured_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main>
    <!-- Hero Section -->
    <section class="relative text-white py-32">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="assets/images/img1.jpg" 
                 alt="Fashion Background" 
                 class="w-full h-full object-cover">
            <!-- Overlay with royal blue gradient -->
            <div class="absolute inset-0 bg-gradient-to-r from-royal/90 to-royal-dark/80"></div>
        </div>
        <div class="container mx-auto px-4 text-center relative z-10">
            <h1 class="text-5xl font-bold mb-4">Elevate Your Style</h1>
            <p class="text-xl mb-8">Discover the latest fashion trends</p>
            <button onclick="location.href='shop.php'" 
                    class="bg-white text-royal px-8 py-3 rounded-lg font-semibold 
                           hover:bg-gray-100 transition duration-300 transform hover:scale-105">
                Shop Now
            </button>
        </div>
    </section>

    <!-- Shop by Category Section -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900">Shop by Category</h2>
                    <p class="mt-2 text-gray-600">Explore our collections</p>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <!-- Men Category -->
                    <a href="shop.php?category=men" class="group">
                        <div class="relative rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                            <div class="aspect-w-1 aspect-h-1">
                                <img src="assets/images/categories/men.jpg" 
                                     alt="Men's Fashion" 
                                     class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-30 transition-all">
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-center">
                                            <h3 class="text-white text-xl font-bold">Men</h3>
                                            <p class="text-white text-sm mt-1">Shop Now</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>

                    <!-- Women Category -->
                    <a href="shop.php?category=women" class="group">
                        <div class="relative rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                            <div class="aspect-w-1 aspect-h-1">
                                <img src="assets/images/categories/women.jpg" 
                                     alt="Women's Fashion" 
                                     class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-30 transition-all">
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-center">
                                            <h3 class="text-white text-xl font-bold">Women</h3>
                                            <p class="text-white text-sm mt-1">Shop Now</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>

                    <!-- Kids Category -->
                    <a href="shop.php?category=kids" class="group">
                        <div class="relative rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                            <div class="aspect-w-1 aspect-h-1">
                                <img src="assets/images/categories/kids.jpg" 
                                     alt="Kids' Fashion" 
                                     class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-30 transition-all">
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-center">
                                            <h3 class="text-white text-xl font-bold">Kids</h3>
                                            <p class="text-white text-sm mt-1">Shop Now</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>

                    <!-- Accessories Category -->
                    <a href="shop.php?category=accessories" class="group">
                        <div class="relative rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                            <div class="aspect-w-1 aspect-h-1">
                                <img src="assets/images/categories/accessories.jpg" 
                                     alt="Accessories" 
                                     class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black bg-opacity-40 group-hover:bg-opacity-30 transition-all">
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-center">
                                            <h3 class="text-white text-xl font-bold">Accessories</h3>
                                            <p class="text-white text-sm mt-1">Shop Now</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Collections -->
    <section class="container mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold mb-12 text-center">New Arrivals</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach($featured_products as $product): ?>
                <div class="product-card bg-white rounded-lg shadow-md overflow-hidden" 
                     data-product-id="<?php echo $product['product_id']; ?>">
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
        <!-- See More Products Button -->
        <div class="text-center mt-12">
            <a href="shop.php" 
               class="inline-block bg-royal text-white px-8 py-3 rounded-lg font-semibold 
                      hover:bg-royal-dark transition-all duration-300 transform hover:scale-105">
                See More Products
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="bg-gray-100 py-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <i class="fas fa-shipping-fast text-4xl text-royal mb-4"></i>
                        <h3 class="text-xl font-bold mb-2">Free Shipping</h3>
                        <p class="text-gray-600">On orders over $100</p>
                    </div>
                </div>
                <div class="text-center">
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <i class="fas fa-undo text-4xl text-royal mb-4"></i>
                        <h3 class="text-xl font-bold mb-2">Easy Returns</h3>
                        <p class="text-gray-600">30-day return policy</p>
                    </div>
                </div>
                <div class="text-center">
                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <i class="fas fa-headset text-4xl text-royal mb-4"></i>
                        <h3 class="text-xl font-bold mb-2">24/7 Support</h3>
                        <p class="text-gray-600">Always here to help</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="bg-royal text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Stay Updated</h2>
            <p class="mb-8">Subscribe to our newsletter for exclusive offers and updates</p>
            <form class="max-w-lg mx-auto flex gap-4">
                <input type="email" 
                       placeholder="Enter your email" 
                       class="flex-1 px-4 py-3 rounded-lg focus:outline-none text-gray-900">
                <button type="submit" 
                        class="bg-white text-royal px-8 py-3 rounded-lg font-semibold 
                               hover:bg-gray-100 transition duration-300">
                    Subscribe
                </button>
            </form>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?> 