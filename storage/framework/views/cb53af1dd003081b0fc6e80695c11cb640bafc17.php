
<?php $__env->startSection('content'); ?>

<style>
    :root {
        --primary-color: #4361ee;
        --primary-light: rgba(67, 97, 238, 0.1);
        --secondary-color: #3a0ca3;
        --accent-color: #f72585;
        --light-bg: #f8f9fa;
        --dark-text: #212529;
        --light-text: #f8f9fa;
        --border-radius: 16px;
        --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }
    
    .premium-container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1.5rem;
    }
    
    .banner-container {
        border-radius: var(--border-radius);
        overflow: hidden;
        margin-bottom: 2.5rem;
        box-shadow: var(--box-shadow);
        position: relative;
        height: 280px;
    }
    
    .banner-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .banner-container:hover img {
        transform: scale(1.02);
    }
    
    .banner-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
        padding: 2rem;
        color: white;
    }
    
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        position: relative;
    }
    
    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--secondary-color);
        margin: 0;
        position: relative;
        display: inline-block;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }
    
    .total-count {
        background: white;
        padding: 0.5rem 1.2rem;
        border-radius: 50px;
        box-shadow: var(--card-shadow);
        font-weight: 600;
        color: var(--primary-color);
        display: flex;
        align-items: center;
    }
    
    .total-count .badge {
        margin-left: 8px;
        background: var(--primary-color);
    }
    
    .premium-table-container {
        background: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--box-shadow);
        position: relative;
        margin-bottom: 3rem;
    }
    
    .table-header {
        padding: 1.5rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .search-box {
        position: relative;
        width: 300px;
    }
    
    .search-box input {
        width: 100%;
        padding: 0.7rem 1rem 0.7rem 2.5rem;
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 50px;
        font-size: 0.9rem;
        transition: var(--transition);
    }
    
    .search-box input:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px var(--primary-light);
    }
    
    .search-box::before {
        content: '\f002';
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(0, 0, 0, 0.3);
    }
    
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .highlight-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 0.95rem;
    }
    
    .highlight-table thead {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
    }
    
    .highlight-table th {
        padding: 1.25rem 1.5rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.8rem;
        text-align: left;
        position: relative;
    }
    
    .highlight-table th:after {
        content: '';
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 1px;
        height: 20px;
        background: rgba(255, 255, 255, 0.2);
    }
    
    .highlight-table th:last-child:after {
        display: none;
    }
    
    .highlight-table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .highlight-table tbody tr:last-child td {
        border-bottom: none;
    }
    
    .highlight-row {
        transition: var(--transition);
    }
    
    .highlight-row:hover {
        background-color: rgba(67, 97, 238, 0.05);
        transform: translateX(5px);
    }
    
    .serial-number {
        font-weight: 700;
        color: var(--secondary-color);
        font-size: 1.1rem;
        position: relative;
        padding-left: 1.5rem;
    }
    
    .serial-number:before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--primary-color);
    }
    
    .company-logo-container {
        position: relative;
        width: 60px;
        height: 60px;
    }
    
    .company-logo {
        width: 100%;
        height: 100%;
        border-radius: 12px;
        object-fit: cover;
        border: 1px solid white;
        box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
        transition: var(--transition);
        position: relative;
        z-index: 2;
    }
    
    .company-logo-bg {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        opacity: 0;
        transition: var(--transition);
    }
    
    .highlight-row:hover .company-logo {
        transform: scale(1.05);
    }
    
    .highlight-row:hover .company-logo-bg {
        opacity: 0.2;
        transform: scale(1.1);
    }
    
    .company-name {
        font-weight: 600;
        color: var(--dark-text);
        transition: var(--transition);
        display: inline-block;
        position: relative;
    }
    
    .company-name:after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: var(--primary-color);
        transition: var(--transition);
    }
    
    .highlight-row:hover .company-name {
        color: var(--primary-color);
    }
    
    .highlight-row:hover .company-name:after {
        width: 100%;
    }
    
    .view-link {
        display: inline-flex;
        align-items: center;
        color: var(--primary-color);
        font-weight: 500;
        transition: var(--transition);
    }
    
    .view-link i {
        margin-left: 5px;
        transition: var(--transition);
    }
    
    .highlight-row:hover .view-link {
        color: var(--accent-color);
    }
    
    .highlight-row:hover .view-link i {
        transform: translateX(3px);
    }
    
    /* Floating action button */
    .fab {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 5px 20px rgba(67, 97, 238, 0.3);
        cursor: pointer;
        z-index: 100;
        transition: var(--transition);
    }
    
    .fab:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
    }
    
    /* Responsive adjustments */
    @media (max-width: 992px) {
        .banner-container {
            height: 220px;
        }
        
        .page-title {
            font-size: 1.5rem;
        }
        
        .search-box {
            width: 250px;
        }
    }
    
    @media (max-width: 768px) {
        .premium-container {
            padding: 0 1rem;
        }
        
        .banner-container {
            height: 180px;
            margin-bottom: 1.5rem;
        }
        
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }
        
        .total-count {
            margin-top: 1rem;
        }
        
        .table-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .search-box {
            width: 100%;
            margin-top: 1rem;
        }
        
        .highlight-table th,
        .highlight-table td {
            padding: 1rem;
        }
        
        .company-logo-container {
            width: 50px;
            height: 50px;
        }
    }
    
    @media (max-width: 576px) {
        .banner-container {
            height: 150px;
        }
        
        .page-title {
            font-size: 1.3rem;
        }
        
        .highlight-table th,
        .highlight-table td {
            padding: 0.75rem;
            font-size: 0.85rem;
        }
        
        .company-logo-container {
            width: 40px;
            height: 40px;
        }
    }
    
    /* Animations */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }
    
    .banner-container {
        animation: fadeInUp 0.6s ease forwards;
    }
    
    .page-header {
        animation: fadeInUp 0.6s ease 0.2s forwards;
        opacity: 0;
    }
    
    .premium-table-container {
        animation: fadeInUp 0.6s ease 0.4s forwards;
        opacity: 0;
    }
    
    .highlight-table tbody tr {
        animation: fadeInUp 0.5s ease forwards;
        opacity: 0;
    }
    
    .highlight-table tbody tr:nth-child(1) { animation-delay: 0.5s; }
    .highlight-table tbody tr:nth-child(2) { animation-delay: 0.6s; }
    .highlight-table tbody tr:nth-child(3) { animation-delay: 0.7s; }
    .highlight-table tbody tr:nth-child(4) { animation-delay: 0.8s; }
    .highlight-table tbody tr:nth-child(5) { animation-delay: 0.9s; }
    .highlight-table tbody tr:nth-child(6) { animation-delay: 1.0s; }
    .highlight-table tbody tr:nth-child(7) { animation-delay: 1.1s; }
    .highlight-table tbody tr:nth-child(8) { animation-delay: 1.2s; }
    
    .fab {
        animation: float 3s ease-in-out infinite;
    }
</style>

<div class="premium-container">
    <?php if($banner): ?>
        <div class="banner-container">
             <a href="<?php echo e($banner->redirect_url); ?>" target="_blank"> <img src="<?php echo e(\App\Services\ImageUploadService::resolveUrl($banner->image)); ?>" alt="<?php echo e($banner->title); ?>" class="banner-image"></a>
            <div class="banner-overlay">
                <h2><?php echo e($banner->title); ?></h2>
                <p><?php echo e($banner->subtitle); ?></p>
            </div>
        </div>
    <?php endif; ?>

    

    <div class="premium-table-container">
        
        
        <div class="table-responsive">
            <table class="highlight-table">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>LOGO</th>
                        <th>OUTLET NAME</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $companies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="highlight-row">
                            <td><?php echo e($key + 1); ?></td>
                            <td>
                                <div class="company-logo-container">
                                    <div class="company-logo-bg"></div>
                                    <img src="<?php echo e($company->logo_url); ?>" 
                                         alt="<?php echo e($company->company_name); ?>" 
                                         class="company-logo">
                                </div>
                            </td>
                            <td>
                                <span class="company-name"><?php echo e($company->company_name); ?></span>
                            </td>
                            <td>
                                <a href="<?php echo e(URL::to('brandflashsale/'.$company->user_id)); ?>" class="view-link">
                                    View <i class="fas fa-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Floating Action Button -->
<div class="fab" title="Back to top">
    <i class="fas fa-arrow-up"></i>
</div>

<script>
    // Add interactive elements
    document.querySelectorAll('.highlight-row').forEach(row => {
        row.addEventListener('click', function() {
            const link = this.querySelector('a.view-link');
            if (link) {
                window.location.href = link.href;
            }
        });
    });
    
    // Search functionality
    const searchInput = document.querySelector('.search-box input');
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('.highlight-table tbody tr');
        
        rows.forEach(row => {
            const companyName = row.querySelector('.company-name').textContent.toLowerCase();
            if (companyName.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
    
    // Back to top button
    const fab = document.querySelector('.fab');
    fab.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            fab.style.opacity = '1';
            fab.style.visibility = 'visible';
        } else {
            fab.style.opacity = '0';
            fab.style.visibility = 'hidden';
        }
    });
</script>

<!-- Include Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

<?php $__env->stopSection(); ?>
<?php echo $__env->make('user.layouts.layout', ['visible' => true], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/points_table.blade.php ENDPATH**/ ?>