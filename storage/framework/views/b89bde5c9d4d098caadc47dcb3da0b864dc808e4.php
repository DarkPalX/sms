<?php $page = $item->page; ?>
<?php if(!empty($page) && $item->is_page_type() && $page->is_published()): ?>
    <li class="menu-item" <?php if(url()->current() == $page->get_url() || ($page->id == 1 && url()->current() == env('APP_URL'))): ?> class="current-menu" <?php endif; ?> <?php if($item->has_sub_menus()): ?> class="" <?php endif; ?>>
        <a class="menu-link" href="<?php echo e($page->get_url()); ?>">
            <?php if(!empty($page->label)): ?>
                <?php echo e($page->label); ?>

            <?php else: ?>
                <?php echo e($page->name); ?>

            <?php endif; ?>
        </a>
        <?php if($item->has_sub_menus()): ?>
            <ul>
                <?php $__currentLoopData = $item->sub_pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.layout.menu-item', ['item' => $subItem], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        <?php endif; ?>
    </li>
<?php elseif($item->is_external_type()): ?>
    <li class="menu-item">
        <a class="menu-link" href="<?php echo e($item->uri); ?>" target="<?php echo e($item->target); ?>"><?php echo e($item->label); ?></a>
        <?php if($item->has_sub_menus()): ?>
            <ul>
                <?php $__currentLoopData = $item->sub_pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('theme.'.env('FRONTEND_TEMPLATE', 'cerebro').'.layout.menu-item', ['item' => $subItem], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        <?php endif; ?>
    </li>
<?php endif; ?>
<?php /**PATH C:\laragon\www\sms\resources\views/theme/pmc_sms/supplier-portal/layout/menu-item.blade.php ENDPATH**/ ?>