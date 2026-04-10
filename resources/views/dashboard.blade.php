@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-8">
        <section class="site-card">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="panel-label">Bảng điều khiển</p>
                    <h1 class="mt-3 text-3xl font-semibold text-slate-900 dark:text-white">Xin chào, {{ Auth::user()->name }}!</h1>
                    <p class="mt-2 max-w-2xl panel-text">Bạn đã đăng nhập thành công. Đây là trang quản lý hệ thống sinh viên của bạn.</p>
                </div>

                <div class="info-card">
                    <p class="font-semibold">Email của bạn</p>
                    <p class="mt-2">{{ Auth::user()->email }}</p>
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
                <p class="panel-label">Lớp học</p>
                <p class="mt-4 text-xl font-semibold text-slate-900 dark:text-white">Quản lý lớp học</p>
                <p class="mt-3 panel-text">Xem danh sách lớp, thêm mới, sửa hoặc xóa lớp học.</p>
                <a href="{{ route('classrooms.index') }}" class="mt-4 inline-flex rounded-full border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 transition hover:border-slate-400 hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800">Vào quản lý lớp</a>
            </article>

            <article class="site-card-compact">
                <p class="panel-label">Hỗ trợ</p>
                <p class="mt-4 text-xl font-semibold text-slate-900 dark:text-white">Luôn sẵn sàng</p>
                <p class="mt-3 panel-text">Đây là trang bắt đầu để bạn phát triển và mở rộng chức năng quản lý.</p>
            </article>
        </section>
    </div>
@endsection
