<?php $__env->startSection('pagecss'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/components/select-boxes.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/components/bs-filestyle.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/custom.css')); ?>" type="text/css" />
<?php $__env->stopSection(); ?>

<style>
    body #wrapper.clearfix #page-title.page-title-nobg {
        background-image: url("profile/imgs/bg3.png") !important;
        background-position: top !important;
        background-repeat: no-repeat !important;
        background-size: cover !important;
        background-attachment: fixed !important;
    }
    input::placeholder {
        font-size: 15px !important;
    }
</style>

<?php $__env->startSection('content'); ?>
<?php if(!Session::has('success')): ?>
    <section id="page-title" class="page-title-nobg login-page-pmc">
        <div class="container clearfix">
            <h1 hidden>Supplier Login</h1>
            <span hidden>Philsaga Mining Corporation</span>
            <ol class="breadcrumb">             
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page"><a href="#">Supplier Login</a></li>                      
            </ol>
        </div>
    </section>
<?php endif; ?>

    <section id="content">
        <div class="content-wrap" style="overflow: unset;">
            <div class="container clearfix">                    
                <div class="row">

                    <div class="col-lg-6 offset-lg-3 card bg-white px-0 shadow-sm" style="border-radius: 8px; margin-top: -120px;">
                        <div class="card-header p-4">
                            <h2 class="mb-1">Supplier Login</h2>
                            <p class="mb-0">Philsaga Mining Corporation</p>
                        </div>
                        <form method="POST" class="px-4 pt-4 mb-0" enctype="multipart/form-data" action="<?php echo e(route('login')); ?>">
                            <?php echo csrf_field(); ?>
                            <div class="form-group row px-3 <?php echo e($errors->has('email') ? 'has-error' : ''); ?>" style="position: relative;">
                                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 24 24" style="position: absolute; top: 8px; left: 24px; opacity: .8;">
                                  <path fill-rule="evenodd" d="M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm-2 9a4 4 0 0 0-4 4v1a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2v-1a4 4 0 0 0-4-4h-4Z" clip-rule="evenodd"/>
                                </svg>
                                <input required type="email" id="email" name="email" class="form-control rounded-8" value="<?php echo e(old('email')); ?>" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" placeholder="Email*" style="padding-left: 35px;">
                                <span class="text-danger"><?php echo e($errors->first('email')); ?></span>
                            </div>

                            <div class="form-group row px-3 <?php echo e($errors->has('password') ? 'has-error' : ''); ?>" style="position: relative;">
                                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 24 24" style="position: absolute; top: 8px; left: 24px; opacity: .8;">
                                  <path fill-rule="evenodd" d="M8 10V7a4 4 0 1 1 8 0v3h1a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h1Zm2-3a2 2 0 1 1 4 0v3h-4V7Zm2 6a1 1 0 0 1 1 1v3a1 1 0 1 1-2 0v-3a1 1 0 0 1 1-1Z" clip-rule="evenodd"/>
                                </svg>
                                <input required type="password" id="password" name="password" class="form-control rounded-8" placeholder="Password*" style="padding-left: 35px;">
                                <span class="text-danger"><?php echo e($errors->first('password')); ?></span>
                            </div>
                            
                            <div class="form-group d-flex flex-row" style="gap: 10px">
                                <button type="submit" class="btn btn-primary btn-sm rounded-8" style="width: 100%; min-height: 38px;">
                                    Sign In
                                </button>
                                <a href="<?php echo e(route('password.request')); ?>" class="btn btn-info btn-sm rounded-8" style="width: 100%; min-height: 38px; line-height: 2;">
                                    Forgot Password
                                </a>
                            </div>
                        </form>
                        <div class="card-footer">
                            <div class="text-center">
                                <p class="mb-0"> Don`t have an account yet? <a href="<?php echo e(route('sp.register')); ?>"><b> sign up here </b></a>
                            </div>
                        </div>
                    </div>
                    
                </div>                
            </div>

        </div>

    </section>
   
<?php $__env->stopSection(); ?>



<?php echo $__env->make('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.'.env('SP_TEMPLATE').'.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sms\resources\views/theme/pmc_sms/supplier-portal/pages/supplier/login.blade.php ENDPATH**/ ?>