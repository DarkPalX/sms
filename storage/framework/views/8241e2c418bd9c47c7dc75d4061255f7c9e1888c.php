<header id="header" class="full-header transparent-header no-sticky dark">
    <div id="header-wrap" class>
        <div class="container">
            <div class="header-row">
                <div id="logo">
                    <a href="<?php echo e(route('home')); ?>" class="standard-logo"><img src="<?php echo e(Setting::get_company_logo_storage_path()); ?>" alt="PMC"></a>
                    <a href="<?php echo e(route('home')); ?>" class="retina-logo"><img style="height:55px !important;" src="<?php echo e(Setting::get_company_logo_storage_path()); ?>" alt="PMC"></a>  
                </div>
                
                <div id="primary-menu-trigger">
                    <svg class="svg-trigger" viewBox="0 0 100 100">
                        <path d="m 30,33 h 40 c 3.722839,0 7.5,3.126468 7.5,8.578427 0,5.451959 -2.727029,8.421573 -7.5,8.421573 h -20"></path>
                        <path d="m 30,50 h 40"></path>
                        <path d="m 70,67 h -40 c 0,0 -7.5,-0.802118 -7.5,-8.365747 0,-7.563629 7.5,-8.634253 7.5,-8.634253 h 20"></path>
                    </svg>
                </div>
                
                <nav class="primary-menu" class="with-arrows style-2 center">
                    <?php echo $__env->make('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.layout.menu', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                </nav>

            </div>
        </div>
    </div>
</header>

<div class="header-wrap-clone"></div>

<?php /**PATH C:\laragon\www\sms\resources\views/theme/pmc_sms/supplier-portal/layout/header.blade.php ENDPATH**/ ?>