<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo $__env->yieldContent('title', 'Doctor-Appointment-Management-System'); ?></title>

    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>

<header class="topbar">
    <a class="brand" href="<?php echo e(route('appointments.index')); ?>">
        Doctor-Appointment-Management-System
    </a>

    <nav>
        <a href="<?php echo e(route('appointments.index')); ?>">Appointments</a>
        <a href="<?php echo e(route('appointments.create')); ?>">New Appointment</a>

        <?php if(auth()->guard()->check()): ?>
            <span class="user-name"><?php echo e(auth()->user()->name); ?></span>

            <form action="<?php echo e(route('logout')); ?>" method="POST" class="logout-form">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-small btn-secondary">Logout</button>
            </form>
        <?php endif; ?>
    </nav>
</header>

<main class="container">
    <?php if(session('success')): ?>
        <div class="alert success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert error">
            <strong>Please correct the following errors:</strong>
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="footer">
    <h3>Doctor Appointment Management System</h3>
    <p>Created by Milan Kumar</p>
    <p>BCA Final Year Project Laravel | 2026</p>
    <p>&copy; 2026 All Rights Reserved</p>
</footer>

</body>
</html><?php /**PATH C:\laragon\www\Doctor-Appointment-Management-System\resources\views/layouts/app.blade.php ENDPATH**/ ?>