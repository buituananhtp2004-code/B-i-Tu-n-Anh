

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
    <div class="space-y-8">
        <section class="site-card">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="panel-label">Bảng điều khiển</p>
                    <h1 class="mt-3 text-3xl font-semibold text-slate-900 dark:text-white">Xin chào, <?php echo e(Auth::user()->name); ?>!</h1>
                    <p class="mt-2 max-w-2xl panel-text">Bạn đã đăng nhập thành công. Đây là trang quản lý hệ thống sinh viên của bạn.</p>
                </div>

                <div class="info-card">
                    <p class="font-semibold">Email của bạn</p>
                    <p class="mt-2"><?php echo e(Auth::user()->email); ?></p>
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <article class="site-card-compact">
                <p class="panel-label">Tổng quan</p>
                <p class="mt-4 text-xl font-semibold text-slate-900 dark:text-white">Sẵn sàng quản lý</p>
                <p class="mt-3 panel-text">Truy cập để thêm hoặc cập nhật thông tin sinh viên, lớp học và báo cáo.</p>
            </article>

            <article class="site-card-compact">
                <p class="panel-label">Nhiệm vụ</p>
                <p class="mt-4 text-xl font-semibold text-slate-900 dark:text-white">Thêm dữ liệu</p>
                <p class="mt-3 panel-text">Bạn có thể bắt đầu bằng cách tạo tài khoản sinh viên hoặc sắp xếp lớp học.</p>
            </article>

            <article class="site-card-compact">
                <p class="panel-label">Hỗ trợ</p>
                <p class="mt-4 text-xl font-semibold text-slate-900 dark:text-white">Luôn sẵn sàng</p>
                <p class="mt-3 panel-text">Đây là trang bắt đầu để bạn phát triển và mở rộng chức năng quản lý.</p>
            </article>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\quanlysv\resources\views/dashboard.blade.php ENDPATH**/ ?>