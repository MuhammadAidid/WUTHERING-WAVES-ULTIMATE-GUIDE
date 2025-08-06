/**
 * Wuthering Waves Ultimate Guide - Main JS
 * @version 1.0.0
 * @license MIT
 */

// =============================================
//  DOM Ready Handler
// =============================================
document.addEventListener('DOMContentLoaded', () => {
  initPreloader();
  initMobileMenu();
  initSmoothScrolling();
  initTooltips();
  initDarkModeToggle();
  initBackToTop();
  initAnalytics();
  initLazyLoading();
});

// =============================================
//  Core Functions
// =============================================

/**
 * Preloader Animation
 */
function initPreloader() {
  const preloader = document.getElementById('preloader');
  if (!preloader) return;

  window.addEventListener('load', () => {
    preloader.classList.add('loaded');
    setTimeout(() => {
      preloader.style.display = 'none';
    }, 500);
  });
}

/**
 * Mobile Menu Toggle
 */
function initMobileMenu() {
  const menuToggle = document.querySelector('.mobile-menu-toggle');
  const navMenu = document.querySelector('.main-menu');

  if (!menuToggle || !navMenu) return;

  menuToggle.addEventListener('click', () => {
    navMenu.classList.toggle('active');
    menuToggle.classList.toggle('active');
    document.body.classList.toggle('menu-open');
  });
}

/**
 * Smooth Scrolling for Anchor Links
 */
function initSmoothScrolling() {
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      e.preventDefault();
      
      const targetId = this.getAttribute('href');
      const targetElement = document.querySelector(targetId);
      
      if (targetElement) {
        window.scrollTo({
          top: targetElement.offsetTop - 80,
          behavior: 'smooth'
        });
        
        // Update URL without jumping
        history.pushState(null, null, targetId);
      }
    });
  });
}
// =============================================
//  UI Enhancements
// =============================================

/**
 * Tooltip System
 */
function initTooltips() {
  const tooltipTriggers = document.querySelectorAll('[data-tooltip]');
  
  // Create tooltip element
  const tooltip = document.createElement('div');
  tooltip.className = 'tooltip';
  document.body.appendChild(tooltip);
  
  tooltipTriggers.forEach(trigger => {
    trigger.addEventListener('mouseenter', showTooltip);
    trigger.addEventListener('mouseleave', hideTooltip);
    trigger.addEventListener('mousemove', moveTooltip);
  });
  
  function showTooltip(e) {
    const content = e.target.dataset.tooltip;
    tooltip.textContent = content;
    tooltip.style.opacity = '1';
  }
  
  function hideTooltip() {
    tooltip.style.opacity = '0';
  }
  
  function moveTooltip(e) {
    tooltip.style.left = `${e.clientX + 15}px`;
    tooltip.style.top = `${e.clientY + 15}px`;
  }
}

/**
 * Dark Mode Toggle
 */
function initDarkModeToggle() {
  const toggle = document.getElementById('dark-mode-toggle');
  if (!toggle) return;
  
  // Check for saved preference
  if (localStorage.getItem('darkMode') === 'enabled') {
    document.body.classList.add('dark-mode');
    toggle.checked = true;
  }
  
  toggle.addEventListener('change', (e) => {
    if (e.target.checked) {
      document.body.classList.add('dark-mode');
      localStorage.setItem('darkMode', 'enabled');
    } else {
      document.body.classList.remove('dark-mode');
      localStorage.setItem('darkMode', 'disabled');
    }
  });
}

// =============================================
//  Performance Optimizations
// =============================================

/**
 * Lazy Loading for Images
 */
function initLazyLoading() {
  const lazyImages = document.querySelectorAll('img[data-src]');
  
  if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.src = img.dataset.src;
          img.removeAttribute('data-src');
          imageObserver.unobserve(img);
        }
      });
    });
    
    lazyImages.forEach(img => imageObserver.observe(img));
  } else {
    // Fallback for older browsers
    lazyImages.forEach(img => {
      img.src = img.dataset.src;
    });
  }
}

/**
 * Back to Top Button
 */
function initBackToTop() {
  const btn = document.querySelector('.back-to-top');
  if (!btn) return;
  
  window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
      btn.classList.add('visible');
    } else {
      btn.classList.remove('visible');
    }
  });
  
  btn.addEventListener('click', () => {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });
}

// =============================================
//  Analytics & Error Tracking
// =============================================
function initAnalytics() {
  window.addEventListener('error', (e) => {
    if (window.ga) {
      ga('send', 'exception', {
        exDescription: `Error: ${e.message} at ${e.filename}:${e.lineno}`,
        exFatal: false
      });
    }
  });
  
  // Outbound link tracking
  document.body.addEventListener('click', (e) => {
    const link = e.target.closest('a');
    if (link && link.href && !link.href.includes(window.location.hostname)) {
      if (window.ga) {
        ga('send', 'event', 'Outbound Link', 'click', link.href);
      }
    }
  });
}

// =============================================
//  Utility Functions
// =============================================

/**
 * Debounce function for performance
 */
function debounce(func, wait = 100) {
  let timeout;
  return function(...args) {
    clearTimeout(timeout);
    timeout = setTimeout(() => {
      func.apply(this, args);
    }, wait);
  };
}

/**
 * Throttle function for scroll/resize events
 */
function throttle(func, limit = 100) {
  let lastFunc;
  let lastRan;
  return function() {
    const context = this;
    const args = arguments;
    if (!lastRan) {
      func.apply(context, args);
      lastRan = Date.now();
    } else {
      clearTimeout(lastFunc);
      lastFunc = setTimeout(function() {
        if ((Date.now() - lastRan) >= limit) {
          func.apply(context, args);
          lastRan = Date.now();
        }
      }, limit - (Date.now() - lastRan));
    }
  };
}
function togglePassword(id) {
  const field = document.getElementById(id);
  if (field.type === "password") {
    field.type = "text";
  } else {
    field.type = "password";
  }
}
document.addEventListener("DOMContentLoaded", function () {
  const adminLabel = document.getElementById("adminLabel");

  if (adminLabel) {
    adminLabel.addEventListener("click", function () {
      alert("Redirecting to Admin Panel...");
      window.location.href = "admin.php"; 
    });
  }
});
