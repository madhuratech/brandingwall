<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">BrandingWall</div>
    </a>
    <!-- Divider -->
    <hr class="sidebar-divider my-0">
    <!-- Nav Item - Dashboard -->

    <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.dashboard')); ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.package.index')); ?>">
            <i class="fas fa-fw fa-gift"></i>
            <span>Packages</span>
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.supplier.index')); ?>">
            <i class="fas fa-fw fa-gift"></i>
            <span>Suppliers</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.flashsales.index')); ?>">
            <i class="fas fa-fw fa-gift"></i>
            <span>FlashSale</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.customer.index')); ?>">
            <i class="fas fa-fw fa-users"></i>
            <span>Users</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.article.index')); ?>">
            <i class="fas fa-fw fa-newspaper-o"></i>
            <span>Articles</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.transaction.index')); ?>">
            <i class="fas fa-fw fa-money"></i>
            <span>Transactions</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.lead_cost.index')); ?>">
            <i class="fas fa-fw fa-money"></i>
            <span>Leads Cost Master</span>
        </a>
    </li> 
    <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.payment_history.index')); ?>">
            <i class="fas fa-fw fa-money"></i>
            <span>Payment Master</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.commission_report.index')); ?>">
            <i class="fas fa-fw fa-money"></i>
            <span>Commission Report</span>
        </a>
    </li>
   
    <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.groups.index')); ?>">
            <i class="fas fa-fw fa-money"></i>
            <span>Groups</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.members.index')); ?>">
            <i class="fas fa-fw fa-money"></i>
            <span>Assign Group</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.banners.index')); ?>">
            <i class="fas fa-fw fa-money"></i>
            <span>Banner</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.ksl_registrations.index')); ?>">
            <i class="fas fa-fw fa-money"></i>
            <span>KSL Registration</span>
        </a>
    </li>
   

    <li class="nav-item ">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#SVRIgoBA"
            aria-expanded="false" aria-controls="SVRIgoBA">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Locations</span>
        </a>
        <div id="SVRIgoBA" class="collapse " aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Zones:</h6>
                <a class="collapse-item" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.country.index')); ?>">Country</a>
                <a class="collapse-item" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.state.index')); ?>">State</a>
                <a class="collapse-item" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.city.index')); ?>">District</a>
                <a class="collapse-item" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX . '.zone.index')); ?>">Zone</a>
            </div>
        </div>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->
<?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/admin/layouts/sidemenu.blade.php ENDPATH**/ ?>