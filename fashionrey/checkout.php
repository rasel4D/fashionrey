<?php 
session_start();
require_once 'config/config.php';

// Redirect if cart is empty or user is not logged in
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'includes/header.php';
?>

<main class="container mx-auto px-4 py-12">
    <div class="max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Checkout Form -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Shipping Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Shipping Information</h2>
                    <form class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    First Name
                                </label>
                                <input type="text" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-royal focus:border-royal">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Last Name
                                </label>
                                <input type="text" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-royal focus:border-royal">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Street Address
                            </label>
                            <input type="text" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-royal focus:border-royal">
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    City
                                </label>
                                <input type="text" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-royal focus:border-royal">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    State
                                </label>
                                <input type="text" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-royal focus:border-royal">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    ZIP Code
                                </label>
                                <input type="text" 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-royal focus:border-royal">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Phone Number
                            </label>
                            <input type="tel" 
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-royal focus:border-royal">
                        </div>
                    </form>
                </div>

                <!-- Shipping Method -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Shipping Method</h2>
                    <div class="space-y-4">
                        <label class="flex items-center p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-royal">
                            <input type="radio" name="shipping" class="text-royal" checked>
                            <span class="ml-4">
                                <span class="block font-medium">Standard Shipping</span>
                                <span class="block text-sm text-gray-500">5-7 business days</span>
                                <span class="block text-sm font-medium text-royal">Free</span>
                            </span>
                        </label>

                        <label class="flex items-center p-4 border border-gray-200 rounded-lg cursor-pointer hover:border-royal">
                            <input type="radio" name="shipping" class="text-royal">
                            <span class="ml-4">
                                <span class="block font-medium">Express Shipping</span>
                                <span class="block text-sm text-gray-500">2-3 business days</span>
                                <span class="block text-sm font-medium text-royal">$9.99</span>
                            </span>
                        </label>
                    </div>
                </div>

                <!-- Payment Information -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Payment Information</h2>
                    <form class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Card Number
                            </label>
                            <input type="text" 
                                   placeholder="**** **** **** ****"
                                   class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-royal focus:border-royal">
                        </div>

                        <div class="grid grid-cols-3 gap-4">
                            <div class="col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Expiration Date
                                </label>
                                <input type="text" 
                                       placeholder="MM/YY"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-royal focus:border-royal">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    CVV
                                </label>
                                <input type="text" 
                                       placeholder="***"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-royal focus:border-royal">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                    <h2 class="text-xl font-semibold text-gray-900 mb-6">Order Summary</h2>
                    
                    <div class="space-y-4 mb-6">
                        <!-- Sample Order Items -->
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-gray-200 rounded-lg"></div>
                            <div class="flex-1">
                                <h3 class="text-sm font-medium">Product Name</h3>
                                <p class="text-sm text-gray-500">Size: M | Qty: 1</p>
                            </div>
                            <div class="text-sm font-medium">$99.99</div>
                        </div>
                        <!-- Add more items as needed -->
                    </div>

                    <div class="border-t border-gray-200 pt-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium">$99.99</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Shipping</span>
                            <span class="font-medium">Free</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Tax</span>
                            <span class="font-medium">$8.00</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold pt-2 border-t border-gray-200">
                            <span>Total</span>
                            <span>$107.99</span>
                        </div>
                    </div>

                    <button class="w-full mt-6 bg-royal text-white py-3 rounded-lg font-medium
                                 hover:bg-royal-dark transition-colors duration-300">
                        Place Order
                    </button>

                    <p class="text-sm text-gray-500 mt-4 text-center">
                        By placing your order, you agree to our 
                        <a href="#" class="text-royal hover:underline">Terms & Conditions</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?> 