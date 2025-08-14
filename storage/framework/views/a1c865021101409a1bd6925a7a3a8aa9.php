<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e(config('app.name', 'AURA')); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="site-header">
        <div class="header-container">
            <div class="logo">
                <a href="<?php echo e(url('/')); ?>">AURA</a>
            </div>
            <nav class="main-nav"></nav>
            <div class="user-nav">
                <?php if(auth()->guard()->check()): ?>
                    <span class="user-name">
                        <i class="fas fa-user"></i> <?php echo e(Auth::user()->name); ?>

                    </span>
                    <a href="<?php echo e(route('cart.show')); ?>">Cart</a>
                    <form action="<?php echo e(route('logout')); ?>" method="POST" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="logout-button">Logout</button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>">Login</a>
                    <a href="<?php echo e(route('register')); ?>" class="register-button">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    <main class="page-container">
        <?php echo $__env->yieldContent('content'); ?>
    </main>
    <footer class="site-footer">
        <p>&copy; <?php echo e(date('Y')); ?> AURA. All rights reserved.</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
<?php /**PATH D:\Projects\my-clothing-store\resources\views/layouts/app.blade.php ENDPATH**/ ?>