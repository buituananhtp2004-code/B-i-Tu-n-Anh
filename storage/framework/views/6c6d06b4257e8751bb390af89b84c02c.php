

<?php $__env->startSection('title', 'Đăng ký'); ?>

<?php $__env->startSection('content'); ?>
    <div class="grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
        <div class="site-card">
            <span class="inline-flex rounded-full bg-orange-100 px-4 py-1 text-sm font-semibold text-orange-700 dark:bg-orange-900/40 dark:text-orange-200">Bắt đầu ngay</span>
            <div class="mt-6 space-y-4">
                <h1 class="panel-title">Tạo tài khoản quản lý sinh viên</h1>
                <p class="panel-text">Điền thông tin bên dưới để tạo tài khoản, quản lý dữ liệu sinh viên và truy cập trang dashboard.</p>
            </div>

            <div class="mt-8 grid gap-3 sm:grid-cols-2">
                <div class="info-card">
                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Nhanh gọn</p>
                    <p class="mt-2 panel-text">Mẫu đăng ký gọn nhẹ, tối ưu cho người dùng mới.</p>
                </div>
                <div class="info-card">
                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Sẵn sàng sử dụng</p>
                    <p class="mt-2 panel-text">Tài khoản sẽ được đăng nhập tự động sau khi đăng ký thành công.</p>
                </div>
            </div>
        </div>

        <div class="site-card-compact">
            <h2 class="text-2xl font-semibold text-slate-900 dark:text-white">Đăng ký</h2>
            <p class="mt-2 panel-text">Khởi tạo tài khoản quản trị để vào trang quản lý.</p>

            <?php if($errors->any()): ?>
                <div class="alert-error mt-6">
                    <p class="font-semibold">Vui lòng sửa các lỗi sau:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('register')); ?>" class="mt-8 space-y-5">
                <?php echo csrf_field(); ?>
                <label class="block">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Họ và tên</span>
                    <input type="text" name="name" value="<?php echo e(old('name')); ?>" required autofocus class="form-input" />
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Email</span>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" required class="form-input" />
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Mật khẩu</span>
                    <input type="password" name="password" required class="form-input" />
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Xác nhận mật khẩu</span>
                    <input type="password" name="password_confirmation" required class="form-input" />
                </label>

                <button type="submit" class="btn-primary">Tạo tài khoản</button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-400">Đã có tài khoản? <a href="<?php echo e(route('login')); ?>" class="font-semibold text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300">Đăng nhập</a></p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\quanlysv\resources\views/auth/register.blade.php ENDPATH**/ ?>