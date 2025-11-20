// Product Slider Functionality
let currentSlide = 0;
let slideInterval;

function slideProducts(direction) {
    const slider = document.getElementById('productsSlider');
    const cards = slider.getElementsByClassName('product-card-small');
    const totalCards = cards.length;
    
    if (totalCards === 0) return;
    
    // Calculate how many cards are visible
    const containerWidth = slider.parentElement.offsetWidth;
    const cardWidth = cards[0].offsetWidth + 20; // card width + gap
    const visibleCards = Math.floor(containerWidth / cardWidth);
    
    // Calculate max slide position
    const maxSlide = Math.max(0, totalCards - visibleCards);
    
    // Update current slide
    currentSlide += direction;
    
    // Boundary checks
    if (currentSlide < 0) {
        currentSlide = 0;
    } else if (currentSlide > maxSlide) {
        currentSlide = maxSlide;
    }
    
    // Apply transform
    const offset = -(currentSlide * cardWidth);
    slider.style.transform = `translateX(${offset}px)`;
    
    // Update button states
    updateSliderButtons(maxSlide);
}

function updateSliderButtons(maxSlide) {
    const prevBtn = document.querySelector('.slider-btn.prev');
    const nextBtn = document.querySelector('.slider-btn.next');
    
    if (prevBtn && nextBtn) {
        prevBtn.disabled = currentSlide === 0;
        nextBtn.disabled = currentSlide >= maxSlide;
    }
}

// Auto-slide functionality (optional)
function startAutoSlide() {
    slideInterval = setInterval(() => {
        const slider = document.getElementById('productsSlider');
        if (!slider) return;
        
        const cards = slider.getElementsByClassName('product-card-small');
        const totalCards = cards.length;
        
        if (totalCards === 0) return;
        
        const containerWidth = slider.parentElement.offsetWidth;
        const cardWidth = cards[0].offsetWidth + 20;
        const visibleCards = Math.floor(containerWidth / cardWidth);
        const maxSlide = Math.max(0, totalCards - visibleCards);
        
        if (currentSlide >= maxSlide) {
            currentSlide = 0;
        } else {
            currentSlide++;
        }
        
        const offset = -(currentSlide * cardWidth);
        slider.style.transform = `translateX(${offset}px)`;
        updateSliderButtons(maxSlide);
    }, 5000); // Slide every 5 seconds
}

function stopAutoSlide() {
    if (slideInterval) {
        clearInterval(slideInterval);
    }
}

// Initialize slider on page load
document.addEventListener('DOMContentLoaded', function() {
    const slider = document.getElementById('productsSlider');
    if (slider) {
        updateSliderButtons(0);
        
        // Start auto-slide
        startAutoSlide();
        
        // Stop auto-slide on hover
        const sliderContainer = document.querySelector('.slider-container');
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', stopAutoSlide);
            sliderContainer.addEventListener('mouseleave', startAutoSlide);
        }
    }
});

// Handle window resize
let resizeTimeout;
window.addEventListener('resize', function() {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(() => {
        const slider = document.getElementById('productsSlider');
        if (slider) {
            const cards = slider.getElementsByClassName('product-card-small');
            if (cards.length > 0) {
                const containerWidth = slider.parentElement.offsetWidth;
                const cardWidth = cards[0].offsetWidth + 20;
                const visibleCards = Math.floor(containerWidth / cardWidth);
                const maxSlide = Math.max(0, cards.length - visibleCards);
                
                // Reset if current slide is out of bounds
                if (currentSlide > maxSlide) {
                    currentSlide = maxSlide;
                    const offset = -(currentSlide * cardWidth);
                    slider.style.transform = `translateX(${offset}px)`;
                }
                
                updateSliderButtons(maxSlide);
            }
        }
    }, 250);
});
