// Product Comparison Functionality

// Load comparison products on page load
document.addEventListener('DOMContentLoaded', function() {
    loadComparisonProducts();
});

function loadComparisonProducts() {
    const comparison = JSON.parse(localStorage.getItem('comparison') || '[]');
    
    if (comparison.length === 0) {
        // Already showing empty state in HTML
        return;
    }
    
    // Fetch product details
    fetch('api/get_products.php?ids=' + comparison.join(','))
        .then(response => response.json())
        .then(data => {
            if (data.success && data.products.length > 0) {
                displayComparisonTable(data.products);
            }
        })
        .catch(error => {
            console.error('Error loading comparison products:', error);
        });
}

function displayComparisonTable(products) {
    const content = document.getElementById('comparisonContent');
    
    let html = `
        <div class="comparison-table-wrapper">
            <table class="comparison-table">
                <thead>
                    <tr>
                        <th style="min-width: 200px;">Specification</th>
                        ${products.map(p => `<th class="comparison-product-cell">${p.product_name}</th>`).join('')}
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="spec-label">Product Image</td>
                        ${products.map(p => `
                            <td class="comparison-product-cell">
                                <img src="${p.primary_image || 'assets/images/placeholder.jpg'}" 
                                     alt="${p.product_name}" 
                                     class="comparison-product-image"
                                     onerror="this.src='assets/images/placeholder.jpg'">
                            </td>
                        `).join('')}
                    </tr>
                    <tr>
                        <td class="spec-label">Price</td>
                        ${products.map(p => `
                            <td class="comparison-product-cell">
                                <div class="comparison-product-price">₹${formatPrice(p.final_price || p.price)}</div>
                            </td>
                        `).join('')}
                    </tr>
                    <tr>
                        <td class="spec-label">Brand</td>
                        ${products.map(p => `<td class="comparison-product-cell spec-value">${p.brand || 'N/A'}</td>`).join('')}
                    </tr>
                    <tr>
                        <td class="spec-label">Model Number</td>
                        ${products.map(p => `<td class="comparison-product-cell spec-value">${p.model_number || 'N/A'}</td>`).join('')}
                    </tr>
                    <tr>
                        <td class="spec-label">Category</td>
                        ${products.map(p => `<td class="comparison-product-cell spec-value">${p.category_name || 'N/A'}</td>`).join('')}
                    </tr>
                    <tr>
                        <td class="spec-label">Rating</td>
                        ${products.map(p => `
                            <td class="comparison-product-cell spec-value">
                                ${generateStars(p.average_rating || 0)} (${p.total_reviews || 0} reviews)
                            </td>
                        `).join('')}
                    </tr>
                    ${products[0].processor ? `
                    <tr>
                        <td class="spec-label">Processor</td>
                        ${products.map(p => `<td class="comparison-product-cell spec-value">${p.processor || 'N/A'}</td>`).join('')}
                    </tr>
                    ` : ''}
                    ${products[0].ram ? `
                    <tr>
                        <td class="spec-label">RAM</td>
                        ${products.map(p => `<td class="comparison-product-cell spec-value">${p.ram || 'N/A'}</td>`).join('')}
                    </tr>
                    ` : ''}
                    ${products[0].storage ? `
                    <tr>
                        <td class="spec-label">Storage</td>
                        ${products.map(p => `<td class="comparison-product-cell spec-value">${p.storage || 'N/A'}</td>`).join('')}
                    </tr>
                    ` : ''}
                    ${products[0].graphics_card ? `
                    <tr>
                        <td class="spec-label">Graphics Card</td>
                        ${products.map(p => `<td class="comparison-product-cell spec-value">${p.graphics_card || 'N/A'}</td>`).join('')}
                    </tr>
                    ` : ''}
                    <tr>
                        <td class="spec-label">Stock Status</td>
                        ${products.map(p => {
                            const status = p.stock_status || 'out_of_stock';
                            const statusText = status === 'in_stock' ? '✅ In Stock' : 
                                             status === 'limited_stock' ? '⚠️ Limited Stock' : 
                                             '❌ Out of Stock';
                            return `<td class="comparison-product-cell spec-value">${statusText}</td>`;
                        }).join('')}
                    </tr>
                    <tr>
                        <td class="spec-label">Warranty</td>
                        ${products.map(p => `<td class="comparison-product-cell spec-value">${p.warranty_period || 'N/A'}</td>`).join('')}
                    </tr>
                    <tr>
                        <td class="spec-label">Delivery Time</td>
                        ${products.map(p => `<td class="comparison-product-cell spec-value">${p.delivery_time || 'N/A'}</td>`).join('')}
                    </tr>
                    <tr>
                        <td class="spec-label">Vendor</td>
                        ${products.map(p => `<td class="comparison-product-cell spec-value">${p.company_name || 'N/A'}</td>`).join('')}
                    </tr>
                    <tr>
                        <td class="spec-label">Actions</td>
                        ${products.map(p => `
                            <td class="comparison-product-cell">
                                <button class="add-to-cart-btn" onclick="addToWishlist(${p.product_id})">
                                    ❤️ Add to Wishlist
                                </button>
                                <button class="remove-comparison-btn" onclick="removeFromComparison(${p.product_id})" style="width: 100%; margin-top: 10px;">
                                    ✖ Remove
                                </button>
                            </td>
                        `).join('')}
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="comparison-actions">
            <button class="btn btn-secondary" onclick="clearAllComparison()" style="padding: 12px 30px; background: var(--danger-color); color: white;">
                Clear All
            </button>
            <a href="products.php" class="btn btn-primary" style="padding: 12px 30px;">
                Browse More Products
            </a>
        </div>
    `;
    
    content.innerHTML = html;
}

function removeFromComparison(productId) {
    let comparison = JSON.parse(localStorage.getItem('comparison') || '[]');
    comparison = comparison.filter(id => id !== productId);
    localStorage.setItem('comparison', JSON.stringify(comparison));
    
    updateComparisonCount();
    
    if (comparison.length === 0) {
        location.reload();
    } else {
        loadComparisonProducts();
    }
    
    showNotification('Product removed from comparison', 'success');
}

function clearAllComparison() {
    if (confirm('Are you sure you want to clear all products from comparison?')) {
        localStorage.setItem('comparison', JSON.stringify([]));
        updateComparisonCount();
        location.reload();
    }
}

function generateStars(rating) {
    const fullStars = Math.floor(rating);
    let stars = '';
    
    for (let i = 0; i < 5; i++) {
        if (i < fullStars) {
            stars += '⭐';
        } else {
            stars += '☆';
        }
    }
    
    return stars;
}

function formatPrice(price) {
    return parseFloat(price).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}
