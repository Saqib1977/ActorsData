<!DOCTYPE html>
<html>
<head>
    <title>Actor Submission</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<div class="mb-4">
    <a href="<?php echo e(route('actors.create')); ?>">Submit Actor</a> |
    <a href="<?php echo e(route('actors.index')); ?>">View Submissions</a>
</div>
<?php echo $__env->yieldContent('content'); ?>
</body>
</html>
<?php /**PATH /home/saqib/ActorsData/resources/views/layout.blade.php ENDPATH**/ ?>