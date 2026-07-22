

<?php $__env->startSection('content'); ?>
<?php $__env->startPush('styles'); ?>
<style>
    :root {
        --primary-color: #4a6cf7;
        --secondary-color: #6b7cff;
        --accent-color: #ff6b6b;
        --light-color: #f8f9fa;
        --dark-color: #343a40;
        --gray-color: #6c757d;
        --border-radius: 12px;
        --box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        --transition: all 0.3s ease;
    }

    .bg-link-water {
        background-color: #f5f7fb !important;
    }

    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        padding: 50px 20px;
        color: white;
        margin-bottom: 30px;
    }

    .hero-content {
        max-width: 800px;
        margin: 0 auto;
    }

    .hero-search-form {
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 20px;
        align-items: end;
    }

    .hero-form-group {
        display: flex;
        flex-direction: column;
    }

    .hero-label {
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .hero-input {
        padding: 12px 15px;
        border: 1px solid rgba(255, 255, 255, 0.8);
        border-radius: 8px;
        background-color: rgba(255, 255, 255, 0.2);
        color: white;
        transition: var(--transition);
    }

    .hero-input::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }

    .hero-input:focus {
        outline: none;
        background-color: rgba(255, 255, 255, 0.4);
        border-color: white;
    }

    .btn-primary {
        background-color: white;
        color: var(--primary-color);
        border: none;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 45px;
    }

    .btn-primary:hover {
        background-color: #f0f0f0;
        transform: translateY(-2px);
    }

    /* Newsfeed Container */
    .newsfeed_container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .page-content.p-0 {
        padding: 0 !important;
    }

    /* Block Box & Post Cards */
    .block-box {
        background: white;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        overflow: hidden;
        margin-bottom: 25px;
        transition: var(--transition);
        border: 1px solid rgba(0,0,0,0.05);
    }

    .block-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .post-view {
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    /* Post Header */
    .post-header {
        padding: 18px 20px;
        border-bottom: 1px solid #eee;
        background-color: var(--light-color);
    }

    .user-title {
        font-weight: 600;
        margin-bottom: 5px;
    }

    .user-title a {
        color: var(--primary-color);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .user-title a:hover {
        text-decoration: underline;
    }

    .entry-meta {
        display: flex;
        gap: 15px;
        padding: 0;
        margin: 0;
        list-style: none;
        font-size: 0.85rem;
        color: var(--gray-color);
    }

    .entry-meta li {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* Post Body */
    .post-body {
        padding: 20px;
        flex-grow: 1;
    }

    .post-body h5 {
        font-weight: 700;
        margin-bottom: 12px;
        color: var(--dark-color);
        line-height: 1.4;
        font-size: 1.2rem;
    }

    .post-body h5 a {
        color: inherit;
        text-decoration: none;
        transition: var(--transition);
    }

    .post-body h5 a:hover {
        color: var(--primary-color);
    }

    .post-body p {
        color: #555;
        margin-bottom: 15px;
    }

    .post-body a[target="_blank"] {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background-color: #f0f4ff;
        padding: 8px 15px;
        border-radius: 20px;
        color: var(--primary-color);
        text-decoration: none;
        font-size: 0.9rem;
        margin-right: 10px;
        margin-bottom: 10px;
        transition: var(--transition);
        border: 1px solid rgba(74, 108, 247, 0.2);
    }

    .post-body a[target="_blank"]:hover {
        background-color: #e1e8ff;
        color: var(--secondary-color);
        transform: translateY(-2px);
    }

    /* Media Styles */
    .post-img {
        margin: 15px 0;
        border-radius: var(--border-radius);
        overflow: hidden;
    }

    .post-img img {
        width: 100%;
        height: auto;
        object-fit: cover;
        transition: var(--transition);
    }

    .post-img:hover img {
        transform: scale(1.03);
    }

    .post-img-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 8px;
        padding: 0;
        margin: 15px 0;
        list-style: none;
    }

    .post-img-list li {
        border-radius: var(--border-radius);
        overflow: hidden;
        aspect-ratio: 1;
    }

    .post-img-list img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .post-img-list li:hover img {
        transform: scale(1.05);
    }

    /* Post Meta */
    .post-meta-wrap {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-top: 1px solid #eee;
        margin: 15px 0;
        font-size: 0.9rem;
        color: var(--gray-color);
    }

    .post-meta {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .post-reaction {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .reaction-icon {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f0f2f5;
    }

    .reaction-icon img {
        width: 16px;
        height: 16px;
    }

    /* Post Footer */
    .post-footer {
        padding: 15px 20px;
        border-top: 1px solid #eee;
        background-color: #fafafa;
    }

    .post-footer ul {
        display: flex;
        justify-content: space-around;
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .post-footer li {
        flex: 1;
        text-align: center;
    }

    .post-footer a {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        color: var(--gray-color);
        text-decoration: none;
        padding: 8px 5px;
        border-radius: 6px;
        transition: var(--transition);
        font-weight: 500;
    }

    .post-footer a:hover {
        background-color: #f0f2f5;
        color: var(--primary-color);
    }

    .post-share {
        position: relative;
    }

    .share-list {
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: white;
        box-shadow: var(--box-shadow);
        border-radius: var(--border-radius);
        padding: 10px;
        display: none;
        grid-template-columns: repeat(4, 1fr);
        gap: 8px;
        margin-bottom: 10px;
        z-index: 10;
        width: max-content;
    }

    .share-list.show {
        display: grid;
    }

    .share-list li {
        text-align: center;
    }

    .share-list a {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        transition: var(--transition);
    }

    .share-list a:hover {
        transform: scale(1.1);
    }

    .color-fb {
        background-color: #3b5998;
    }

    .color-twitter {
        background-color: #1da1f2;
    }

    .color-linkedin {
        background-color: #0077b5;
    }

    .color-whatsapp {
        background-color: #25d366;
    }

    /* Load More Button */
    .load-more-btn {
        text-align: center;
        margin-top: 30px;
    }

    .load-more-btn .item-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background-color: var(--primary-color);
        color: white;
        padding: 12px 24px;
        border-radius: 30px;
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        border: none;
    }

    .load-more-btn .item-btn:hover {
        background-color: var(--secondary-color);
        color: white;
        transform: translateY(-2px);
    }

    /* Search Loader */
    .search-loader {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 9999;
        background: white;
        padding: 30px;
        border-radius: var(--border-radius);
        box-shadow: var(--box-shadow);
        text-align: center;
    }

    .search-loader .spinner {
        width: 50px;
        height: 50px;
        border: 5px solid #f3f3f3;
        border-top: 5px solid var(--primary-color);
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 15px;
    }

    .search-loader p {
        margin: 0;
        color: var(--dark-color);
        font-weight: 600;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 9998;
    }

    /* Newsfeed Banner */
    .newsfeed-banner {
        background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
        color: white;
        padding: 30px;
        border-radius: var(--border-radius);
        margin: 40px 0;
        position: relative;
        overflow: hidden;
    }

    .newsfeed-banner .media {
        display: flex;
        align-items: center;
        gap: 20px;
        position: relative;
        z-index: 2;
    }

    .item-icon {
        font-size: 3rem;
        opacity: 0.8;
    }

    .item-title {
        font-size: 1.8rem;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .animation-img {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .animation-img li {
        position: absolute;
    }

    .animation-img li:first-child {
        top: 20px;
        right: 20px;
    }

    .animation-img li:last-child {
        bottom: 0;
        right: 100px;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .hero-search-form {
            grid-template-columns: 1fr;
        }
        
        .post-img-list {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .post-meta-wrap {
            flex-direction: column;
            gap: 10px;
        }
        
        .post-footer ul {
            flex-direction: column;
            gap: 5px;
        }
        
        .post-footer li {
            text-align: left;
        }
        
        .hero-section {
            padding: 30px 15px;
        }
        
        .newsfeed_container {
            padding: 15px;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<!-- Add Loader and Overlay HTML -->
<div class="overlay"></div>
<div class="search-loader">
    <div class="spinner"></div>
    <p>Searching Articles...</p>
</div>

<!-- Banner Section -->
<section class="hero-section">
    <div class="hero-content">
        <form id="newsfeed-search-form" method="GET" class="hero-search-form">
            <div class="hero-form-group">
                <label for="keyword-search" class="hero-label">Search Articles</label>
                <input type="text" id="keyword-search" name="keyword" class="hero-input" 
                       placeholder="Enter keywords" value="<?php echo e(request('keyword')); ?>" required>
            </div>
            <div class="hero-form-group">
                <label for="location-search" class="hero-label">Search by Location</label>
                <input type="text" id="location-search" name="location" class="hero-input" 
                       placeholder="Enter location" value="<?php echo e(request('location')); ?>" required>
            </div>
            <button type="submit" class="btn-primary">
                <i class="fas fa-search"></i> Search
            </button>
        </form>
    </div>
</section>

<!-- Page Content -->
<div class="">
    <div class="container-fluid newsfeed_container">
        <div class="row" id="article-result">
            <?php echo $__env->make('user.news-feed.result', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>

        <!-- Banner Area -->
        <div class="newsfeed-banner">
            <div class="media">
                <div class="item-icon">
                    <i class="icofont-megaphone-alt"></i>
                </div>
                <div class="media-body">
                    <h3 class="item-title">Members Newsfeed</h3>
                    <p>Check what your friends have been up to!</p>
                </div>
            </div>
            <ul class="animation-img">
                <li data-sal="slide-down" data-sal-duration="800" data-sal-delay="400">
                    <img src="<?php echo e(asset('assets/user/media/banner/shape_7.png')); ?>" alt="shape">
                </li>
                <li data-sal="slide-up" data-sal-duration="500">
                    <img src="<?php echo e(asset('assets/user/media/banner/people_2.png')); ?>" alt="shape">
                </li>
            </ul>
        </div>
    </div>
</div>

<?php $__env->startPush('script'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize page styling
        if(!$('body').hasClass('bg-link-water')) {
            $('body').addClass('bg-link-water');
        }

        // Search form submission with AJAX
        $('#newsfeed-search-form').on('submit', function(e) {
            e.preventDefault();
            console.log('Search form submitted');
            
            // Show loader and overlay
            $('.overlay').show();
            $('.search-loader').show();
            
            const formData = $(this).serialize();
            console.log('Form data:', formData);
            
            $.ajax({
                url: "<?php echo e(URL::to('news-feed')); ?>",
                type: "GET",
                data: formData,
                success: function(response) {
                    console.log('Search successful, updating results');
                    $('#article-result').html(response.html);
                },
                error: function(xhr, status, error) {
                    console.error('Search error:', error);
                    console.error('Response:', xhr.responseText);
                    alert('An error occurred during search. Please try again.');
                },
                complete: function() {
                    console.log('Search request completed');
                    // Hide loader when request is complete
                    $('.overlay').hide();
                    $('.search-loader').hide();
                }
            });
        });

        // Share button functionality
        $(document).on('click', '.share-btn', function() {
            $(this).siblings('.share-list').toggleClass('show');
        });

        // Close share options when clicking elsewhere
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.post-share').length) {
                $('.share-list').removeClass('show');
            }
        });

        // Input focus effects
        $('.hero-input').on('focus', function() {
            $(this).css({
                'backgroundColor': 'rgba(255, 255, 255, 0.4)',
                'borderColor': '#fff'
            });
        }).on('blur', function() {
            $(this).css({
                'backgroundColor': 'rgba(255, 255, 255, 0.2)',
                'borderColor': 'rgba(255, 255, 255, 0.8)'
            });
        });

        // Prevent form submission on enter key
        $('#keyword-search, #location-search').on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                $('#newsfeed-search-form').submit();
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.layout', ['visible' => true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/news-feed/index.blade.php ENDPATH**/ ?>