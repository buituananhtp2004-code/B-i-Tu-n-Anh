<!DOCTYPE html>
<html lang="vi">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title><?php echo e(config('app.name', 'Laravel')); ?> - <?php echo $__env->yieldContent('title'); ?></title>
        <link rel="stylesheet" href="<?php echo e(asset('css/site.css')); ?>" />
    </head>
    <body class="app-shell">
        <header class="header">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-6 py-4 lg:px-8">
                <a href="<?php echo e(url('/')); ?>" class="inline-flex items-center gap-2 text-lg font-semibold text-slate-900 dark:text-slate-100">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-gradient-to-br from-red-500 to-orange-500 text-white shadow-lg shadow-red-200/30">Q</span>
                    Quản lý sinh viên
                </a>

                <nav class="flex flex-wrap items-center gap-3 text-sm">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="btn-secondary">Dashboard</a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn-ghost">Logout</button>
                        </form>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="btn-secondary">Đăng nhập</a>
                        <a href="<?php echo e(route('register')); ?>" class="btn-ghost">Đăng ký</a>
                    <?php endif; ?>
                </nav>
            </div>
        </header>

        <main class="flex-1 py-12 px-4 sm:px-6 lg:px-8">
            <div class="mx-auto w-full max-w-6xl">
                <?php if(session('status')): ?>
                    <div class="alert-success">
                        <?php echo e(session('status')); ?>

                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </main>
    </body>
</html>
<?php /**PATH C:\xampp\htdocs\quanlysv\resources\views/layouts/app.blade.php ENDPATH**/ ?>