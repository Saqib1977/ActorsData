<?php $__env->startSection('content'); ?>
    <h2>Past Submissions</h2>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>First Name</th>
            <th>Address</th>
            <th>Gender</th>
            <th>Height</th>
        </tr>
        </thead>
        <tbody>
        <?php $__currentLoopData = $actors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $actor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($actor->first_name); ?></td>
                <td><?php echo e($actor->address); ?></td>
                <td><?php echo e($actor->gender ?? 'N/A'); ?></td>
                <td><?php echo e($actor->height ?? 'N/A'); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/saqib/ActorsData/resources/views/actors/index.blade.php ENDPATH**/ ?>