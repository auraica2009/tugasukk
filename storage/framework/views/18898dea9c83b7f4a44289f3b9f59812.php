

<?php $__env->startSection('content'); ?>
<form action="<?php echo e(route('login.process')); ?>" method="post">
    <?php echo csrf_field(); ?>
    <input type="email" name="email" id="">
    <br>
    <input type="text" name="password">
    <br>
    <button type="submit">Login</button>
</form>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\tugasukk\resources\views/auth/login.blade.php ENDPATH**/ ?>