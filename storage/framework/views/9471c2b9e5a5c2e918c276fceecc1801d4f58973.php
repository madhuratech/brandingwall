
<?php $__env->startSection('content'); ?>
    <div class="container py-5">
        <!-- Hero Section -->
        <?php if($banner): ?>
            <div class="banner-container mb-4">
                 <a href="<?php echo e($banner->redirect_url); ?>" target="_blank"><img src="<?php echo e(\App\Services\ImageUploadService::resolveUrl($banner->image)); ?>" alt="<?php echo e($banner->title); ?>"
                    class="img-fluid rounded-3"></a>
            </div>
        <?php endif; ?>
        <div class="flash-sale-hero text-center mb-4">
            <h1 class="display-5 fw-bold mb-3">Flash Sales</h1>
            <p class="lead text-muted">Limited-time offers with exclusive discounts</p>
        </div>

        <!-- Highly Visible Search Section -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="search-hero-section">

                    <form id="search-form" method="GET" action="<?php echo e(route('user.flashsales.index')); ?>">
                        <!-- Location Filter -->
                        <div class="mb-3">
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-map-marker-alt text-danger"></i>
                                </span>
                                <input type="text"
                                       name="location"
                                       id="location-input"
                                       class="form-control border-start-0"
                                       placeholder="Enter your location (e.g. R.S.Puram, Saibaba Colony...)"
                                        value="<?php echo e(request('location') ?: $autoLocation ?? ''); ?>"
                                       autocomplete="off"
                                       style="border: 1px solid #ced4da; font-size:15px;">
                                <?php if(request('location')): ?>
                                    <button type="button" id="clear-location" class="btn btn-outline-secondary">
                                        <i class="fas fa-times"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                            <!-- Location suggestions dropdown -->
                            <div id="location-suggestions" class="list-group position-absolute w-100 shadow-sm" style="z-index:1000;display:none;max-height:220px;overflow-y:auto;"></div>
                            <button type="button" id="change-location-btn" class="btn btn-outline-danger btn-sm mt-2">
                                <i class="fas fa-map-marker-alt me-1"></i> Change Location
                            </button>
                        </div>

                        <div class="search-container-wrapper" style="position:relative;">
                            <div class="input-group input-group-lg mega-search-input-group">
                                <input type="text"
                                       name="search"
                                       id="search-input"
                                       class="form-control search-main-input"
                                       placeholder="chicken, pants,t-shirts etc..."
                                       value="<?php echo e(request('search')); ?>"
                                       autocomplete="off" style="border: 1px solid;
                                         border-radius: inherit;font-size:16px;">
                                <?php if(request('search')): ?>
                                    <button type="button"
                                            id="clear-search"
                                            class="btn clear-search-mega-btn">
                                        <i class="fas fa-times"></i>
                                        <span class="clear-text">Clear</span>
                                    </button>
                                <?php endif; ?>
                                <button type="submit" class="btn btn-primary mega-search-btn">
                                    <span class="search-btn-text">Search</span>
                                </button>
                            </div>
                        </div>

                        <!-- Active Filters Indicator -->
                        <?php if(request('search') || request('location') || $autoLocation): ?>
                        <div class="active-search-mega mt-4">
                            <div class="d-flex align-items-center justify-content-between bg-white rounded p-3 shadow-sm flex-wrap gap-2">
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <i class="fas fa-filter text-primary me-2"></i>
                                    <?php if(request('location') ?: $autoLocation): ?>
                                        <span class="badge bg-danger px-3 py-2">
                                            <i class="fas fa-map-marker-alt me-1"></i> <?php echo e(request('location') ?: $autoLocation); ?>

                                        </span>
                                    <?php endif; ?>
                                    <?php if(request('search')): ?>
                                        <span class="text-dark">Results for: <strong class="text-primary">"<?php echo e(request('search')); ?>"</strong></span>
                                    <?php endif; ?>
                                </div>
                                <a href="<?php echo e(route('user.flashsales.index')); ?>"
                                   class="btn btn-sm btn-outline-danger clear-all-mega-btn">
                                    <i class="fas fa-times me-1"></i> Clear All
                                </a>
                                <?php if($autoLocation && !request('location')): ?>
                                    <button type="button" id="change-location-btn-inline" class="btn btn-sm btn-outline-primary ms-2">
                                        <i class="fas fa-map-marker-alt me-1"></i> Change Location
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Hidden zones data for JS autocomplete -->
        <script>
            const zones = <?php echo json_encode($zones->pluck('zone_name'), 15, 512) ?>;
        </script>

        <!-- Active Sales Grid -->
        <div class="row g-4" id="flash-sales-container">
            <?php echo $__env->make('user.flashsales.partials.sales-grid', ['flashSales' => $flashSales], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

        <!-- Loading Indicator -->
        <div id="loading-indicator" class="text-center py-4" style="display: none;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading more flash sales...</p>
        </div>

        <!-- No More Results -->
        <div id="no-more-results" class="text-center py-4" style="display: none;">
            <p class="text-muted">No more flash sales to load.</p>
        </div>
    </div>
<?php $__env->stopSection(); ?>



<?php echo $__env->yieldPushContent('scripts'); ?>
   <script>
    document.addEventListener('DOMContentLoaded', function() {
        let currentPage = 1;
        let isLoading = false;
        let hasMore = <?php echo e($flashSales->hasMorePages() ? 'true' : 'false'); ?>;
        let currentSearch = '<?php echo e(request('search')); ?>';
        let currentLocation = '<?php echo e(request('location')); ?>';
        let autoLocation = '<?php echo e($autoLocation ?? ''); ?>';

        // Auto-submit when location was resolved from session (popup selection)
        if (autoLocation && !currentLocation) {
            document.getElementById('search-form').submit();
        }

        // Change Location buttons
        document.querySelectorAll('[id^="change-location-btn"]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var modal = document.getElementById('zoneModalToggle');
                if (modal) {
                    if (typeof bootstrap !== 'undefined') {
                        var bsModal = new bootstrap.Modal(modal);
                        bsModal.show();
                    } else if (typeof $ !== 'undefined') {
                        $('#zoneModalToggle').modal('show');
                    }
                }
            });
        });

        // --- Location Autocomplete ---
        const locationInput = document.getElementById('location-input');
        const suggestionsBox = document.getElementById('location-suggestions');
        const clearLocationBtn = document.getElementById('clear-location');

        if (locationInput) {
            locationInput.addEventListener('input', function() {
                const val = this.value.trim().toLowerCase();
                suggestionsBox.innerHTML = '';
                if (val.length < 2) { suggestionsBox.style.display = 'none'; return; }

                const matches = zones.filter(z => z.toLowerCase().includes(val)).slice(0, 10);
                if (matches.length === 0) { suggestionsBox.style.display = 'none'; return; }

                matches.forEach(zone => {
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'list-group-item list-group-item-action';
                    item.innerHTML = '<i class="fas fa-map-marker-alt text-danger me-2"></i>' + zone;
                    item.addEventListener('click', function() {
                        locationInput.value = zone;
                        suggestionsBox.style.display = 'none';
                        // Full page submit so banner re-renders for new location
                        document.getElementById('search-form').submit();
                    });
                    suggestionsBox.appendChild(item);
                });
                suggestionsBox.style.display = 'block';
            });

            document.addEventListener('click', function(e) {
                if (!locationInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
                    suggestionsBox.style.display = 'none';
                }
            });
        }

        if (clearLocationBtn) {
            clearLocationBtn.addEventListener('click', function() {
                locationInput.value = '';
                // Full page submit so banner resets too
                document.getElementById('search-form').submit();
            });
        }

        // Initialize countdown timers
        initializeCountdowns();

        // Quick search tips functionality
        document.querySelectorAll('.quick-tip').forEach(tip => {
            tip.addEventListener('click', function() {
                const searchText = this.textContent.trim();
                document.getElementById('search-input').value = searchText;
                currentSearch = searchText;
                currentPage = 1;
                hasMore = true;
                loadFlashSales(true);
            });
        });

        // Search input functionality
        const searchInput = document.getElementById('search-input');
        const clearSearchBtn = document.getElementById('clear-search');

        searchInput.addEventListener('input', function() {
            const value = this.value.trim();
            
            // Show/hide clear button
            if (value && !clearSearchBtn) {
                addClearButton();
            }
        });

        // Clear search button
        if (clearSearchBtn) {
            clearSearchBtn.addEventListener('click', function() {
                searchInput.value = '';
                searchInput.focus();
                this.remove();
            });
        }

        // Search form submission
        document.getElementById('search-form').addEventListener('submit', function(e) {
            e.preventDefault();
            currentSearch = searchInput.value.trim();
            currentLocation = locationInput ? locationInput.value.trim() : '';
            currentPage = 1;
            hasMore = true;
            loadFlashSales(true);
        });

        // Infinite scroll
        window.addEventListener('scroll', function() {
            if (isLoading || !hasMore) return;

            const scrollPosition = window.innerHeight + window.scrollY;
            const pageHeight = document.documentElement.scrollHeight;
            const threshold = 380;

            if (scrollPosition >= pageHeight - threshold) {
                loadFlashSales();
            }
        });

        function addClearButton() {
            const inputGroup = document.querySelector('.mega-search-input-group');
            if (!document.getElementById('clear-search')) {
                const clearBtn = document.createElement('button');
                clearBtn.type = 'button';
                clearBtn.id = 'clear-search';
                clearBtn.className = 'btn clear-search-mega-btn';
                clearBtn.innerHTML = '<i class="fas fa-times"></i><span class="clear-text">Clear</span>';
                
                clearBtn.addEventListener('click', function() {
                    searchInput.value = '';
                    searchInput.focus();
                    this.remove();
                });

                // Insert before the search button
                const searchBtn = inputGroup.querySelector('.mega-search-btn');
                inputGroup.insertBefore(clearBtn, searchBtn);
            }
        }

        function loadFlashSales(reset = false) {
            if (isLoading) return;

            isLoading = true;
            document.getElementById('loading-indicator').style.display = 'block';
            document.getElementById('no-more-results').style.display = 'none';

            const nextPage = reset ? 1 : currentPage + 1;
            const url = new URL('<?php echo e(route('user.flashsales.index')); ?>');
            url.searchParams.set('page', nextPage);
            if (currentSearch) {
                url.searchParams.set('search', currentSearch);
            }
            if (currentLocation) {
                url.searchParams.set('location', currentLocation);
            }

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.text();
            })
            .then(html => {
                if (reset) {
                    document.getElementById('flash-sales-container').innerHTML = html;
                    currentPage = 1;
                } else {
                    document.getElementById('flash-sales-container').insertAdjacentHTML('beforeend', html);
                    currentPage = nextPage;
                }

                const hasItems = html.trim().length > 0;
                if (!hasItems || html.includes('no-flash-sales-found')) {
                    hasMore = false;
                    document.getElementById('no-more-results').style.display = 'block';
                } else {
                    hasMore = true;
                }

                initializeCountdowns();
            })
            .catch(error => {
                console.error('Error loading flash sales:', error);
                hasMore = false;
                document.getElementById('no-more-results').style.display = 'block';
            })
            .finally(() => {
                isLoading = false;
                document.getElementById('loading-indicator').style.display = 'none';
            });
        }

        function initializeCountdowns() {
            document.querySelectorAll('.flash-sale-card').forEach(function(card) {
                if (card.hasAttribute('data-countdown-initialized')) {
                    return;
                }

                const countdownElement = card.querySelector('.sale-countdown');
                const offerEndTime = card.dataset.endDate;

                if (!offerEndTime || !countdownElement) return;

                const today = new Date();
                const [hours, minutes, seconds] = offerEndTime.split(':');
                
                const endDate = new Date(
                    today.getFullYear(),
                    today.getMonth(),
                    today.getDate(),
                    parseInt(hours),
                    parseInt(minutes),
                    parseInt(seconds)
                );

                // Declare timer variable in the outer function scope
                let timer;

                function updateCountdown() {
                    const now = new Date();
                    const diff = endDate - now;

                    if (diff <= 0) {
                        countdownElement.innerHTML = '<div class="alert alert-danger py-1 mb-0">Sale Ended</div>';
                        const viewDealBtn = card.querySelector('a.btn');
                        if (viewDealBtn) {
                            viewDealBtn.classList.add('disabled');
                        }
                        if (timer) {
                            clearInterval(timer);
                        }
                        return;
                    }

                    const hoursLeft = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutesLeft = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    const secondsLeft = Math.floor((diff % (1000 * 60)) / 1000);

                    const items = countdownElement.querySelectorAll('.countdown-item');
                    if (items.length >= 4) {
                        items[0].querySelector('.countdown-value').textContent = '00';
                        items[1].querySelector('.countdown-value').textContent = String(hoursLeft).padStart(2, '0');
                        items[2].querySelector('.countdown-value').textContent = String(minutesLeft).padStart(2, '0');
                        items[3].querySelector('.countdown-value').textContent = String(secondsLeft).padStart(2, '0');
                    }
                }

                updateCountdown();
                timer = setInterval(updateCountdown, 1000);
                
                card.setAttribute('data-countdown-initialized', 'true');
            });
        }
    });
</script>
<?php echo $__env->make('user.layouts.layout', ['visible' => true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/flashsales/index.blade.php ENDPATH**/ ?>