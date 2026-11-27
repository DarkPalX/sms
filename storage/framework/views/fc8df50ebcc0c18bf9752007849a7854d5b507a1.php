<form id="logout-front-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">
    <?php echo csrf_field(); ?>
</form>

<ul class="menu-container">

    <?php
        $menu = \App\Menu::where('is_active', 1)->whereId(env('MAIN_MENU'))->first();                
    ?>
    
    <?php if(!Auth::user() || Auth::user()->role_id != env('APPROVER_ID')): ?>
        <?php $__currentLoopData = $menu->parent_navigation(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.supplier-portal.layout.menu-item', ['item' => $item], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>

    <?php if(Auth::user()): ?>

        <?php 
            $count = 0;        
            $messages = \App\Message::where('to', Auth::user()->email)->where('is_read', 0)->count();                    
            $curr_logged_user = \App\SupplierModels\ApproverTemplates::where('approver_id', Auth::id())->first();
            if(Auth::user()->role_id == env('APPROVER_ID')) {
                
                $fa = \App\SupplierModels\ApproverSteps::where('status', '!=', 'Reject')
                        ->where('approver_id',Auth::id())
                        ->where('is_current', 1)
                        ->count();
                $ua = \App\SupplierModels\ApproverSteps::where('is_current', 1)
                        ->where('status', '!=', 'Reject')
                        ->where('approver_id', '!=', Auth::id())
                        ->where('sequence', '<', $curr_logged_user->sequence_no)
                        ->count();                        
            }

        ?>

        <?php if(Auth::user() && Auth::user()->role_id == env('APPROVER_ID')): ?>   
            <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.recent-activities')); ?>"> Dashboard </a></li>  
            <?php if($curr_logged_user->sequence_no == 1): ?>
            <li class="menu-item sub-menu"><a class="menu-link" href="#" class="menu-link">Applications</a>
                <ul class="sub-menu-container">
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.applications-pending')); ?>"> Pending </a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.applications-approved')); ?>"> Approved </a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.applications-rejected')); ?>"> Rejected </a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.onetime-suppliers')); ?>">One-Time Suppliers</a></li>
                </ul>
            </li>
            <?php endif; ?>
            <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.dashboard')); ?>">For Approval <?php if($fa>0): ?>(<strong><?php echo e($fa); ?></strong>)<?php endif; ?></a></li>  
            <?php if($curr_logged_user->sequence_no != 1): ?>
            <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.upcoming-approval')); ?>">Upcoming Approval <?php if($ua>0): ?>(<strong><?php echo e($ua); ?></strong>)<?php endif; ?></a></li>
            <?php endif; ?>
            <li class="menu-item sub-menu"><a class="menu-link" href="#">Suppliers</a>  
                <ul class="sub-menu-container">
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.accredited-suppliers')); ?>">Accredited</a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.ongoing-suppliers')); ?>">Ongoing</a></li>  
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.rejected-suppliers')); ?>">Rejected</a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.onetime-suppliers')); ?>">One-Time Suppliers</a></li>
                </ul>
            </li>

            <?php if(Auth::user()->approver_sequence->sequence_no == 1): ?>
                <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.classic-data')); ?>"> Upload Data From Classic </a></li>
            <?php endif; ?>

            <?php if(Auth::user()->approver_sequence->sequence_no == 4): ?>
                <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.approval')); ?>"> Assign Vendor Code </a></li>
            <?php endif; ?>

            <li class="menu-item sub-menu"><a class="menu-link" href="#">Reports</a>
                <ul class="sub-menu-container">
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.reports-initial-registration')); ?>"> Initial Registrations </a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.reports-sis-submission')); ?>"> SIS for Submission </a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.reports-for-approval')); ?>"> Suppliers For Approval </a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.reports-approved-suppliers')); ?>"> Approved Suppliers </a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.reports-initial-registration')); ?>"> Approver Summary </a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('evaluator.expired-files')); ?>">Expired Files Report </a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('evaluator.generate-report')); ?>"> Suppliers List Report </a></li>
                </ul>
            </li>

        <?php endif; ?>

        <?php if(Auth::user() && Auth::user()->role_id == env('EVALUATOR_ID')): ?>
            <li class="menu-item sub-menu"><a class="menu-link" href="#">Suppliers</a>  
                <ul class="sub-menu-container">
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('evaluator.accredited-suppliers')); ?>">Accredited</a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('evaluator.dashboard')); ?>">Ongoing</a></li>  
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('evaluator.rejected-suppliers')); ?>">Rejected</a></li>
                </ul>
            </li>

            <li class="menu-item sub-menu"><a class="menu-link" href="#">Reports</a>
                <ul class="sub-menu-container">
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('evaluator.reports-initial-registration')); ?>"> Initial Registrations </a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('evaluator.reports-sis-submission')); ?>"> SIS for Submission </a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('evaluator.reports-for-approval')); ?>"> Suppliers For Approval </a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('evaluator.reports-approved-suppliers')); ?>"> Approved Suppliers </a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('evaluator.reports-initial-registration')); ?>"> Approver Summary </a></li>
                </ul>
            </li>
        <?php endif; ?>

        <li class="menu-item sub-menu"><a class="menu-link" href="#">My Account <?php if($messages>0): ?>(<strong><?php echo e($messages); ?></strong>)<?php endif; ?></a>  
            <ul class="sub-menu-container"> 
                <h6 class="tx-semibold mg-b-5" style="padding: 15px 15px 5px; word-break: break-all;"><?php echo e(ucfirst(Auth::user()->username)); ?></h6>

                <?php if(Auth::user()->role_id == env('APPROVER_ID')): ?>                            
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.messages')); ?>">Messages <?php if($messages>0): ?>(<strong><?php echo e($messages); ?></strong>)<?php endif; ?></a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.password-reset')); ?>">Change Password</a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(asset('manuals/approvers.pdf')); ?>" target="_blank" >User Manual</a></li>   
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('approver.settings')); ?>" >Settings</a></li>                              
                <?php endif; ?>

                <?php if(Auth::user()->role_id == env('SUPPLIER_ID')): ?>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('sms.auth.profile.view',Auth::id())); ?>">My Profile</a></li>  
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('sms.auth.profile.edit')); ?>">Update Profile</a></li> 
                    <?php if(Auth::user()->is_one_time== 1 && 
                        ( Auth::user()->supplier_details && 
                            Auth::user()->supplier_details->status == 'Active' && 
                            Auth::user()->supplier_details->apply_as_permanent_done == 0) ): ?>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('sms.auth.profile.permanent')); ?>">Apply as Regular Supplier</a></li> 
                    <?php endif; ?>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('sms.messages')); ?>">Messages <?php if($messages>0): ?>(<strong><?php echo e($messages); ?></strong>)<?php endif; ?></a></li>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('sms.password-reset')); ?>">Change Password</a></li>                             
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(asset('manuals/suppliers.pdf')); ?>" target="_blank" >User Manual</a></li>   
                <?php endif; ?>    
                <?php if(Auth::user()->role_id == env('EVALUATOR_ID')): ?>
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(route('evaluator.password-reset')); ?>">Change Password</a></li>  
                    <li class="menu-item"><a class="menu-link" href="<?php echo e(asset('manuals/evaluators.pdf')); ?>" target="_blank" >User Manual</a></li>   
                <?php endif; ?>                    
                    <li class="menu-item sub-menu"><a class="menu-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-front-form').submit();">Logout</a></li>

            </ul>  
        </li>
    <?php else: ?>
        <li class="menu-item"><a class="menu-link" href="<?php echo e(route('sp.login')); ?>">Login</a> </li>
    <?php endif; ?>
</ul>
<?php /**PATH C:\laragon\www\sms\resources\views/theme/pmc_sms/supplier-portal/layout/menu.blade.php ENDPATH**/ ?>