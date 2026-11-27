<div class="modal-header">
    <h5 class="modal-title" id="exampleModalCenterTitle" style="display: flex; flex-direction: row; align-items: flex-end; gap: 4px;">
    	<span>
    		<svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24">
    		  <path stroke="gray" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 13 16h-2a3.987 3.987 0 0 0-3.951 3.512A8.948 8.948 0 0 0 12 21Zm3-11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
    		</svg>
    	</span>
    	Profile
    </h5>
    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body" id="profile_body">
	<table class="table-sm" style="font-size:15px;">
		<tr>
			<td>Name:</td>
			<td><?php echo e($supplier->name); ?></td>
		</tr>
		<tr>
			<td>Address:</td>
			<td><?php echo e($supplier->address); ?></td>
		</tr>
		<tr>
			<td>Territory:</td>
			<td><?php echo e($supplier->territory); ?></td>
		</tr>
		<tr>
			<td>Contact Person:</td>
			<td><?php echo e($supplier->contact_person); ?> <?php echo e($supplier->designation ? '('.$supplier->designation.')' : ''); ?></td>
		</tr>
		<tr>
			<td>Email:</td>
			<td><?php echo e($supplier->email); ?></td>
		</tr>

		<?php if(!is_null($supplier->contact_person1) && $supplier->contact_person1 != '' ): ?>

		<tr>
			<td>Contact Person 1:</td>
			<td><?php echo e($supplier->contact_person1); ?> (<?php echo e($supplier->designation1); ?>)</td>
		</tr>
		<tr>
			<td>Email:</td>
			<td><?php echo e($supplier->email1); ?></td>
		</tr>

		<?php endif; ?>

		<?php if(!is_null($supplier->contact_person2) && $supplier->contact_person2 != '' ): ?>
		
		<tr>
			<td>Contact Person 2:</td>
			<td><?php echo e($supplier->contact_person2); ?> (<?php echo e($supplier->designation2); ?>)</td>
		</tr>
		<tr>
			<td>Email:</td>
			<td><?php echo e($supplier->email2); ?></td>
		</tr>

		<?php endif; ?>

		<?php if(!is_null($supplier->contact_person3) && $supplier->contact_person3 != '' ): ?>
		<tr>
			<td>Contact Person 3:</td>
			<td><?php echo e($supplier->contact_person3); ?> (<?php echo e($supplier->designation3); ?>)</td>
		</tr>
		<tr>
			<td>Email:</td>
			<td><?php echo e($supplier->email3); ?></td>
		</tr>
		<?php endif; ?>

		<?php if(!is_null($supplier->contact_person4) && $supplier->contact_person4 != '' ): ?>
		<tr>
			<td>Contact Person 4:</td>
			<td><?php echo e($supplier->contact_person4); ?> (<?php echo e($supplier->designation4); ?>)</td>
		</tr>
		<tr>
			<td>Email:</td>
			<td><?php echo e($supplier->email4); ?></td>
		</tr>
		<?php endif; ?>
		

		<tr>
			<td>Status:</td>
			<td><?php echo e($supplier->status == 'Approved' ? 'Screened' : $supplier->status); ?></td>
		</tr>
		<?php if($supplier->status != 'Pending'): ?>
		<tr>
			<td>Remarks:</td>
			<td><?php echo e($supplier->remarks); ?></td>
		</tr>
		<?php endif; ?>
		<tr>
			<td valign="top">Commodities:</td>
			<td><br>
				<ul>
					<?php if($supplier->commodities): ?>
						<?php $__empty_1 = true; $__currentLoopData = explode("|", $supplier->commodities); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
							<li><?php echo e($c); ?></li>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
						<?php endif; ?>
					<?php endif; ?>
				</ul>
				
		</tr>
		<tr>
			<td valign="top">Sample Products:</td>
			<td>
				<?php if(count($supplier->products)): ?>
					<?php if(!is_null($supplier->products->first()->description)): ?>
						<?php 
							$pl = $supplier->products->first()->description;
							$pl = explode(",", $pl);
						?>
						<br>
						<?php $__currentLoopData = $pl; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<p><?php echo e($product); ?></p>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					<?php endif; ?>
				<?php endif; ?>
			</td>
		</tr>
		<tr>
			<td>
				<label for="form-check-label">
					<input type="checkbox" name="one_time" value="1" id="one-time"> One Time Transaction 
				</label>
			</td>
		</tr>
		
	</table>
	<form method="POST" name="approve_form" id="approve_form" action="<?php echo e(route('supplier-applicants.approve')); ?>">
		<?php echo csrf_field(); ?>
		<input type="hidden" value="<?php echo e($supplier->id); ?>" name="supplier_id">
		<input type="hidden" id="hidden_action" name="hidden_action">
		<input type="hidden" id="remarks_hidden" name="remarks">
		<input type="hidden" id="is_one_time" name="is_one_time" value="0">
	</form>
</div>
<div class="modal-footer">
	<div class="col-md-12 text-right" style="display: flex; flex-direction: row; align-items: center; gap: 12px; justify-content: flex-end;">

	<?php if($supplier->Hasaccount == 0): ?>
		<?php if($supplier->status == 'Pending' ): ?>
			<a href="javascript:void(0)" onclick="showRemarksField(this);" class="btn btn-success" actionn="approve" style="display: flex; align-items: center; gap: 6px; width: fit-content;">
				<span style="line-height: 0;">
					<svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24">
					  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11c.889-.086 1.416-.543 2.156-1.057a22.323 22.323 0 0 0 3.958-5.084 1.6 1.6 0 0 1 .582-.628 1.549 1.549 0 0 1 1.466-.087c.205.095.388.233.537.406a1.64 1.64 0 0 1 .384 1.279l-1.388 4.114M7 11H4v6.5A1.5 1.5 0 0 0 5.5 19v0A1.5 1.5 0 0 0 7 17.5V11Zm6.5-1h4.915c.286 0 .372.014.626.15.254.135.472.332.637.572a1.874 1.874 0 0 1 .215 1.673l-2.098 6.4C17.538 19.52 17.368 20 16.12 20c-2.303 0-4.79-.943-6.67-1.475"/>
					</svg>
				</span>
				Approve
			</a>
			<a href="javascript:void(0);" onclick="showRemarksField(this);" class="btn btn-warning" id="disapprove_link" data-action="<?php echo e(route('supplier-applicants.disapprove', $supplier->id)); ?>" style="display: flex; align-items: center; gap: 6px; width: fit-content;">
				<span>
					<svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24">
					  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13c-.889.086-1.416.543-2.156 1.057a22.322 22.322 0 0 0-3.958 5.084 1.6 1.6 0 0 1-.582.628 1.549 1.549 0 0 1-1.466.087 1.587 1.587 0 0 1-.537-.406 1.666 1.666 0 0 1-.384-1.279l1.389-4.114M17 13h3V6.5A1.5 1.5 0 0 0 18.5 5v0A1.5 1.5 0 0 0 17 6.5V13Zm-6.5 1H5.585c-.286 0-.372-.014-.626-.15a1.797 1.797 0 0 1-.637-.572 1.873 1.873 0 0 1-.215-1.673l2.098-6.4C6.462 4.48 6.632 4 7.88 4c2.302 0 4.79.943 6.67 1.475"/>
					</svg>
				</span>
				Disapprove
			</a>
		<?php endif; ?>
	<?php endif; ?>

	<?php if($supplier->status == 'Approved' && $supplier->Hasaccount != 0): ?>

		<h5 class="d-block">Screened By: <?php echo e($supplier->approved_by); ?></h5>
		<h5 class="d-block">Date: <?php echo e(\Carbon\Carbon::parse($supplier->approved_time)->toDateTimeString()); ?></h5>

	<?php endif; ?>

	<?php if($supplier->status == 'Disapproved'): ?>

		<h5 class="d-block">Disapproved By: <?php echo e($supplier->disapproved_by); ?></h5>
		<h5 class="d-block">Disapproved Date: <?php echo e(\Carbon\Carbon::parse($supplier->disapproved_time)->toDateTimeString()); ?></h5>

	<?php endif; ?>

		<a href="mailto:<?php echo e($supplier->email); ?>" class="btn btn-info" style="display: flex; align-items: center; gap: 6px; width: fit-content;">
			<span style="line-height: 0;">
				<svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24">
				  <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m3.5 5.5 7.893 6.036a1 1 0 0 0 1.214 0L20.5 5.5M4 19h16a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z"/>
				</svg>
			</span>
			Email
		</a>
	</div>
</div>
        <?php /**PATH C:\laragon\www\sms\resources\views/admin/supplier/applicants/profile.blade.php ENDPATH**/ ?>