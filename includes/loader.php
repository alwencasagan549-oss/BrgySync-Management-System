<!-- Premium Loading Screen -->
<div id="globalLoader" class="loader-overlay">
    <div class="loader-backdrop"></div>
    <div class="loader-content">
        <!-- Animated Logo/Emblem -->
        <div class="loader-emblem">
            <img src="/bs/assets/images/logo.png" alt="Logo" class="loader-logo-img">
        </div>
        
        <!-- Pulsing Title -->
        <h2 class="loader-title">BrgySync</h2>
        
        <!-- Custom Animated Spinner (matches gradients) -->
        <div class="loader-spinner">
            <div class="spinner-ring"></div>
            <div class="spinner-ring"></div>
            <div class="spinner-ring"></div>
        </div>
        
        <!-- Loading Text -->
        <p class="loader-text">Loading your dashboard<span class="loader-dots"></span></p>
    </div>
</div>

<script>
// Premium Loader Handler
(function() {
    const loader = document.getElementById('globalLoader');
    
    // Hide loader when page is fully loaded
    window.addEventListener('load', function() {
        if (loader) {
            // Small delay to ensure smooth transition
            setTimeout(() => {
                loader.classList.add('fade-out');
                
                // Optional: Remove from DOM after animation
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 600);
            }, 300);
        }
    });
    
    // Fallback: if load event doesn't fire within 5 seconds, hide anyway
    setTimeout(() => {
        if (loader && !loader.classList.contains('fade-out')) {
            loader.classList.add('fade-out');
            setTimeout(() => loader.style.display = 'none', 600);
        }
    }, 5000);
})();
</script>

