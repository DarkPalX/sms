<?php $__env->startSection('pagecss'); ?>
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
            <h1> Approved Applicants </h1>
            <span>Philsaga Mining Corporation</span>
            <ol class="breadcrumb">             
                <li class="breadcrumb-item"><a href="<?php echo e(route('approver.dashboard')); ?>">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Approved Applicants</li>                      
            </ol>
        </div>
    </section>

	<section id="content">
        <div class="content-wrap">
            <div class="container clearfix">  

                

                <div class="filter-buttons mg-b-10">
                    <div class="d-md-flex bd-highlight">
                        <div class="bd-highlight mg-r-10 mg-t-10">
                            <h2>Approved Applications (<?php echo e($applicants->count() ?? 0); ?>)</h2>
                        </div>
                    </div>
                </div>

                
                <div class="row">
                    <div class="col-12 d-flex flex-wrap justify-content-end">
                        <form class="form-inline" id="searchForm">
                            <div class="input-group p-2">
                                <label class="p-2">From</label>
                                <input name="date_from" type="date" id="date_from" class="form-control" value="<?php echo e(request('date_from')); ?>">
                                <label class="p-2">to</label>
                                <input name="date_to" type="date" id="date_to" class="form-control" value="<?php echo e(request('date_to')); ?>">
                            </div>
                            <div class="input-group">
                                <input name="search" type="search" id="search" class="form-control"  placeholder="Search" value="<?php echo e(request('search')); ?>">
                                <button class="btn filter" id="btnSearch" hidden><i data-feather="search"></i></button>
                            </div>
                            <div class="input-group p-2">
                                <?php if(request()->query()): ?><a href="<?php echo e(route('approver.applications-approved')); ?>" class="btn btn-transparent text-danger">❌</a><?php endif; ?>
                                <button class="btn btn-primary">Generate</button>
                            </div>

                            <a href="<?php echo e(route('approver.applications-approved.export')); ?>" class="btn btn-success">Export Excel</a>

                        </form>
                    </div>
                </div>
                

                <div class="col-md-12">

	                <div class="table-list mg-b-10">
	                    <div class="table-responsive-lg">
	                        <table class="table mg-b-0 table-light table-hover table-striped" style="width:100%;">
	                            <thead>
	                            <tr>
                                    <th>Name</th>
                                    <th>Applied Date</th>
                                    <th>Date Approved</th>
                                    <th>Action</th>
	                            </tr>
	                            </thead>
	                            <tbody>
	                            <?php $__empty_1 = true; $__currentLoopData = $applicants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $applicant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

	                                <tr id="row<?php echo e($applicant->id); ?>" class="row_cb">
	                                    <td> <?php echo e(strtoupper($applicant->name)); ?> </td>
                                        <td> <?php echo e($applicant->created_at === NULL ? '' : $applicant->created_at->toFormattedDateString()); ?> <br> (<?php echo e($applicant->created_at->diffForHumans()); ?>) </td>
                                        <td> <?php echo e($applicant->approved_time === NULL ? '' : $applicant->approved_time->toFormattedDateString()); ?> </td>
                                        <td>
                                            <button class="btn btn-primary send-m" onclick="show_profile(<?php echo e($applicant->id); ?>);">View Application Details</button>
                                            
                                            <?php if($applicant->has_account): ?>
                                                <?php
                                                    $has_details = \App\SupplierModels\SupplierDetails::where('supplier_id', $applicant->user_obj->id )->first();
                                                ?>
                                                <a <?php if(!$has_details): ?> hidden <?php endif; ?> href="<?php echo e(route('sms.auth.profile.view',$applicant->user_obj->id)); ?>" class="btn btn-success">View Supplier Profile</a>
                                            <?php endif; ?>
                                            
                                        </td>
	                                </tr>

	                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
	                                <tr>
	                                    <th colspan="7" style="text-align: center;"> <p class="text-danger">No record found.</p></th>
	                                </tr>
	                            <?php endif; ?>
	                            </tbody>
	                        </table>
	                    </div>
	                </div>
                   
	            </div>

                <div class="col-md-12">

                    <div class="row">

        	            <div class="col-md-6">
        	                <div class="mg-t-5">
        	                    <?php if($applicants->firstItem() == null): ?>
        	                        <p class="tx-gray-400 tx-12 d-inline"><?php echo e(__('common.showing_zero_items')); ?></p>
        	                    <?php else: ?>
        	                        <p class="tx-gray-400 tx-12 d-inline">Showing <?php echo e(($applicants->firstItem() ?? 0)); ?> to <?php echo e(($applicants->lastItem() ?? 0)); ?> of <?php echo e($applicants->total()); ?> items</p>
        	                    <?php endif; ?>
        	                </div>
        	            </div>

        	            <div class="col-md-6">
        	                <div class="text-md-right float-md-right mg-t-5">
        	                    <?php echo e($applicants->appends((array) $filter)->links()); ?>

        	                </div>
        	            </div>

                    </div>

                </div>
                
            </div>

            </div>
        </div>
    </section>

    <div class="modal effect-scale" id="send-message" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Message Supplier Directly</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    
                    <div class="form-group">
                        <label for="to">To</label>
                        <input type="text" name="to" id="to" class="form-control" readonly>
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea class="form-control" rows="5" id="message"></textarea>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-success" id="btnSend">Send</button>
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal effect-scale" id="profile" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true" style="z-index: 9999999999;">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content" id="profile_body">
                
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>


<?php $__env->startSection('pagejs'); ?>
    <script src="<?php echo e(asset('theme/pmc_sms/supplier-portal/js/components/select-boxes.js')); ?>"></script>
    <script type="text/javascript" src="<?php echo e(asset('theme/pmc_sms/supplier-portal/include/fileupload/image-uploader.min.js')); ?>"></script>

    <script type="text/javascript">
        
        function show_profile(i){
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                data: { supplier: i},
                type: "get",
                url: "<?php echo e(route('supplier-applicants.profile')); ?>"+'/'+i,
               
                success: function(r) {
                    $('#profile_body').html(r);
                    $('#profile').modal('show');
                }
            });
            
        }

    </script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.'.env('SP_TEMPLATE').'.main', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\sms\resources\views/theme/pmc_sms/supplier-portal/pages/approver/applicants-approved.blade.php ENDPATH**/ ?>