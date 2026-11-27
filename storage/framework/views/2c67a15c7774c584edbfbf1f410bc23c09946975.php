<?php if ($errors->has($inputName)) :
if (isset($message)) { $messageCache = $message; }
$message = $errors->first($inputName); ?>
    <span class="invalid-feedback" role="alert" style="display: block;">
        <strong><?php echo e($message); ?></strong>
    </span>
<?php unset($message);
if (isset($messageCache)) { $message = $messageCache; }
endif; ?>
<?php /**PATH C:\laragon\www\sms\resources\views/components/error.blade.php ENDPATH**/ ?>