<?php 
require_once __DIR__ . '/init.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FashionRey - Premium Fashion Brand</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        royal: {
                            light: '#6B8CFF',
                            DEFAULT: '#4169E1',
                            dark: '#1e3c8c',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <!-- Main Navigation -->
    <header class="fixed w-full bg-white shadow-md z-50">
        <nav class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between gap-8">
                <!-- Three Line Menu -->
                <div class="relative group">
                    <button class="flex flex-col justify-center h-10 w-10 space-y-2 hover:opacity-75 focus:outline-none">
                        <span class="block w-6 h-[2px] bg-royal"></span>
                        <span class="block w-6 h-[2px] bg-royal"></span>
                        <span class="block w-6 h-[2px] bg-royal"></span>
                    </button>
                    <div class="hidden group-hover:block absolute left-0 mt-1 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
                        <a href="<?php echo BASE_URL; ?>/about.php" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-info-circle w-5 text-royal"></i>
                            <span>About Us</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>/contact.php" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-envelope w-5 text-royal"></i>
                            <span>Contact</span>
                        </a>
                        <a href="<?php echo BASE_URL; ?>/shipping.php" class="flex items-center px-4 py-2 text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-truck w-5 text-royal"></i>
                            <span>Shipping Info</span>
                        </a>
                    </div>
                </div>

                <div class="text-2xl font-bold text-royal flex-shrink-0">
                    <a href="<?php echo BASE_URL; ?>/index.php">FashionRey</a>
                </div>

                <div class="hidden md:flex flex-1 max-w-xl">
                    <div class="relative w-full">
                        <input type="text" 
                               id="searchInput" 
                               placeholder="Search for products..." 
                               class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-lg 
                                      focus:outline-none focus:ring-1 focus:ring-royal focus:border-royal">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                    </div>
                </div>

                <div class="hidden md:flex space-x-6">
                    <a href="<?php echo BASE_URL; ?>/shop/men.php" class="text-gray-600 hover:text-royal">Men</a>
                    <a href="<?php echo BASE_URL; ?>/shop/women.php" class="text-gray-600 hover:text-royal">Women</a>
                    <a href="<?php echo BASE_URL; ?>/shop/kids.php" class="text-gray-600 hover:text-royal">Kids</a>
                    <a href="<?php echo BASE_URL; ?>/shop/accessories.php" class="text-gray-600 hover:text-royal">Accessories</a>
                </div>

                <div class="flex items-center space-x-4">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <a href="<?php echo BASE_URL; ?>/account.php" class="text-gray-600 hover:text-royal">
                            <i class="fas fa-user"></i>
                        </a>
                        <a href="<?php echo BASE_URL; ?>/cart.php" class="relative text-gray-600 hover:text-royal">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count absolute -top-2 -right-2 bg-royal text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">0</span>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>/login.php" class="text-gray-700 hover:text-royal transition duration-300">
                            <span class="hidden md:inline mr-2">Login</span>
                            <i class="fas fa-sign-in-alt"></i>
                        </a>
                        <a href="<?php echo BASE_URL; ?>/register.php" 
                           class="bg-royal text-white px-6 py-2 rounded-full hover:bg-royal-dark 
                                  transition duration-300 transform hover:scale-105">
                            Register
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>
    <div class="pt-20"><!-- Spacer for fixed header --></div>

    <!-- Mobile Menu (Hidden by default) -->
    <div class="lg:hidden hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50" id="mobileMenu">
        <div class="bg-white w-64 h-full transform transition-transform duration-300">
            <div class="p-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <span class="text-xl font-bold text-royal">Menu</span>
                    <button class="text-gray-700 hover:text-royal" onclick="closeMobileMenu()">
                        <i class="fas fa-times text-2xl"></i>
                    </button>
                </div>
            </div>
            <div class="p-4 space-y-4">
                <a href="<?php echo BASE_URL; ?>/shop/men.php" class="block text-gray-700 hover:text-royal py-2">Men</a>
                <a href="<?php echo BASE_URL; ?>/shop/women.php" class="block text-gray-700 hover:text-royal py-2">Women</a>
                <a href="<?php echo BASE_URL; ?>/shop/kids.php" class="block text-gray-700 hover:text-royal py-2">Kids</a>
                <a href="<?php echo BASE_URL; ?>/shop/accessories.php" class="block text-gray-700 hover:text-royal py-2">Accessories</a>
                <a href="<?php echo BASE_URL; ?>/shop/sale.php" class="block text-red-600 hover:text-red-700 py-2">Sale</a>
            </div>
        </div>
    </div>

    <script>
        // Mobile menu functionality
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
            const menuContent = menu.querySelector('div');
            menuContent.classList.toggle('translate-x-0');
            menuContent.classList.toggle('-translate-x-full');
        }

        function closeMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            const menuContent = menu.querySelector('div');
            menuContent.classList.add('-translate-x-full');
            setTimeout(() => {
                menu.classList.add('hidden');
            }, 300);
        }
    </script>
</body>
</html> 