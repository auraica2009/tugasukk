

<?php $__env->startSection('title', 'Daftar Siswa'); ?>

<?php $__env->startSection('content'); ?>
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Siswa</h5>
        <a href="<?php echo e(route('siswa.create')); ?>" class="btn btn-primary btn-sm">+ Tambah Siswa</a>
    </div>
    <div class="card-body">
        <?php if(session('success')): ?>
        <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

    <table class="table table-striped table-bordered">
        <thead clalss="table-dark">
            <tr>
               <th>No</th>
               <th>NIS</th>
               <th>Nama</th>
               <th>kelamin</th>
               <th>agama</th>
               <th>alamat</th>
               <th>foto</th>
            </tr>
        </thead>
        <tbody>
               <?php $__empty_1 = true; $__currentLoopData = $siswa; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
               <td><?php echo e($loop->iteration); ?></td>
               <td><?php echo e($s->nis); ?></td>
               <td><?php echo e($s->nama); ?></td>
               <td><?php echo e($s->kelamin); ?></td>
               <td><?php echo e($s->agama); ?></td>
               <td><?php echo e($s->alamat); ?></td>
               <td><?php echo e($s->foto); ?></td>
               <td>
                   <a href="<?php echo e(route('siswa.edit', $s->id)); ?>" class="btn btn-warning 
                   btn-sm">Edit</a>
                   <form action="<?php echo e(route('siswa.destroy', $s->id)); ?>" method="POST" 
                   class="d-inline">
                       <?php echo csrf_field(); ?>
                       <?php echo method_field('DELETE'); ?>
                       <button onclick="return confirm('yakin hapus data ini?')"
                       class="btn btn-danger btn-sm">Hapus</button>
                   </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
               <td colspan="5" class="text-center">Belum ada data</td>
            </tr>
            <?php endif; ?>
            </tbody>
       </table>
    </div>
</div>
<?php $__env->stopSection(); ?>



<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\tugasukk\resources\views/siswa/index.blade.php ENDPATH**/ ?>