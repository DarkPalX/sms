<?php $__env->startSection('pagecss'); ?>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/components/select-boxes.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/components/bs-filestyle.css')); ?>" type="text/css" />
    <link rel="stylesheet" href="<?php echo e(asset('theme/pmc_sms/supplier-portal/css/custom.css')); ?>" type="text/css" />

    <style type="text/css">
        
        .page-item.active .page-link, .page-link:hover, .page-link:focus {
            background: #007bff !important;
            border-color: #007bff !important;
        }

        .page-link {
            background: #ffffff !important;
            border-color: #ffffff !important;
        }

    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    
    <section id="page-title" class="page-title-nobg">
        <div class="container clearfix">
            <h1>Welcome to Dashboard </h1>
            <span>Philsaga Mining Corporation</span>
            <ol class="breadcrumb">             
                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>                      
            </ol>
        </div>
    </section>

    <section id="content">
        <div class="content-wrap sms-dashboard">
            <div class="container clearfix">  
                <div class="col-md-12">
                <div class="filter-buttons mg-b-10 pointer shadow-sm alert alert-info p-0" title="Click to hide">
                    <div class="d-md-flex bd-highlight justify-content-between align-items-center py-1 px-3">
                        <div class="bd-highlight mg-r-10 mg-t-10">
                            <?php
                                $last_browser = explode('][',auth()->user()->browser_type);
                                $last_browser = $last_browser[0];
                            ?>
                            <small class="mb-0"><i>Last login <b><?php echo e(\Carbon\Carbon::parse(auth()->user()->last_login_at)->diffForHumans()); ?></b> using <?php echo e(auth()->user()->browser_type ? $last_browser : $_SERVER['HTTP_USER_AGENT']); ?>

                            </i></small>
                        </div>
                        <svg width="20px" height="20px" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 9-6 6m0-6 6 6m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                    </div>
                </div>

                <div class="col-md-12">
                    <div class="table-list mg-b-10">

                        <div class="row mt-4" style="min-height: 175px;">

                            <div class="col-md-3">
                                <div class="card shadow-card">
                                    <a href="<?php echo e(route('approver.upcoming-approval')); ?>" class="card-body d-flex flex-row expand-area pointer">
                                        <span class="mr-2 stats-icon-md" style="background-color: #17a2b8;">
                                            <svg height="28px" width="28px" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="#ffffff" viewBox="0 0 24 24">
                                              <path fill-rule="evenodd" d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Zm2 0V2h7a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-5h7.586l-.293.293a1 1 0 0 0 1.414 1.414l2-2a1 1 0 0 0 0-1.414l-2-2a1 1 0 0 0-1.414 1.414l.293.293H4V9h5a2 2 0 0 0 2-2Z" clip-rule="evenodd"/>
                                            </svg>
                                        </span>
                                        <div class="d-flex flex-column align-items-start">
                                            <h1 class="card-title text-center mb-0" style="color: #17a2b8;">
                                                <?php echo e($upcoming); ?>

                                            </h1>
                                            <h4 class="card-title text-center mb-0 -mt-6" style="color: #6b6b6b;">Upcoming</h4>
                                        </div>
                                    </a>                                   
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card shadow-card">
                                    <a href="<?php echo e(route('approver.dashboard')); ?>" class="card-body d-flex flex-row expand-area pointer">
                                        <span class="mr-2 stats-icon-md" style="background-color: #dd9c1a;">
                                            <svg height="28px" width="28px" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="#ffffff" viewBox="0 0 24 24">
                                              <path d="M9 7V2.221a2 2 0 0 0-.5.365L4.586 6.5a2 2 0 0 0-.365.5H9Z"/>
                                              <path fill-rule="evenodd" d="M11 7V2h7a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V9h5a2 2 0 0 0 2-2Zm4.707 5.707a1 1 0 0 0-1.414-1.414L11 14.586l-1.293-1.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4Z" clip-rule="evenodd"/>
                                            </svg>
                                        </span>
                                        <div class="d-flex flex-column align-items-start">
                                            <h1 class="card-title text-center mb-0" style="color: #dd9c1a;">
                                                <?php echo e($pendings); ?>

                                            </h1>
                                            <h4 class="card-title text-center mb-0 -mt-6" style="color: #6b6b6b;">For Approval</h4>
                                        </div>
                                    </a>                                   
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card shadow-card">
                                    <a href="<?php echo e(route('approver.accredited-suppliers')); ?>" class="card-body d-flex flex-row expand-area pointer">
                                        <span class="mr-2 stats-icon-md" style="background-color: #28a745;">
                                            <svg height="28px" width="28px" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="#ffffff" viewBox="0 0 24 24">
                                              <path fill-rule="evenodd" d="M15.03 9.684h3.965c.322 0 .64.08.925.232.286.153.532.374.717.645a2.109 2.109 0 0 1 .242 1.883l-2.36 7.201c-.288.814-.48 1.355-1.884 1.355-2.072 0-4.276-.677-6.157-1.256-.472-.145-.924-.284-1.348-.404h-.115V9.478a25.485 25.485 0 0 0 4.238-5.514 1.8 1.8 0 0 1 .901-.83 1.74 1.74 0 0 1 1.21-.048c.396.13.736.397.96.757.225.36.32.788.269 1.211l-1.562 4.63ZM4.177 10H7v8a2 2 0 1 1-4 0v-6.823C3 10.527 3.527 10 4.176 10Z" clip-rule="evenodd"/>
                                            </svg>
                                        </span>
                                        <div class="d-flex flex-column align-items-start">
                                            <h1 class="card-title text-center mb-0" style="color: #28a745">
                                                <?php echo e($approves); ?>

                                            </h1>
                                            <h4 class="card-title text-center mb-0 -mt-6" style="color: #6b6b6b;">Approved</h4>
                                        </div>
                                    </a>                                   
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="card shadow-card">
                                    <a href="<?php echo e(route('approver.rejected-suppliers')); ?>" class="card-body d-flex flex-row expand-area pointer">
                                        <span class="mr-2 stats-icon-md" style="background-color: #dc3545;">
                                            <svg height="28px" width="28px" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="#ffffff" viewBox="0 0 24 24">
                                              <path fill-rule="evenodd" d="M8.97 14.316H5.004c-.322 0-.64-.08-.925-.232a2.022 2.022 0 0 1-.717-.645 2.108 2.108 0 0 1-.242-1.883l2.36-7.201C5.769 3.54 5.96 3 7.365 3c2.072 0 4.276.678 6.156 1.256.473.145.925.284 1.35.404h.114v9.862a25.485 25.485 0 0 0-4.238 5.514c-.197.376-.516.67-.901.83a1.74 1.74 0 0 1-1.21.048 1.79 1.79 0 0 1-.96-.757 1.867 1.867 0 0 1-.269-1.211l1.562-4.63ZM19.822 14H17V6a2 2 0 1 1 4 0v6.823c0 .65-.527 1.177-1.177 1.177Z" clip-rule="evenodd"/>
                                            </svg>

                                        </span>
                                        <div class="d-flex flex-column align-items-start">
                                            <h1 class="card-title text-center mb-0" style="color: #dc3545;">
                                                <?php echo e($rejects); ?>

                                            </h1>
                                            <h4 class="card-title text-center mb-0 -mt-6" style="color: #6b6b6b;">Rejected</h4>
                                        </div>
                                    </a>     
                                </div>
                            </div>
                            
                        </div>

                        <div class="row">

                            <div class="col-md-4">
                                <div class="card border-0">
                                    <div class="card-header shadow-card">

                                        <h5 class="card-title" style="margin-bottom: 0 !important;">Recent Actions</h5>
                                        
                                    </div>
                                    <ul class="list-group list-group-flush scroll-style">
                                        <?php $__empty_1 = true; $__currentLoopData = $approval_history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <?php 
                                                $approval = $history->approval; 
                                                $supplier = \App\User::find($approval->supplier_id); 
                                            ?>
                                            <li class="list-group-item shadow-card">
                                                <a class="font-weight-bold" href="<?php echo e(route('sms.auth.profile.view', $approval->supplier_id)); ?>"> <?php echo e(ucwords(strtolower($supplier->supplier_details->company_name))); ?>

                                                </a>
                                                <p class="d-flex flex-column relative">
                                                    <span class="<?php echo e(strtolower($history->action) == 'approved' ? 'pill-success' : 'pill-warning'); ?>">
                                                        <svg height="12px" width="12px" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="#ffffff" viewBox="0 0 24 24">
                                                          <path fill-rule="evenodd" d="M15.03 9.684h3.965c.322 0 .64.08.925.232.286.153.532.374.717.645a2.109 2.109 0 0 1 .242 1.883l-2.36 7.201c-.288.814-.48 1.355-1.884 1.355-2.072 0-4.276-.677-6.157-1.256-.472-.145-.924-.284-1.348-.404h-.115V9.478a25.485 25.485 0 0 0 4.238-5.514 1.8 1.8 0 0 1 .901-.83 1.74 1.74 0 0 1 1.21-.048c.396.13.736.397.96.757.225.36.32.788.269 1.211l-1.562 4.63ZM4.177 10H7v8a2 2 0 1 1-4 0v-6.823C3 10.527 3.527 10 4.176 10Z" clip-rule="evenodd"/>
                                                        </svg>
                                                        <?php echo e($history->action); ?>

                                                    </span>
                                                    <span style="font-size: 14px;">
                                                        <?php echo e($history->remarks ? 'Remarks: '. $history->remarks : ''); ?>

                                                    </span>
                                                    <small>
                                                        <span>
                                                            <i>last action: <?php echo e(\Carbon\Carbon::parse($history->created_at)->diffForHumans()); ?></i>
                                                        </span>
                                                    </small>
                                                </p>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <li class="list-group-item"> No History Found </li>
                                        <?php endif; ?>
                                    
                                    </ul>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card border-0">
                                    <div class="card-header shadow-card">

                                        <h5 class="card-title" style="margin-bottom: 0 !important;">Activity from latest approved suppliers</h5>
                                        
                                    </div>
                                    <ul class="list-group list-group-flush scroll-style">
                                        <?php $__empty_1 = true; $__currentLoopData = $approval_history; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $history): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <?php 
                                                $recent_changes = \App\SupplierModels\ApprovalHistory::where('approval_id', $history->approval_id)->where('id', '>', $history->id)
                                                ->latest()
                                                ->first();                                             
                                            ?>
                                            <li class="list-group-item shadow-card">
                                                <?php if($recent_changes): ?>
                                                    <?php
                                                        $approval = $recent_changes->approval; 
                                                        $supplier = \App\User::find($approval->supplier_id); 
                                                        $approver = \App\User::find($recent_changes->user_id);
                                                    ?> 
                                                    <p class="d-flex flex-column relative">
                                                        <span class="<?php echo e(strtolower($recent_changes->action) == 'approved' ? 'pill-success' : 'pill-warning'); ?>">
                                                            <svg height="12px" width="12px" <?php echo e(strtolower($recent_changes->action) == "approved" ? "" : "hidden"); ?> aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="#ffffff" viewBox="0 0 24 24">
                                                              <path fill-rule="evenodd" d="M15.03 9.684h3.965c.322 0 .64.08.925.232.286.153.532.374.717.645a2.109 2.109 0 0 1 .242 1.883l-2.36 7.201c-.288.814-.48 1.355-1.884 1.355-2.072 0-4.276-.677-6.157-1.256-.472-.145-.924-.284-1.348-.404h-.115V9.478a25.485 25.485 0 0 0 4.238-5.514 1.8 1.8 0 0 1 .901-.83 1.74 1.74 0 0 1 1.21-.048c.396.13.736.397.96.757.225.36.32.788.269 1.211l-1.562 4.63ZM4.177 10H7v8a2 2 0 1 1-4 0v-6.823C3 10.527 3.527 10 4.176 10Z" clip-rule="evenodd"/>
                                                            </svg>
                                                            <svg height="12px" width="12px" <?php echo e(strtolower($recent_changes->action) == "approved" ? "hidden" : ""); ?> aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="#ffffff" viewBox="0 0 24 24">
                                                              <path fill-rule="evenodd" d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm11-4a1 1 0 1 0-2 0v5a1 1 0 1 0 2 0V8Zm-1 7a1 1 0 1 0 0 2h.01a1 1 0 1 0 0-2H12Z" clip-rule="evenodd"/>
                                                            </svg>
                                                            <?php echo e($recent_changes->action); ?>

                                                        </span>
                                                        <a class="font-weight-bold" href="<?php echo e(route('sms.auth.profile.view', $approval->supplier_id)); ?>"><?php echo e(ucwords(strtolower($supplier->supplier_details->company_name))); ?>

                                                        </a>
                                                        <span>
                                                            By: <strong><?php echo e($approver->username); ?></strong>
                                                        </span>
                                                        <span style="font-size: 14px;">
                                                            <?php echo e($recent_changes->remarks ? 'Remarks: '. $recent_changes->remarks : ''); ?>

                                                        </span>
                                                        <small>
                                                            <i>last action: <?php echo e(\Carbon\Carbon::parse($recent_changes->created_at)->diffForHumans()); ?></i>
                                                        </small>
                                                <?php else: ?>
                                                    <?php
                                                        $supplier = \App\User::find($history->approval->supplier_id); 
                                                    ?>
                                                    <p class="d-flex flex-column">
                                                        <a class="font-weight-bold" href="<?php echo e(route('sms.auth.profile.view', $history->approval->supplier_id)); ?>"> <?php echo e(ucwords(strtolower($supplier->supplier_details->company_name))); ?>

                                                        </a>
                                                        <span>No updates</span>
                                                        <small>
                                                            <span>
                                                                <i>last action: <?php echo e(\Carbon\Carbon::parse($history->created_at)->diffForHumans()); ?></i>
                                                            </span>
                                                        </small>
                                                    </p>
                                                <?php endif; ?>
                                            </li>                                            
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <li class="list-group-item shadow-card"> No History Found </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card border-0">
                                    <div class="card-header shadow-card">
                                        <h5 class="card-title" style="margin-bottom: 0 !important;">Newly Accredited Suppliers</h5>
                                    </div>
                                    <ul class="list-group list-group-flush scroll-style">
                                        <?php $__empty_1 = true; $__currentLoopData = $newly_accredited; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $accredited): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                            <?php
                                                $approval = $accredited->approval; 
                                                $supplier = \App\User::find($approval->supplier_id); 
                                            ?> 
                                            <li class="list-group-item shadow-card">
                                                <a class="font-weight-bold" href="<?php echo e(route('sms.auth.profile.view', $approval->supplier_id)); ?>"> <?php echo e(ucwords(strtolower($supplier->supplier_details->company_name))); ?> </a>
                                                <br>
                                                <small>
                                                    <i><?php echo e(\Carbon\Carbon::parse($accredited->created_at)->diffForHumans()); ?></i>
                                                </small>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                            <li class="list-group-item shadow-card"> No Accredited Supplier Found </li>
                                        <?php endif; ?>                                       
                                    </ul>
                                </div>
                            </div>
                            
                        </div>

                    </div>
                </div>

            </div>

            </div>
        </div>
    </section>


<?php $__env->stopSection(); ?>


<?php $__env->startSection('pagejs'); ?>
    <script src="<?php echo e(asset('theme/pmc_sms/supplier-portal/js/components/select-boxes.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('theme/pmc_sms/supplier-portal/include/fileupload/image-uploader.min.js')); ?>"></script>

    <script>

        jQuery(document).ready( function($){

            $('.send-m').click(function(){
                
                $('#send-message').modal('show');
                $('#to').val($(this).data('to'));

            });

            $('#btnSend').click(function() {

                var data = {
                    to : $('#to').val() ,
                    from: "<?php echo auth()->user()->email; ?>" ,
                    message: $('#message').val()
                };

                sendMessage(data);

            });

        });
        
        function sendMessage(data) {

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                data: data,
                type: "POST",
                url: "<?php echo e(route('approver.message')); ?>",
               
                success: function(r) {

                    if(r.status=="success")
                    {
                        alert(r.message);
                        $('#to').val("");
                        $('#message').val("");
                        $('#send-message').modal('hide');
                    }

                }
            });

        }       

        $(".alert.alert-info").on("click", function() {
            $(".alert.alert-info").css("display","none");
        });
    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.'.env('SP_TEMPLATE').'.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sms\resources\views/theme/pmc_sms/supplier-portal/pages/approver/recent-activities.blade.php ENDPATH**/ ?>