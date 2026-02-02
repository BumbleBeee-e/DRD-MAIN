// DRD Website JavaScript
// Vanilla JavaScript for all interactive elements

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initSidebar();
    initDropdowns();
    initHeroCarousel();
    initSliders();
    initModal();
    initMobileMenu();
    initScrollEffects();
});

function initModal() {
    const modal = document.getElementById('drdModal');
    if (!modal) return;

    const titleEl = document.getElementById('drdModalTitle');
    const bodyEl = document.getElementById('drdModalBody');
    const footerEl = document.getElementById('drdModalFooter');

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
        if (titleEl) titleEl.textContent = '';
        if (bodyEl) bodyEl.innerHTML = '';
        if (footerEl) footerEl.innerHTML = '';
    }

    function openModal(data) {
        if (titleEl) titleEl.textContent = data.title || '';
        if (bodyEl) {
            const raw = data.body || '';
            const safe = escapeHtml(raw);
            const paragraphs = safe
                .split(/\n\s*\n/)
                .map((p) => p.trim())
                .filter(Boolean)
                .map((p) => `<p>${p.replace(/\n/g, '<br>')}</p>`)
                .join('');
            bodyEl.innerHTML = paragraphs || '<p></p>';
        }

        if (footerEl) {
            footerEl.innerHTML = '';
            if (data.linkUrl && data.linkText) {
                const a = document.createElement('a');
                a.href = data.linkUrl;
                a.className = 'btn btn-primary';
                a.textContent = data.linkText;
                footerEl.appendChild(a);
            }
            const closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'btn btn-secondary';
            closeBtn.textContent = 'Close';
            closeBtn.setAttribute('data-modal-close', '');
            footerEl.appendChild(closeBtn);
        }

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
    }

    document.addEventListener('click', function(e) {
        const closeTarget = e.target.closest('[data-modal-close]');
        if (closeTarget) {
            e.preventDefault();
            closeModal();
            return;
        }

        const trigger = e.target.closest('[data-modal-title][data-modal-body]');
        if (!trigger) return;

        const insideBtnLink = e.target.closest('a');
        if (insideBtnLink && insideBtnLink.classList.contains('btn')) {
            return;
        }

        e.preventDefault();

        const title = trigger.getAttribute('data-modal-title') || '';
        const body = trigger.getAttribute('data-modal-body') || '';
        const linkUrl = trigger.getAttribute('data-modal-link-url') || '';
        const linkText = trigger.getAttribute('data-modal-link-text') || '';
        openModal({ title, body, linkUrl, linkText });
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });
}

// Sidebar functionality
function initSidebar() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarClose = document.getElementById('sidebarClose');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('mainContent');
    const newsDropdown = document.getElementById('newsDropdown');
    const newsDropdownMenu = document.getElementById('newsDropdownMenu');

    // Toggle sidebar open/close
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Toggle sidebar state
            if (sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
                mainContent.classList.remove('sidebar-active');
                document.body.style.overflow = '';
            } else {
                sidebar.classList.add('active');
                mainContent.classList.add('sidebar-active');
                document.body.style.overflow = 'hidden';
            }
        });
    }

    // Close sidebar
    if (sidebarClose) {
        sidebarClose.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            sidebar.classList.remove('active');
            mainContent.classList.remove('sidebar-active');
            document.body.style.overflow = '';
        });
    }

    // News dropdown toggle
    if (newsDropdown && newsDropdownMenu) {
        newsDropdown.addEventListener('click', function(e) {
            e.preventDefault();
            const dropdownItem = this.closest('.sidebar-item');
            dropdownItem.classList.toggle('active');
        });
    }

    // Close sidebar when clicking outside (only if sidebar is open)
    document.addEventListener('click', function(e) {
        if (sidebar && sidebarToggle && sidebar.classList.contains('active')) {
            // Check if click is outside sidebar and not on toggle button
            if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('active');
                mainContent.classList.remove('sidebar-active');
                document.body.style.overflow = '';
            }
        }
    });

    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            sidebar.classList.remove('active');
            mainContent.classList.remove('sidebar-active');
            document.body.style.overflow = '';
        }
    });
}

// Dropdown menus for header navigation
function initDropdowns() {
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    
    dropdownToggles.forEach(toggle => {
        // Handle hover for desktop
        const parentItem = toggle.closest('.dropdown');
        const dropdownMenu = parentItem.querySelector('.dropdown-menu');
        
        if (parentItem && dropdownMenu) {
            // Mouse enter
            parentItem.addEventListener('mouseenter', function() {
                dropdownMenu.style.opacity = '1';
                dropdownMenu.style.visibility = 'visible';
                dropdownMenu.style.transform = 'translateY(0)';
            });
            
            // Mouse leave
            parentItem.addEventListener('mouseleave', function() {
                dropdownMenu.style.opacity = '0';
                dropdownMenu.style.visibility = 'hidden';
                dropdownMenu.style.transform = 'translateY(-10px)';
            });
            
            // Touch support for mobile
            toggle.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    const isActive = dropdownMenu.style.opacity === '1';
                    
                    // Close all other dropdowns
                    document.querySelectorAll('.dropdown-menu').forEach(menu => {
                        menu.style.opacity = '0';
                        menu.style.visibility = 'hidden';
                        menu.style.transform = 'translateY(-10px)';
                    });
                    
                    // Toggle current dropdown
                    if (!isActive) {
                        dropdownMenu.style.opacity = '1';
                        dropdownMenu.style.visibility = 'visible';
                        dropdownMenu.style.transform = 'translateY(0)';
                    }
                }
            });
        }
    });
}

// Hero Carousel functionality
function initHeroCarousel() {
    const carousel = document.querySelector('.hero-carousel');
    if (!carousel) return;

    const slides = carousel.querySelectorAll('.carousel-slide');
    const indicators = carousel.querySelectorAll('.carousel-indicator');
    const prevBtn = carousel.querySelector('.carousel-control.prev');
    const nextBtn = carousel.querySelector('.carousel-control.next');
    
    let currentSlide = 0;
    let slideInterval;

    function showSlide(index) {
        // Hide all slides
        slides.forEach(slide => slide.classList.remove('active'));
        indicators.forEach(indicator => indicator.classList.remove('active'));
        
        // Show current slide
        if (slides[index]) {
            slides[index].classList.add('active');
        }
        if (indicators[index]) {
            indicators[index].classList.add('active');
        }
        
        currentSlide = index;
    }

    function nextSlide() {
        const nextIndex = (currentSlide + 1) % slides.length;
        showSlide(nextIndex);
    }

    function prevSlide() {
        const prevIndex = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(prevIndex);
    }

    function startSlideshow() {
        slideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
    }

    function stopSlideshow() {
        clearInterval(slideInterval);
    }

    // Event listeners
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            stopSlideshow();
            prevSlide();
            startSlideshow();
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            stopSlideshow();
            nextSlide();
            startSlideshow();
        });
    }

    // Indicator clicks
    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', function() {
            stopSlideshow();
            showSlide(index);
            startSlideshow();
        });
    });

    // Pause on hover
    carousel.addEventListener('mouseenter', stopSlideshow);
    carousel.addEventListener('mouseleave', startSlideshow);

    // Initialize
    if (slides.length > 0) {
        showSlide(0);
        startSlideshow();
    }
}

// Generic slider functionality for news, milestones, bulletins, posters
function initSliders() {
    // News Slider
    initSlider('news-slider', 'news-container', 'news-item');
    
    // Milestones Slider
    initSlider('milestones-slider', 'milestones-container', 'milestone-item');
    
    // Bulletins Slider
    initSlider('bulletins-slider', 'bulletins-container', 'bulletin-item');
    
    // Posters Slider
    initSlider('posters-slider', 'posters-container', 'poster-item');
}

function initSlider(sliderClass, containerClass, itemClass) {
    const slider = document.querySelector('.' + sliderClass);
    if (!slider) return;

    const container = slider.querySelector('.' + containerClass);
    const items = slider.querySelectorAll('.' + itemClass);
    const prevBtn = slider.querySelector('.slider-control.prev');
    const nextBtn = slider.querySelector('.slider-control.next');
    
    if (!container || items.length === 0) return;
    
    let currentIndex = 0;
    const step = parseInt(slider.dataset.step || '1', 10);
    const gap = parseInt(slider.dataset.gap || '24', 10);

    function getItemsPerView() {
        const width = window.innerWidth;
        if (width <= 480) {
            return parseInt(slider.dataset.itemsMobile || '1', 10);
        }
        if (width <= 768) {
            return parseInt(slider.dataset.itemsTablet || '2', 10);
        }
        return parseInt(slider.dataset.itemsDesktop || '3', 10);
    }

    function applyLayout() {
        const itemsPerView = getItemsPerView();
        container.style.display = 'flex';
        container.style.gap = gap + 'px';
        container.style.willChange = 'transform';

        const sliderWidth = slider.clientWidth;
        const totalGap = gap * Math.max(0, itemsPerView - 1);
        const itemWidth = Math.floor((sliderWidth - totalGap) / itemsPerView);

        items.forEach((item) => {
            item.style.flex = '0 0 ' + itemWidth + 'px';
        });

        return { itemsPerView, itemWidth };
    }

    let layout = applyLayout();
    let maxIndex = Math.max(0, items.length - layout.itemsPerView);

    function updateSlider() {
        const itemWidthWithGap = layout.itemWidth + gap;
        const offset = -currentIndex * itemWidthWithGap;
        container.style.transform = `translateX(${offset}px)`;
        
        // Update button states
        if (prevBtn) {
            prevBtn.style.opacity = currentIndex === 0 ? '0.5' : '1';
            prevBtn.style.cursor = currentIndex === 0 ? 'not-allowed' : 'pointer';
        }
        
        if (nextBtn) {
            nextBtn.style.opacity = currentIndex >= maxIndex ? '0.5' : '1';
            nextBtn.style.cursor = currentIndex >= maxIndex ? 'not-allowed' : 'pointer';
        }
    }

    function nextSlide() {
        if (currentIndex < maxIndex) {
            currentIndex = Math.min(maxIndex, currentIndex + step);
            updateSlider();
        }
    }

    function prevSlide() {
        if (currentIndex > 0) {
            currentIndex = Math.max(0, currentIndex - step);
            updateSlider();
        }
    }

    // Event listeners
    if (prevBtn) {
        prevBtn.addEventListener('click', prevSlide);
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', nextSlide);
    }

    // Handle window resize
    window.addEventListener('resize', function() {
        layout = applyLayout();
        maxIndex = Math.max(0, items.length - layout.itemsPerView);
        if (currentIndex > maxIndex) currentIndex = maxIndex;
        updateSlider();
    });

    // Auto-scroll for some sliders
    if (sliderClass === 'news-slider' || sliderClass === 'milestones-slider') {
        setInterval(function() {
            if (maxIndex <= 0) return;
            if (currentIndex >= maxIndex) currentIndex = 0;
            else currentIndex = Math.min(maxIndex, currentIndex + step);
            updateSlider();
        }, 4000); // Auto-scroll every 4 seconds
    }

    // Initialize
    updateSlider();
}

// Mobile menu functionality
function initMobileMenu() {
    // Handle mobile navigation
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const mobileMenu = document.querySelector('.mobile-menu');
    
    if (mobileMenuToggle && mobileMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            mobileMenu.classList.toggle('active');
        });
    }
}

// Scroll effects
function initScrollEffects() {
    const header = document.querySelector('.header');
    let lastScrollY = window.scrollY;

    window.addEventListener('scroll', function() {
        const currentScrollY = window.scrollY;
        
        // Add shadow to header on scroll
        if (currentScrollY > 10) {
            header.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
        } else {
            header.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
        }
        
        lastScrollY = currentScrollY;
    });
}

// Utility functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;

    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('error');
            isValid = false;
            
            // Show error message
            const errorMsg = field.parentNode.querySelector('.error-message');
            if (errorMsg) {
                errorMsg.style.display = 'block';
            }
        } else {
            field.classList.remove('error');
            
            // Hide error message
            const errorMsg = field.parentNode.querySelector('.error-message');
            if (errorMsg) {
                errorMsg.style.display = 'none';
            }
        }
    });
    
    return isValid;
}

// AJAX helper function
function ajaxRequest(url, method, data, callback) {
    const xhr = new XMLHttpRequest();
    xhr.open(method, url, true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    callback(response);
                } catch (e) {
                    callback({success: false, message: 'Invalid response format'});
                }
            } else {
                callback({success: false, message: 'Request failed'});
            }
        }
    };
    
    xhr.send(data);
}

// Show notification
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 80px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 4px;
        color: white;
        font-weight: 500;
        z-index: 9999;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        max-width: 300px;
    `;
    
    // Set background color based on type
    switch (type) {
        case 'success':
            notification.style.backgroundColor = '#28a745';
            break;
        case 'error':
            notification.style.backgroundColor = '#dc3545';
            break;
        case 'warning':
            notification.style.backgroundColor = '#ffc107';
            notification.style.color = '#212529';
            break;
        default:
            notification.style.backgroundColor = '#17a2b8';
    }
    
    // Add to page
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.style.transform = 'translateX(0)';
    }, 100);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Smooth scroll for anchor links
function initSmoothScroll() {
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                e.preventDefault();
                const offsetTop = targetElement.offsetTop - 82; // Account for fixed header
                
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// Initialize smooth scroll
initSmoothScroll();
