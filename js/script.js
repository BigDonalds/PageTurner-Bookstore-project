/**
 * PageTurner Bookstore - Main JavaScript File
 * Description: Handles all client-side interactive functionality
 * 
 * Features:
 * - Theme switching (3 templates)
 * - Mobile menu toggle
 * - Shopping cart management
 * - Book quote calculator
 * - Search functionality
 * - Form validation
 * - Interactive UI elements
 */

// ============================================================
// 1. Theme Switcher - Change site template dynamically
// ============================================================
document.addEventListener('DOMContentLoaded', function() {
    // Initialize the site
    initTheme();
    initMobileMenu();
    initCart();
    initSearch();
    initForms();
    initQuantitySelectors();
    initDataCharts();
    initSmoothScroll();
    
    // Close floating theme menu when clicking outside
    document.addEventListener('click', function(e) {
        const float = document.getElementById('themeFloat');
        const menu = document.getElementById('themeFloatMenu');
        if (float && !float.contains(e.target)) {
            menu.classList.remove('show');
        }
    });
});

/**
 * There was a performance issue so I had to implement it as inline script
 */
function initTheme() {}

/**
 * Toggle the floating theme menu open/closed
 */
function toggleThemeMenu() {
    const menu = document.getElementById('themeFloatMenu');
    if (menu) {
        menu.classList.toggle('show');
    }
}

/**
 * Switch to a specific theme
 */
function switchTheme(theme) {
    console.log('[THEME DEBUG] switchTheme called with:', theme);
    console.log('[THEME DEBUG] Current body class before:', document.body.className);
    
    localStorage.setItem('bookstore_theme', theme);
    console.log('[THEME DEBUG] localStorage set to:', theme);
    
    document.body.className = 'theme-' + theme;
    console.log('[THEME DEBUG] Body class after switch:', document.body.className);
    
    const menu = document.getElementById('themeFloatMenu');
    if (menu) {
        menu.classList.remove('show');
    }
    
    document.querySelectorAll('.theme-float-option').forEach(opt => {
        opt.classList.toggle('active', opt.dataset.theme === theme);
    });
    
    showNotification('Theme changed to ' + theme.charAt(0).toUpperCase() + theme.slice(1) + ' theme!', 'success');
    saveThemeToServer(theme);
}

/**
 * Save theme preference to server via AJAX
 */
function saveThemeToServer(theme) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/bookstore/api/save_theme.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.send('theme=' + encodeURIComponent(theme));
}

// ============================================================
// 2. Mobile Menu Toggle
// ============================================================
function initMobileMenu() {
    const menuToggle = document.querySelector('.menu-toggle');
    const mainNav = document.querySelector('.main-nav');
    
    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function() {
            mainNav.classList.toggle('active');
            // Animate hamburger to X
            const spans = this.querySelectorAll('span');
            spans.forEach(span => span.classList.toggle('active'));
        });
        
        // Close menu on link click (mobile)
        mainNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                mainNav.classList.remove('active');
            });
        });
    }
}

// ============================================================
// 3. Shopping Cart Management
// ============================================================
let cartItems = [];

/**
 * Initialize cart from localStorage
 */
function initCart() {
    const savedCart = localStorage.getItem('bookstore_cart');
    if (savedCart) {
        try {
            cartItems = JSON.parse(savedCart);
        } catch(e) {
            cartItems = [];
        }
    }
    updateCartDisplay();
}

/**
 * Add item to cart
 * @param {number} bookId - Book ID
 * @param {string} title - Book title
 * @param {number} price - Unit price
 * @param {number} quantity - Quantity to add
 * @param {string} coverType - Cover type option
 * @param {string} format - Format option
 * @param {string} image - Book image URL
 */
function addToCart(bookId, title, price, quantity = 1, coverType = 'Paperback', format = 'Standard', image = '') {
    // Check if item already exists
    const existingIndex = cartItems.findIndex(item => 
        item.book_id === bookId && item.cover_type === coverType && item.format === format
    );
    
    if (existingIndex > -1) {
        // Update quantity
        cartItems[existingIndex].quantity += quantity;
    } else {
        // Add new item
        cartItems.push({
            book_id: bookId,
            title: title,
            price: parseFloat(price),
            quantity: quantity,
            cover_type: coverType,
            format: format,
            image: image
        });
    }
    
    // Save to localStorage
    localStorage.setItem('bookstore_cart', JSON.stringify(cartItems));
    updateCartDisplay();
    showNotification(title + ' added to cart!', 'success');
}

/**
 * Remove item from cart
 * @param {number} index - Item index in cart array
 */
function removeFromCart(index) {
    cartItems.splice(index, 1);
    localStorage.setItem('bookstore_cart', JSON.stringify(cartItems));
    updateCartDisplay();
    renderCartPage();
}

/**
 * Update cart quantity
 * @param {number} index - Item index
 * @param {number} newQuantity - New quantity value
 */
function updateCartQuantity(index, newQuantity) {
    if (newQuantity < 1) {
        removeFromCart(index);
        return;
    }
    cartItems[index].quantity = parseInt(newQuantity);
    localStorage.setItem('bookstore_cart', JSON.stringify(cartItems));
    updateCartDisplay();
    renderCartPage();
}

/**
 * Update cart icon badge and total display
 */
function updateCartDisplay() {
    const cartCounts = document.querySelectorAll('.cart-count');
    const cartTotal = document.querySelector('.cart-total-amount');
    
    const totalItems = cartItems.reduce((sum, item) => sum + item.quantity, 0);
    const totalPrice = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    
    cartCounts.forEach(el => {
        el.textContent = totalItems;
        el.style.display = totalItems > 0 ? 'flex' : 'none';
    });
    
    if (cartTotal) {
        cartTotal.textContent = '$' + totalPrice.toFixed(2);
    }
}

/**
 * Fetch cart count from server and update all cart badges
 * This ensures the count is synchronized with the server-side cart
 */
function updateCartCountFromServer() {
    fetch('api/get_cart_count.php')
        .then(response => response.json())
        .then(data => {
            const cartCounts = document.querySelectorAll('.cart-count');
            cartCounts.forEach(el => {
                const newCount = data.count;
                const oldCount = parseInt(el.textContent) || 0;
                
                el.textContent = newCount;
                el.style.display = newCount > 0 ? 'flex' : 'none';
                
                // Add pulse animation if count changed
                if (newCount !== oldCount && newCount > 0) {
                    el.classList.add('pulse');
                    setTimeout(() => el.classList.remove('pulse'), 500);
                }
            });
        })
        .catch(error => console.error('Error updating cart count:', error));
}

/**
 * Get total cart price
 * @returns {number} Total price
 */
function getCartTotal() {
    return cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
}

/**
 * Get cart item count
 * @returns {number} Total items count
 */
function getCartCount() {
    return cartItems.reduce((sum, item) => sum + item.quantity, 0);
}

/**
 * Render cart page (called from cart.php)
 */
function renderCartPage() {
    const cartContainer = document.querySelector('.cart-items-container');
    const cartEmpty = document.querySelector('.cart-empty');
    const cartSummary = document.querySelector('.cart-summary');
    
    if (!cartContainer) return;
    
    if (cartItems.length === 0) {
        cartContainer.innerHTML = '';
        if (cartEmpty) cartEmpty.style.display = 'block';
        if (cartSummary) cartSummary.style.display = 'none';
        return;
    }
    
    if (cartEmpty) cartEmpty.style.display = 'none';
    if (cartSummary) cartSummary.style.display = 'block';
    
    let html = '';
    cartItems.forEach((item, index) => {
        html += `
            <div class="cart-item fade-in">
                <div class="cart-item-image">
                    <img src="uploads/images/${item.image || 'placeholder.jpg'}" alt="${item.title}" onerror="this.src='uploads/images/placeholder.jpg'">
                </div>
                <div class="cart-item-details">
                    <h4>${item.title}</h4>
                    <p class="text-secondary">Cover: ${item.cover_type} | Format: ${item.format}</p>
                    <p class="text-secondary">Price: $${item.price.toFixed(2)}</p>
                    <div class="quantity-selector">
                        <button onclick="updateCartQuantity(${index}, ${item.quantity - 1})">-</button>
                        <input type="number" value="${item.quantity}" min="1" 
                               onchange="updateCartQuantity(${index}, this.value)" 
                               onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                        <button onclick="updateCartQuantity(${index}, ${item.quantity + 1})">+</button>
                    </div>
                </div>
                <div class="cart-item-total">
                    <p class="price">$${(item.price * item.quantity).toFixed(2)}</p>
                    <button class="btn btn-sm btn-danger" onclick="removeFromCart(${index})">Remove</button>
                </div>
            </div>
        `;
    });
    
    cartContainer.innerHTML = html;
    
    // Update total
    const totalEl = document.querySelector('.cart-grand-total');
    if (totalEl) {
        totalEl.textContent = '$' + getCartTotal().toFixed(2);
    }
    
    // Update hidden input for checkout form
    const cartDataInput = document.getElementById('cart_data');
    if (cartDataInput) {
        cartDataInput.value = JSON.stringify(cartItems);
    }
}

// ============================================================
// 4. Book Quote Calculator
// ============================================================
/**
 * Calculate book price quote based on options
 * Used on the calculator page
 */
function calculateQuote() {
    // Get form values
    const bookSelect = document.getElementById('book_select');
    const coverType = document.getElementById('cover_type');
    const format = document.getElementById('format');
    const quantity = document.getElementById('quote_quantity');
    const resultDiv = document.getElementById('quote_result');
    
    if (!bookSelect || !resultDiv) return;
    
    // Base price from selected book
    const selectedOption = bookSelect.options[bookSelect.selectedIndex];
    if (!selectedOption || bookSelect.value === '') {
        resultDiv.innerHTML = '<p>Please select a book first.</p>';
        return;
    }
    
    let basePrice = parseFloat(selectedOption.dataset.price) || 0;
    let coverSurcharge = 0;
    let formatSurcharge = 0;
    
    // Cover type surcharge
    if (coverType) {
        const coverValue = coverType.value;
        if (coverValue === 'Hardcover') coverSurcharge = 5.00;
        else if (coverValue === 'Paperback') coverSurcharge = 0;
    }
    
    // Format surcharge
    if (format) {
        const formatValue = format.value;
        if (formatValue === 'Large Print') formatSurcharge = 3.00;
        else if (formatValue === 'Audio') formatSurcharge = 8.00;
        else if (formatValue === 'Standard') formatSurcharge = 0;
    }
    
    // Quantity
    const qty = parseInt(quantity ? quantity.value : 1) || 1;
    
    // Calculate total
    const unitPrice = basePrice + coverSurcharge + formatSurcharge;
    const subtotal = unitPrice * qty;
    const tax = subtotal * 0.13;
    const total = subtotal + tax;
    
    // Display result
    resultDiv.innerHTML = `
        <div class="calculator-result">
            <p>Base Price: $${basePrice.toFixed(2)}</p>
            <p>Cover Surcharge: $${coverSurcharge.toFixed(2)}</p>
            <p>Format Surcharge: $${formatSurcharge.toFixed(2)}</p>
            <p>Unit Price: $${unitPrice.toFixed(2)}</p>
            <p>Quantity: ${qty}</p>
            <hr style="border-color: rgba(255,255,255,0.3); margin: 10px 0;">
            <p>Subtotal: $${subtotal.toFixed(2)}</p>
            <p>Tax (13%): $${tax.toFixed(2)}</p>
            <p style="font-size: 1.8rem; margin-top: 10px;">Total: $${total.toFixed(2)}</p>
        </div>
    `;
    
    // Show result with animation
    resultDiv.style.display = 'block';
    resultDiv.classList.add('fade-in');
}

// ============================================================
// 5. Search Functionality
// ============================================================
function initSearch() {
    const searchForm = document.querySelector('.search-box');
    const searchInput = document.querySelector('.search-box input');
    
    if (searchForm && searchInput) {
        searchForm.addEventListener('submit', function(e) {
            const query = searchInput.value.trim();
            if (query.length < 2) {
                e.preventDefault();
                showNotification('Please enter at least 2 characters to search.', 'error');
                return;
            }
            // Form will submit naturally to search.php
        });
        
        // Live search suggestion
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length >= 2) {
                searchTimeout = setTimeout(() => {
                    fetchSearchSuggestions(query);
                }, 300);
            } else {
                const suggestions = document.querySelector('.search-suggestions');
                if (suggestions) suggestions.remove();
            }
        });
        
        // Close suggestions on click outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.search-box')) {
                const suggestions = document.querySelector('.search-suggestions');
                if (suggestions) suggestions.remove();
            }
        });
    }
}

/**
 * Fetch search suggestions via AJAX
 */
function fetchSearchSuggestions(query) {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'api/search_suggestions.php?q=' + encodeURIComponent(query), true);
    xhr.onload = function() {
        if (xhr.status === 200) {
            try {
                const data = JSON.parse(xhr.responseText);
                displaySearchSuggestions(data);
            } catch(e) {
                console.error('Invalid JSON response');
            }
        }
    };
    xhr.send();
}

/**
 * Display search suggestions dropdown
 */
function displaySearchSuggestions(suggestions) {
    // Remove existing suggestions
    const existing = document.querySelector('.search-suggestions');
    if (existing) existing.remove();
    
    if (!suggestions || suggestions.length === 0) return;
    
    const searchBox = document.querySelector('.search-box');
    const div = document.createElement('div');
    div.className = 'search-suggestions';
    div.style.cssText = `
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: white;
        border: 1px solid var(--border-color);
        border-radius: 0 0 8px 8px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        z-index: 1000;
        max-height: 300px;
        overflow-y: auto;
    `;
    
    suggestions.forEach(item => {
        const a = document.createElement('a');
        a.href = 'book_detail.php?id=' + item.book_id;
        a.style.cssText = `
            display: block;
            padding: 10px 15px;
            color: var(--text-primary);
            text-decoration: none;
            border-bottom: 1px solid var(--border-color);
            transition: background 0.2s;
        `;
        a.innerHTML = `<strong>${item.title}</strong> <small style="color: var(--text-secondary)">by ${item.author}</small>`;
        a.onmouseover = () => a.style.background = 'var(--bg-tertiary)';
        a.onmouseout = () => a.style.background = 'transparent';
        div.appendChild(a);
    });
    
    searchBox.style.position = 'relative';
    searchBox.appendChild(div);
}

// ============================================================
// 6. Form Validation
// ============================================================
function initForms() {
    // Validate all forms with .needs-validation
    document.querySelectorAll('.needs-validation').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!this.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            this.classList.add('was-validated');
        });
    });
    
    // Password strength indicator
    const passwordInput = document.getElementById('password');
    const strengthBar = document.getElementById('password-strength');
    
    if (passwordInput && strengthBar) {
        passwordInput.addEventListener('input', function() {
            const strength = getPasswordStrength(this.value);
            updateStrengthBar(strength);
        });
    }
    
    // Confirm password match
    const confirmInput = document.getElementById('confirm_password');
    if (passwordInput && confirmInput) {
        confirmInput.addEventListener('input', function() {
            if (this.value !== passwordInput.value) {
                this.setCustomValidity('Passwords do not match');
            } else {
                this.setCustomValidity('');
            }
        });
    }
}

/**
 * Calculate password strength
 */
function getPasswordStrength(password) {
    let strength = 0;
    if (password.length >= 8) strength++;
    if (password.match(/[a-z]+/)) strength++;
    if (password.match(/[A-Z]+/)) strength++;
    if (password.match(/[0-9]+/)) strength++;
    if (password.match(/[$@#&!]+/)) strength++;
    return strength;
}

/**
 * Update password strength visual bar
 */
function updateStrengthBar(strength) {
    const bar = document.getElementById('password-strength');
    if (!bar) return;
    
    const labels = ['Weak', 'Fair', 'Good', 'Strong', 'Very Strong'];
    const colors = ['#e74c3c', '#e67e22', '#f1c40f', '#2ecc71', '#27ae60'];
    const widths = ['20%', '40%', '60%', '80%', '100%'];
    
    bar.style.width = widths[strength] || '0%';
    bar.style.background = colors[strength] || '#ddd';
    bar.textContent = labels[strength] || '';
}

// ============================================================
// 7. Quantity Selectors
// ============================================================
function initQuantitySelectors() {
    document.querySelectorAll('.quantity-selector:not(#bookDetailQuantity)').forEach(selector => {
        const minus = selector.querySelector('button:first-child');
        const plus = selector.querySelector('button:last-child');
        const input = selector.querySelector('input');
        
        if (minus && input) {
            minus.addEventListener('click', () => {
                let val = parseInt(input.value) || 1;
                if (val > 1) input.value = val - 1;
                input.dispatchEvent(new Event('change'));
            });
        }
        
        if (plus && input) {
            plus.addEventListener('click', () => {
                let val = parseInt(input.value) || 1;
                input.value = val + 1;
                input.dispatchEvent(new Event('change'));
            });
        }
    });
}

// ============================================================
// 8. Notification System
// ============================================================
/**
 * Show a notification toast
 * @param {string} message - Notification message
 * @param {string} type - Type: success, error, info
 */
function showNotification(message, type = 'info') {
    // Remove existing notification
    const existing = document.querySelector('.notification-toast');
    if (existing) existing.remove();
    
    const toast = document.createElement('div');
    toast.className = 'notification-toast';
    toast.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 25px;
        border-radius: 8px;
        color: white;
        font-weight: 600;
        z-index: 10000;
        transform: translateX(120%);
        transition: transform 0.3s ease;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        max-width: 400px;
    `;
    
    // Set colors based on type
    if (type === 'success') {
        toast.style.background = '#27ae60';
    } else if (type === 'error') {
        toast.style.background = '#e74c3c';
    } else {
        toast.style.background = '#3498db';
    }
    
    toast.textContent = message;
    document.body.appendChild(toast);
    
    // Animate in
    setTimeout(() => toast.style.transform = 'translateX(0)', 10);
    
    // Remove after 3 seconds
    setTimeout(() => {
        toast.style.transform = 'translateX(120%)';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// ============================================================
// 9. Interactive Data Charts (for Admin Dashboard)
// ============================================================
function initDataCharts() {
    const chartCanvas = document.getElementById('salesChart');
    if (!chartCanvas) return;
    
    // bar chart using canvas
    const ctx = chartCanvas.getContext('2d');
    const data = JSON.parse(chartCanvas.dataset.sales || '[]');
    
    if (data.length === 0) return;
    
    const width = chartCanvas.width;
    const height = chartCanvas.height;
    const padding = 40;
    const chartWidth = width - padding * 2;
    const chartHeight = height - padding * 2;
    
    const maxValue = Math.max(...data.map(d => d.total));
    const barWidth = chartWidth / data.length * 0.7;
    const gap = chartWidth / data.length * 0.3;
    
    // Clear canvas
    ctx.clearRect(0, 0, width, height);
    
    // Draw bars
    data.forEach((item, index) => {
        const barHeight = (item.total / maxValue) * chartHeight;
        const x = padding + (index * (barWidth + gap)) + gap / 2;
        const y = height - padding - barHeight;
        
        // Bar gradient
        const gradient = ctx.createLinearGradient(x, y, x, height - padding);
        gradient.addColorStop(0, '#2ecc71');
        gradient.addColorStop(1, '#27ae60');
        
        ctx.fillStyle = gradient;
        ctx.beginPath();
        ctx.roundRect(x, y, barWidth, barHeight, [4, 4, 0, 0]);
        ctx.fill();
        
        // Label
        ctx.fillStyle = '#666';
        ctx.font = '11px Arial';
        ctx.textAlign = 'center';
        ctx.fillText('$' + item.total.toFixed(0), x + barWidth / 2, y - 5);
        
        // Date label
        ctx.fillStyle = '#999';
        ctx.fillText(item.date, x + barWidth / 2, height - padding + 18);
    });
    
    // Y-axis labels
    ctx.fillStyle = '#999';
    ctx.font = '11px Arial';
    ctx.textAlign = 'right';
    for (let i = 0; i <= 4; i++) {
        const value = (maxValue / 4) * i;
        const y = height - padding - (chartHeight / 4) * i;
        ctx.fillText('$' + value.toFixed(0), padding - 10, y + 4);
        
        // Grid line
        ctx.strokeStyle = '#eee';
        ctx.beginPath();
        ctx.moveTo(padding, y);
        ctx.lineTo(width - padding, y);
        ctx.stroke();
    }
}

// ============================================================
// 10. Smooth Scroll for Anchor Links
// ============================================================
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// ============================================================
// 11. Rating System
// ============================================================
/**
 * Submit a book rating via AJAX
 * @param {number} bookId - Book ID
 * @param {number} rating - Rating value (1-5)
 * @param {string} review - Review text
 */
function submitRating(bookId, rating, review) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'api/submit_review.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if (xhr.status === 200) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    showNotification('Thank you for your review!', 'success');
                    // Reload page to show updated rating
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showNotification(response.message || 'Failed to submit review.', 'error');
                }
            } catch(e) {
                showNotification('Review submitted successfully!', 'success');
            }
        }
    };
    
    xhr.send('book_id=' + bookId + '&rating=' + rating + '&review=' + encodeURIComponent(review));
}

/**
 * Star rating hover effect
 */
function initStarRating() {
    const stars = document.querySelectorAll('.star-rating .star');
    const ratingInput = document.getElementById('rating_value');
    
    stars.forEach(star => {
        star.addEventListener('mouseover', function() {
            const value = parseInt(this.dataset.value);
            highlightStars(value);
        });
        
        star.addEventListener('click', function() {
            const value = parseInt(this.dataset.value);
            if (ratingInput) ratingInput.value = value;
            highlightStars(value);
        });
    });
    
    const container = document.querySelector('.star-rating');
    if (container) {
        container.addEventListener('mouseleave', () => {
            const selected = ratingInput ? parseInt(ratingInput.value) : 0;
            highlightStars(selected);
        });
    }
}

function highlightStars(count) {
    document.querySelectorAll('.star-rating .star').forEach(star => {
        const value = parseInt(star.dataset.value);
        star.classList.toggle('active', value <= count);
        star.classList.toggle('empty', value > count);
    });
}

// ============================================================
// 12. Page-specific initializations
// ============================================================
// Run these when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Init star ratings if on book detail page
    initStarRating();
    
    // Render cart page if on cart page
    if (document.querySelector('.cart-items-container')) {
        renderCartPage();
    }
    
    // Init quote calculator if on calculator page
    if (document.getElementById('book_select')) {
        calculateQuote();
    }
    
    // Add to cart buttons
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const bookId = parseInt(this.dataset.bookId);
            const title = this.dataset.title;
            const price = parseFloat(this.dataset.price);
            const coverType = document.getElementById('cover_type') ? 
                document.getElementById('cover_type').value : 'Paperback';
            const format = document.getElementById('format') ? 
                document.getElementById('format').value : 'Standard';
            const quantity = document.getElementById('quantity') ? 
                parseInt(document.getElementById('quantity').value) : 1;
            const image = this.dataset.image || 'placeholder.jpg';
            
            addToCart(bookId, title, price, quantity, coverType, format, image);
        });
    });
});

// ============================================================
// 13. Utility: Canvas roundRect polyfill for older browsers
// ============================================================
if (!CanvasRenderingContext2D.prototype.roundRect) {
    CanvasRenderingContext2D.prototype.roundRect = function(x, y, w, h, radii) {
        const r = Array.isArray(radii) ? radii : [radii, radii, radii, radii];
        this.moveTo(x + r[0], y);
        this.lineTo(x + w - r[1], y);
        this.quadraticCurveTo(x + w, y, x + w, y + r[1]);
        this.lineTo(x + w, y + h - r[2]);
        this.quadraticCurveTo(x + w, y + h, x + w - r[2], y + h);
        this.lineTo(x + r[3], y + h);
        this.quadraticCurveTo(x, y + h, x, y + h - r[3]);
        this.lineTo(x, y + r[0]);
    this.quadraticCurveTo(x, y, x + r[0], y);
    this.closePath();
    return this;
};
}

/**
 * Video Carousel Functionality
 */
let currentVideoSlide = 1;
const totalVideoSlides = 3;

function showVideoSlide(slideNumber) {
    // Hide all slides
    document.querySelectorAll('.video-slide').forEach(slide => {
        slide.classList.remove('active');
    });
    
    // Show selected slide
    const selectedSlide = document.querySelector(`.video-slide[data-video="${slideNumber}"]`);
    if (selectedSlide) {
        selectedSlide.classList.add('active');
    }
    
    // Update dots
    document.querySelectorAll('.carousel-dots .dot').forEach(dot => {
        dot.classList.remove('active');
    });
    const activeDot = document.querySelector(`.carousel-dots .dot[data-slide="${slideNumber}"]`);
    if (activeDot) {
        activeDot.classList.add('active');
    }
    
    currentVideoSlide = slideNumber;
}

function nextVideoSlide() {
    const next = currentVideoSlide >= totalVideoSlides ? 1 : currentVideoSlide + 1;
    showVideoSlide(next);
}

function prevVideoSlide() {
    const prev = currentVideoSlide <= 1 ? totalVideoSlides : currentVideoSlide - 1;
    showVideoSlide(prev);
}

// Initialize carousel when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    const prevBtn = document.getElementById('carouselPrev');
    const nextBtn = document.getElementById('carouselNext');
    
    if (prevBtn && nextBtn) {
        prevBtn.addEventListener('click', prevVideoSlide);
        nextBtn.addEventListener('click', nextVideoSlide);
    }
    
    // Dot navigation
    document.querySelectorAll('.carousel-dots .dot').forEach(dot => {
        dot.addEventListener('click', function() {
            const slideNumber = parseInt(this.dataset.slide);
            showVideoSlide(slideNumber);
        });
    });
});
