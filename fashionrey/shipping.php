<?php require_once 'includes/header.php'; ?>

<main class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-900 mb-8 text-center">Shipping Information</h1>
        
        <!-- Shipping Methods -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-2xl font-semibold text-royal mb-6">Delivery Options</h2>
            
            <div class="space-y-6">
                <div class="flex items-start space-x-4 p-4 border border-gray-100 rounded-lg hover:border-royal transition-colors">
                    <div class="text-royal">
                        <i class="fas fa-truck text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-lg mb-2">Standard Shipping</h3>
                        <p class="text-gray-600 mb-2">Delivery within 5-7 business days</p>
                        <p class="text-royal font-semibold">Free for orders over $100</p>
                        <p class="text-gray-500">$4.99 for orders under $100</p>
                    </div>
                </div>

                <div class="flex items-start space-x-4 p-4 border border-gray-100 rounded-lg hover:border-royal transition-colors">
                    <div class="text-royal">
                        <i class="fas fa-shipping-fast text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-lg mb-2">Express Shipping</h3>
                        <p class="text-gray-600 mb-2">Delivery within 2-3 business days</p>
                        <p class="text-royal font-semibold">$9.99 flat rate</p>
                    </div>
                </div>

                <div class="flex items-start space-x-4 p-4 border border-gray-100 rounded-lg hover:border-royal transition-colors">
                    <div class="text-royal">
                        <i class="fas fa-bolt text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-lg mb-2">Next Day Delivery</h3>
                        <p class="text-gray-600 mb-2">Order by 2 PM for next-day delivery</p>
                        <p class="text-royal font-semibold">$14.99 flat rate</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Shipping Policy -->
        <div class="bg-white rounded-lg shadow-md p-8 mb-8">
            <h2 class="text-2xl font-semibold text-royal mb-6">Shipping Policy</h2>
            
            <div class="space-y-4 text-gray-600">
                <p>
                    We ship to all 50 states in the US and select international destinations. Orders are 
                    processed and shipped Monday through Friday, excluding holidays.
                </p>
                
                <div class="pl-4 border-l-4 border-royal bg-gray-50 p-4">
                    <h3 class="font-semibold text-gray-900 mb-2">Order Processing Time</h3>
                    <p>Most orders are processed within 1-2 business days after payment confirmation.</p>
                </div>

                <p>
                    Once your order ships, you will receive a confirmation email with tracking 
                    information. You can track your order status at any time by logging into your account.
                </p>
            </div>
        </div>

        <!-- Shipping FAQs -->
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-semibold text-royal mb-6">Frequently Asked Questions</h2>
            
            <div class="space-y-6">
                <div class="border-b border-gray-100 pb-4">
                    <h3 class="font-semibold text-lg mb-2">Do you ship internationally?</h3>
                    <p class="text-gray-600">
                        Yes, we ship to select international destinations. International shipping rates 
                        and delivery times vary by location.
                    </p>
                </div>

                <div class="border-b border-gray-100 pb-4">
                    <h3 class="font-semibold text-lg mb-2">How can I track my order?</h3>
                    <p class="text-gray-600">
                        Once your order ships, you'll receive a tracking number via email. You can also 
                        track your order by logging into your account.
                    </p>
                </div>

                <div class="border-b border-gray-100 pb-4">
                    <h3 class="font-semibold text-lg mb-2">What if my order arrives damaged?</h3>
                    <p class="text-gray-600">
                        If your order arrives damaged, please contact our customer service team within 
                        48 hours of delivery. We'll arrange a replacement or refund.
                    </p>
                </div>

                <div class="pb-4">
                    <h3 class="font-semibold text-lg mb-2">Can I change my shipping address?</h3>
                    <p class="text-gray-600">
                        You can change your shipping address before your order ships. Contact our 
                        customer service team as soon as possible to request any changes.
                    </p>
                </div>
            </div>
        </div>

        <!-- Contact Support -->
        <div class="text-center mt-8">
            <p class="text-gray-600 mb-4">Still have questions about shipping?</p>
            <a href="<?php echo BASE_URL; ?>/contact.php" 
               class="inline-flex items-center text-royal hover:text-royal-dark">
                <span>Contact our support team</span>
                <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?> 