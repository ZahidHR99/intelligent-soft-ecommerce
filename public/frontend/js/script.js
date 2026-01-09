
        document.addEventListener('DOMContentLoaded', function () {
            // For ALL horizontal scrollers that have left/right buttons nearby
            function setupDynamicScrollers() {
                // Product carousels
                document.querySelectorAll('.product-carousel-section').forEach(function(section) {
                    var leftBtn = section.querySelector('.carousel-arrow-left');
                    var rightBtn = section.querySelector('.carousel-arrow-right');
                    var scrollWrapper = section.querySelector('.horizontal-scroll-wrapper');
                    if (!leftBtn || !rightBtn || !scrollWrapper) return;

                    // Find the first .product-card and measure its true width (+margin)
                    var card = scrollWrapper.querySelector('.product-card');
                    var scrollAmount = 250+16; // fallback if couldn't measure

                    if (card) {
                        var cardRect = card.getBoundingClientRect();
                        // Try to get the real margin-right (assuming 'marginRight' is set inline or in CSS)
                        var style = window.getComputedStyle(card);
                        var mr = parseFloat(style.marginRight) || 0;
                        scrollAmount = Math.round(cardRect.width + mr);
                    }

                    leftBtn.addEventListener('click', function () {
                        scrollWrapper.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
                    });
                    rightBtn.addEventListener('click', function () {
                        scrollWrapper.scrollBy({ left: scrollAmount, behavior: 'smooth' });
                    });
                });
                // Category carousels
                document.querySelectorAll('.category-carousel-section').forEach(function(section) {
                    var leftBtn = section.querySelector('.category-carousel-arrow-left');
                    var rightBtn = section.querySelector('.category-carousel-arrow-right');
                    var scrollWrapper = section.querySelector('.category-horizontal-scroll-wrapper');
                    if (!leftBtn || !rightBtn || !scrollWrapper) return;

                    var catItem = scrollWrapper.querySelector('.category-item');
                    var scrollAmount = 180+16; // fallback if couldn't measure

                    if (catItem) {
                        var catRect = catItem.getBoundingClientRect();
                        var style = window.getComputedStyle(catItem);
                        var mr = parseFloat(style.marginRight) || 0;
                        var ml = parseFloat(style.marginLeft) || 0;
                        scrollAmount = Math.round(catRect.width + mr + ml);
                    }
                    leftBtn.addEventListener('click', function () {
                        scrollWrapper.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
                    });
                    rightBtn.addEventListener('click', function () {
                        scrollWrapper.scrollBy({ left: scrollAmount, behavior: 'smooth' });
                    });
                });
            }
            setupDynamicScrollers();
        });


