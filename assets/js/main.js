// Global JavaScript Functions for LEMS

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initializeSearch();
    initializeFilters();
    loadProducts();
});

// Search Functionality
function initializeSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    
    if (searchInput && searchBtn) {
        searchBtn.addEventListener('click', performSearch);
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                performSearch();
            }
        });
    }
}

function performSearch() {
    const searchInput = document.getElementById('searchInput');
    const searchTerm = searchInput.value.trim();
    
    if (searchTerm.length > 0) {
        window.location.href = `products.php?search=${encodeURIComponent(searchTerm)}`;
    }
}

// Filter Functionality
function initializeFilters() {
    const categoryFilter = document.getElementById('categoryFilter');
    const subjectFilter = document.getElementById('subjectFilter');
    const sortFilter = document.getElementById('sortFilter');
    const minPrice = document.getElementById('minPrice');
    const maxPrice = document.getElementById('maxPrice');
    
    if (categoryFilter) {
        categoryFilter.addEventListener('change', applyFilters);
    }
    if (subjectFilter) {
        subjectFilter.addEventListener('change', applyFilters);
    }
    if (sortFilter) {
        sortFilter.addEventListener('change', applyFilters);
    }
    if (minPrice) {
        minPrice.addEventListener('change', applyFilters);
    }
    if (maxPrice) {
        maxPrice.addEventListener('change', applyFilters);
    }
}

function applyFilters() {
    const category = document.getElementById('categoryFilter')?.value || '';
    const subject = document.getElementById('subjectFilter')?.value || '';
    const sort = document.getElementById('sortFilter')?.value || '';
    const minPrice = document.getElementById('minPrice')?.value || '';
    const maxPrice = document.getElementById('maxPrice')?.value || '';
    
    const params = new URLSearchParams();
    if (category) params.append('category', category);
    if (subject) params.append('subject', subject);
    if (sort) params.append('sort', sort);
    if (minPrice) params.append('min_price', minPrice);
    if (maxPrice) params.append('max_price', maxPrice);
    
    window.location.href = `products.php?${params.toString()}`;
}

// Load Products with AJAX
function loadProducts(page = 1) {
    const productsGrid = document.getElementById('productsGrid');
    
    if (!productsGrid) return;
    
    // Show loading
    productsGrid.innerHTML = '<div class="loading"><div class="spinner"></div><p>Loading products...</p></div>';
    
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.append('page', page);
    urlParams.append('ajax', '1');
    
    fetch(`api/get_products.php?${urlParams.toString()}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayProducts(data.products);
            } else {
                productsGrid.innerHTML = '<div class="no-products"><p>No products found</p></div>';
            }
        })
        .catch(error => {
            console.error('Error loading products:', error);
            productsGrid.innerHTML = '<div class="error"><p>Error loading products</p></div>';
        });
}

// Display Products
function displayProducts(products) {
    const productsGrid = document.getElementById('productsGrid');
    
    if (products.length === 0) {
        productsGrid.innerHTML = '<div class="no-products"><p>No products found</p></div>';
        return;
    }
    
    let html = '';
    products.forEach(product => {
        html += createProductCard(product);
    });
    
    productsGrid.innerHTML = html;
}

// Create Product Card HTML
function createProductCard(product) {
    const badge = product.is_trending ? '<span class="product-badge trending">🔥 Trending</span>' : 
                  product.is_featured ? '<span class="product-badge">⭐ Featured</span>' : '';
    
    const rating = generateStars(product.average_rating || 0);
    const specs = product.processor ? `${product.processor} | ${product.ram} RAM` : '';
    
    return `
        <div class="product-card fade-in-up">
            ${badge}
            <img src="${product.primary_image || 'assets/images/placeholder.jpg'}" 
                 alt="${product.product_name}" 
                 class="product-image"
                 onerror="this.src='assets/images/placeholder.jpg'">
            <div class="product-info">
                <div class="product-category">${product.category_name || ''}</div>
                <h3 class="product-title">${product.product_name}</h3>
                ${specs ? `<div class="product-specs">${specs}</div>` : ''}
                <div class="product-rating">
                    <div class="stars">${rating}</div>
                    <span class="rating-count">(${product.total_reviews || 0})</span>
                </div>
                <div class="product-footer">
                    <div class="product-price">₹${formatPrice(product.final_price || product.price)}</div>
                    <div class="product-actions">
                        <button class="icon-btn" onclick="addToWishlist(${product.product_id})" title="Add to Wishlist">
                            ❤️
                        </button>
                        <button class="icon-btn" onclick="addToComparison(${product.product_id})" title="Add to Compare">
                            ⚖️
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Generate Star Rating
function generateStars(rating) {
    const fullStars = Math.floor(rating);
    const hasHalfStar = rating % 1 >= 0.5;
    let stars = '';
    
    for (let i = 0; i < 5; i++) {
        if (i < fullStars) {
            stars += '⭐';
        } else if (i === fullStars && hasHalfStar) {
            stars += '⭐';
        } else {
            stars += '☆';
        }
    }
    
    return stars;
}

// Format Price
function formatPrice(price) {
    return parseFloat(price).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

// Add to Wishlist
function addToWishlist(productId) {
    fetch('api/add_to_wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ product_id: productId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Added to wishlist!', 'success');
        } else {
            showNotification(data.message || 'Please login first', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred', 'error');
    });
}

// Add to Comparison
function addToComparison(productId) {
    let comparison = JSON.parse(localStorage.getItem('comparison') || '[]');
    
    if (comparison.length >= 4) {
        showNotification('You can compare maximum 4 products', 'warning');
        return;
    }
    
    if (comparison.includes(productId)) {
        showNotification('Product already in comparison', 'warning');
        return;
    }
    
    comparison.push(productId);
    localStorage.setItem('comparison', JSON.stringify(comparison));
    updateComparisonCount();
    showNotification('Added to comparison!', 'success');
}

// Update Comparison Count
function updateComparisonCount() {
    const comparison = JSON.parse(localStorage.getItem('comparison') || '[]');
    const countElement = document.getElementById('comparisonCount');
    if (countElement) {
        countElement.textContent = comparison.length;
        countElement.style.display = comparison.length > 0 ? 'inline' : 'none';
    }
}

// View Product Details - Disabled
function viewProduct(productId) {
    // Product details page navigation removed
    showNotification('Product details view is disabled', 'info');
}

// Show Notification
function showNotification(message, type = 'info') {
    // Remove existing notification
    const existing = document.querySelector('.notification');
    if (existing) {
        existing.remove();
    }
    
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 25px;
        background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : type === 'warning' ? '#f59e0b' : '#3b82f6'};
        color: white;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        z-index: 10000;
        animation: slideIn 0.3s ease-out;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Add animation styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Category Filter
function filterByCategory(categoryId) {
    window.location.href = `products.php?category=${categoryId}`;
}

// Subject Filter
function filterBySubject(subject) {
    window.location.href = `products.php?subject=${encodeURIComponent(subject)}`;
}

// Initialize comparison count on load
updateComparisonCount();
