

<?php $__env->startSection('content'); ?>
<h2>Tambah Siswa</h2>

<form action="<?php echo e(route('siswa.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <input type="text" name="nis" placeholder="NIS"><br><br>
    <input type="text" name="nama" placeholder="Nama Siswa"><br><br>
    <select name="kelamin">
        <option value="">-- Pilih Kelamin --</option>
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
    </select><br><br>
    <input type="text" name="agama" placeholder="Agama"><br><br>
    <input type="text" name="alamat" placeholder="Alamat"><br><br>
    <button type="submit">Simpan</button>
</form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\tugasukk\resources\views/siswa/create.blade.php ENDPATH**/ ?>