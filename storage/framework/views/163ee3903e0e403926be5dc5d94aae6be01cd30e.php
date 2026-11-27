<?php $__env->startSection('pagecss'); ?>
    <!-- SLIDER REVOLUTION 5.x CSS SETTINGS -->
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('include/rs-plugin/fonts/pe-icon-7-stroke/css/pe-icon-7-stroke.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('include/rs-plugin/fonts/font-awesome/css/font-awesome.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('include/rs-plugin/css/settings.css')); ?>" media="screen" />
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('include/rs-plugin/css/layers.css')); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo e(asset('include/rs-plugin/css/navigation.css')); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style type="text/css">
        .menu-link{
            color: #fff !important; 
        }

        .tp-caption a {
            color: #FFF;
        }

        .primary-menu:not(.on-click) .menu-item:not(.mega-menu) .sub-menu-container, 
        .primary-menu:not(.on-click) .mega-menu-content {
            background: #ef9e3a;
            border-right-color: transparent;
            border-left-color: transparent;
            border-bottom-color: transparent;
        }

        .sub-menu-container .menu-item > .menu-link:hover {
            background: #ef9e3a;
        }

        @media  only screen and (max-width: 991px) {
            .menu-link {
                color: #000 !important;
            }
        }

    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php echo $page->contents; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('pagejs'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('customjs'); ?>
    <!-- SLIDER REVOLUTION 5.x SCRIPTS  -->
    <script src="<?php echo e(asset('include/rs-plugin/js/jquery.themepunch.tools.min.js')); ?>"></script>
    <script src="<?php echo e(asset('include/rs-plugin/js/jquery.themepunch.revolution.min.js')); ?>"></script>
    <!-- SLIDER REVOLUTION EXTENSIONS  -->
    <script src="<?php echo e(asset('include/rs-plugin/js/extensions/revolution.extension.actions.min.js')); ?>"></script>
    <script src="<?php echo e(asset('include/rs-plugin/js/extensions/revolution.extension.carousel.min.js')); ?>"></script>
    <script src="<?php echo e(asset('include/rs-plugin/js/extensions/revolution.extension.kenburn.min.js')); ?>"></script>
    <script src="<?php echo e(asset('include/rs-plugin/js/extensions/revolution.extension.layeranimation.min.js')); ?>"></script>
    <script src="<?php echo e(asset('include/rs-plugin/js/extensions/revolution.extension.migration.min.js')); ?>"></script>
    <script src="<?php echo e(asset('include/rs-plugin/js/extensions/revolution.extension.navigation.min.js')); ?>"></script>
    <script src="<?php echo e(asset('include/rs-plugin/js/extensions/revolution.extension.parallax.min.js')); ?>"></script>
    <script src="<?php echo e(asset('include/rs-plugin/js/extensions/revolution.extension.slideanims.min.js')); ?>"></script>
    <script src="<?php echo e(asset('include/rs-plugin/js/extensions/revolution.extension.video.min.js')); ?>"></script>
    <script>
        var revapi222,
            tpj;
        var $ = jQuery.noConflict();
        (function() {
            if (!/loaded|interactive|complete/.test(document.readyState)) document.addEventListener("DOMContentLoaded", onLoad);
            else onLoad();

            function onLoad() {
                if (tpj === undefined) {
                    tpj = jQuery;
                    if ("off" == "on") tpj.noConflict();
                }
                if (tpj("#rev_slider_222_1").revolution == undefined) {
                    revslider_showDoubleJqueryError("#rev_slider_222_1");
                } else {
                    revapi222 = tpj("#rev_slider_222_1").show().revolution({
                        sliderType: "standard",
                        jsFileLocation: "<?php echo asset('include/rs-plugin/js/'); ?>",
                        sliderLayout: "fullwidth",
                        dottedOverlay: "none",
                        delay: 10000,
                        navigation: {
                            keyboardNavigation: "off",
                            keyboard_direction: "horizontal",
                            mouseScrollNavigation: "off",
                            mouseScrollReverse: "default",
                            onHoverStop: "off",
                            touch: {
                                touchenabled: "on",
                                touchOnDesktop: "off",
                                swipe_threshold: 75,
                                swipe_min_touches: 1,
                                swipe_direction: "horizontal",
                                drag_block_vertical: false
                            },
                            arrows: {
                                style: "metis",
                                enable: true,
                                hide_onmobile: true,
                                hide_under: 778,
                                hide_onleave: false,
                                tmp: '',
                                left: {
                                    h_align: "left",
                                    v_align: "center",
                                    h_offset: 0,
                                    v_offset: 0
                                },
                                right: {
                                    h_align: "right",
                                    v_align: "center",
                                    h_offset: 0,
                                    v_offset: 0
                                }
                            },
                            bullets: {
                                enable: true,
                                hide_onmobile: false,
                                style: "hermes",
                                hide_onleave: false,
                                direction: "horizontal",
                                h_align: "center",
                                v_align: "bottom",
                                h_offset: 0,
                                v_offset: 20,
                                space: 5,
                                tmp: ''
                            }
                        },
                        responsiveLevels: [1240, 1024, 778, 480],
                        visibilityLevels: [1240, 1024, 778, 480],
                        gridwidth: [1240, 1024, 778, 480],
                        gridheight: [700, 700, 700, 700],
                        lazyType: "none",
                        parallax: {
                            type: "scroll",
                            origo: "slidercenter",
                            speed: 400,
                            speedbg: 0,
                            speedls: 0,
                            levels: [5, 10, 15, 20, 25, 30, 35, 40, 45, 46, 47, 48, 49, 50, 51, 55],
                        },
                        shadow: 0,
                        spinner: "spinner5",
                        stopLoop: "off",
                        stopAfterLoops: -1,
                        stopAtSlide: -1,
                        shuffle: "off",
                        autoHeight: "off",
                        hideThumbsOnMobile: "off",
                        hideSliderAtLimit: 0,
                        hideCaptionAtLimit: 0,
                        hideAllCaptionAtLilmit: 0,
                        debugMode: false,
                        fallbacks: {
                            simplifyAll: "off",
                            nextSlideOnWindowFocus: "off",
                            disableFocusListener: false,
                        }
                    });
                }; /* END OF revapi call */
                if (typeof ExplodingLayersAddOn !== "undefined") ExplodingLayersAddOn(tpj, revapi222);
            }; /* END OF ON LOAD FUNCTION */
        }()); /* END OF WRAPPING FUNCTION */
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.main.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sms\resources\views/theme/pmc_sms/main/pages/home.blade.php ENDPATH**/ ?>