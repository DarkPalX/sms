<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="author" content="SemiColonWeb" />
    <link rel="shortcut icon" href="<?php echo e(Setting::get_company_favicon_storage_path()); ?>" type="image/x-icon" />
    <!-- Stylesheets 101
    ============================================= -->
    <link href="<?php echo e(asset('css/google_font.css')); ?>" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/bootstrap.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/swiper.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/dark.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/font-icons.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/animate.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/magnific-popup.css')); ?>" type="text/css" />
    
    <!-- DatePicker CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/components/datepicker.css')); ?>" type="text/css" />
    
    <!-- Bootstrap File Upload CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/components/bs-filestyle.css')); ?>" type="text/css" />
    
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/responsive.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/plugins/construction/css/colors.css')); ?>" type="text/css" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/style.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/custom.css')); ?>" type="text/css" />
    <style>
        .heading-block:after{
            border-top: 0px;
        }
    </style>
 
    <?php if($page->name == 'Home'): ?>
        <title><?php echo e(Setting::info()->company_name); ?></title>
    <?php else: ?>
        <title><?php echo e((empty($page->meta_title) ? $page->name:$page->meta_title)); ?> | <?php echo e(Setting::info()->company_name); ?></title>
    <?php endif; ?>

    <?php echo $__env->yieldContent('pagecss'); ?>
    <?php echo $__env->yieldContent('customcss'); ?>
    <?php echo \Setting::info()->google_analytics; ?>

    
</head>

<body class="stretched">

    <!-- Document Wrapper
    ============================================= -->
    <div id="wrapper" class="clearfix">
        
        <div style="position: absolute; z-index: 999999999; width: 100%; max-width: 100%;">
            <?php echo $__env->make('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.layout.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
        
        <!-- InstanceBeginEditable name="editableRegion" -->
        
        <?php echo $__env->yieldContent('content'); ?>

        <!-- Content
        ============================================= -->

        
        <?php echo $__env->make('theme.'.env('FRONTEND_TEMPLATE').'.main.layout.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


    </div><!-- #wrapper end -->

    <!-- Go To Top
    ============================================= -->
    <div id="gotoTop" class="icon-angle-up"></div>

    <!-- External JavaScripts
    ============================================= -->
    <script src="<?php echo e(asset('theme/pmc_sms/supplier-portal/js/jquery.js')); ?>"></script>
    <script src="<?php echo e(asset('theme/pmc_sms/supplier-portal/js/plugins.js')); ?>"></script>
        
    <!-- DatePicker JS -->
    <script src="<?php echo e(asset('theme/pmc_sms/supplier-portal/js/components/datepicker.js')); ?>"></script>
    
    <!-- Bootstrap File Upload Plugin -->
    <script src="<?php echo e(asset('theme/pmc_sms/supplier-portal/js/components/bs-filestyle.js')); ?>"></script>

    <!-- Footer Scripts
    ============================================= -->
    <script src="<?php echo e(asset('theme/pmc_sms/supplier-portal/js/functions.js')); ?>"></script>
    <script src="<?php echo e(asset('theme/pmc_sms/supplier-portal/js/custom.js')); ?>"></script>
    
    <script src="<?php echo e(asset('js/jquery.cookie.js')); ?>"></script>
    <script src="<?php echo e(asset('js/privacy_policy.js')); ?>"></script>
    <?php echo $__env->yieldContent('pagejs'); ?>
    <?php echo $__env->yieldContent('customjs'); ?>
</body>
<!-- InstanceEnd --></html><?php /**PATH C:\laragon\www\sms\resources\views/theme/pmc_sms/main/main.blade.php ENDPATH**/ ?>