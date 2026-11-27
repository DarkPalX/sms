<!DOCTYPE html>
<html dir="ltr" lang="en-US">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="author" content="SemiColonWeb" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <!-- Stylesheets
    ============================================= -->
    <link rel="shortcut icon" href="<?php echo e(Setting::get_company_favicon_storage_path()); ?>" type="image/x-icon" />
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
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/image-uploader.min.css')); ?>" type="text/css">    
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/responsive.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/plugins/construction/css/colors.css')); ?>" type="text/css" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/style.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/custom.css')); ?>" type="text/css" />
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">

    <!-- Font Style -->
    <link href='https://fonts.googleapis.com/css?family=Roboto:400,500,600,700,800,900' rel='stylesheet' type='text/css'>

    <style>
        .heading-block:after{
            border-top: 0px;
        }
        #wrapper.clearfix #page-title.page-title-nobg {
            background-image: url("imgs/bg2.png") !important;
            background-position: bottom !important;
            background-repeat: no-repeat !important;
            background-size: cover !important;
            background-attachment: fixed !important;
        }
        #wrapper.clearfix #page-title.page-title-nobg:before {
            content: '';
            min-width: 100%;
            min-height: 100%;
            background-color: #ffffffd1;
            position: absolute;
            top: 0;
        }
    </style>
 
    <?php if($page->name == 'Home'): ?>
        <title><?php echo e(Setting::info()->company_name); ?></title>
    <?php else: ?>
        <title><?php echo e((empty($page->meta_title) ? $page->name:$page->meta_title)); ?> | <?php echo e(Setting::info()->company_name); ?></title>
    <?php endif; ?>

    <?php echo $__env->yieldContent('pagecss'); ?>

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

        <?php echo $__env->make('theme.'.env('FRONTEND_TEMPLATE').'.'.env('SP_TEMPLATE').'.layout.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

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
    <script src="<?php echo e(asset('theme/pmc_sms/supplier-portal/js/image-uploader.min.js')); ?>"></script>
    <!-- Footer Scripts
    ============================================= -->
    <script src="<?php echo e(asset('theme/pmc_sms/supplier-portal/js/functions.js')); ?>"></script>
    
    <script src="<?php echo e(asset('js/jquery.cookie.js')); ?>"></script>
    <script src="<?php echo e(asset('js/privacy_policy.js')); ?>"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>


    <?php if(Session::has('success') || Session::has('error')): ?>
        
        <?php if(Session::has('success')): ?>
            <script type="text/javascript">toastr.success("<?php echo e(session()->get('success')); ?>")</script>
        <?php endif; ?>

        <?php if(Session::has('error') ): ?>
            <script type="text/javascript">toastr.error("<?php echo e(session()->get('error')); ?>")</script>
        <?php endif; ?>

    <?php endif; ?>

    <?php echo $__env->yieldContent('pagejs'); ?>

</body>
<!-- InstanceEnd --></html><?php /**PATH C:\laragon\www\sms\resources\views/theme/pmc_sms/supplier-portal/main.blade.php ENDPATH**/ ?>