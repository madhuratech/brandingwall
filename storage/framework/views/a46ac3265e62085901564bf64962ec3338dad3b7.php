<!--=====================================-->
<!--=      Header Search Start          =-->
<!--=====================================-->
<div id="header-search" class="header-search">
    <button type="button" class="close">×</button>
    <?php echo e(Form::open(['route' => 'user.zone-change', 'method' => 'POST', 'id' => 'user-zone-form', 'class' => 'header-search-form'])); ?>

        
        <select class="basicAutoSelect" name="zone_id" placeholder="<?php echo e(($currentLocation) ? $currentLocation->zone_name." - ".$currentLocation->city->city_name : 'Type to search...'); ?>"
            autocomplete="Off"></select>
        <button type="submit" class="search-btn">
            <i class="icofont-location-arrow"></i>
        </button>
    <?php echo e(Form::close()); ?>

</div>
<?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/layouts/header-search.blade.php ENDPATH**/ ?>