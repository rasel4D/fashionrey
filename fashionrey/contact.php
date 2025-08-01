<?php require_once 'includes/header.php'; ?>

<main class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <h1 class="text-4xl font-bold text-gray-900 mb-8 text-center">Contact Us</h1>
        
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Contact Information -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h2 class="text-2xl font-semibold text-royal mb-6">Get in Touch</h2>
                
                <div class="space-y-4">
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt text-royal w-8"></i>
                        <span class="text-gray-600">123 Fashion Street, City, Country</span>
                    </div>
                    
                    <div class="flex items-center">
                        <i class="fas fa-phone text-royal w-8"></i>
                        <span class="text-gray-600">+1 234 567 890</span>
                    </div>
                    
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-royal w-8"></i>
                        <span class="text-gray-600">contact@fashionrey.com</span>
                    </div>
                    
                    <div class="flex items-center">
                        <i class="fas fa-clock text-royal w-8"></i>
                        <span class="text-gray-600">Mon - Fri: 9:00 AM - 6:00 PM</span>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="bg-white rounded-lg shadow-md p-8">
                <h2 class="text-2xl font-semibold text-royal mb-6">Send us a Message</h2>
                
                <form class="space-y-4">
                    <div>
                        <label class="block text-gray-700 mb-2" for="name">Name</label>
                        <input type="text" id="name" name="name" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-royal">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 mb-2" for="email">Email</label>
                        <input type="email" id="email" name="email" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-royal">
                    </div>
                    
                    <div>
                        <label class="block text-gray-700 mb-2" for="message">Message</label>
                        <textarea id="message" name="message" rows="4" 
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-royal"></textarea>
                    </div>
                    
                    <button type="submit" 
                            class="w-full bg-royal text-white py-2 px-4 rounded-lg hover:bg-royal-dark transition duration-300">
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php require_once 'includes/footer.php'; ?> 