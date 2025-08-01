document.addEventListener('DOMContentLoaded', function() {
    // Cart functionality
    const cartButtons = document.querySelectorAll('.add-to-cart');
    const cartCount = document.querySelector('.cart-count');
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    cartButtons.forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.closest('.product-card').dataset.productId;
            addToCart(productId);
        });
    });

    function addToCart(productId) {
        fetch('/api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                product_id: productId,
                action: 'add'
            })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                updateCartCount(data.cart_count);
                showNotification('Product added to cart!');
            }
        })
        .catch(error => console.error('Error:', error));
    }

    // Search functionality with dropdown results
    const searchInput = document.getElementById('searchInput');
    let searchTimeout;

    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            searchProducts(this.value);
        }, 300);
    });

    function searchProducts(query) {
        if(query.length < 2) {
            clearSearchResults();
            return;
        }

        fetch(`/api/products.php?search=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                displaySearchResults(data);
            })
            .catch(error => console.error('Error:', error));
    }

    function displaySearchResults(products) {
        let resultsContainer = document.querySelector('.search-results');
        if (!resultsContainer) {
            resultsContainer = document.createElement('div');
            resultsContainer.className = 'search-results absolute top-full left-0 right-0 bg-white mt-1 rounded-lg shadow-lg overflow-hidden';
            searchInput.parentElement.appendChild(resultsContainer);
        }

        if (products.length === 0) {
            resultsContainer.innerHTML = '<div class="p-4 text-gray-500">No products found</div>';
            return;
        }

        resultsContainer.innerHTML = products.map(product => `
            <a href="/product/${product.slug}" class="block p-4 hover:bg-gray-50 border-b border-gray-100">
                <div class="font-semibold text-gray-900">${product.name}</div>
                <div class="text-royal">$${product.price}</div>
            </a>
        `).join('');
    }

    function clearSearchResults() {
        const resultsContainer = document.querySelector('.search-results');
        if (resultsContainer) {
            resultsContainer.remove();
        }
    }

    // Close search results when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.search-results') && !e.target.closest('#searchInput')) {
            clearSearchResults();
        }
    });

    function updateCartCount(count) {
        cartCount.textContent = count;
    }
}); 