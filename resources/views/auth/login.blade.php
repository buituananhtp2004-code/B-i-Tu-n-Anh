@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
    <div class="split split-2">
        <div class="card">
            <span class="inline-flex rounded-full bg-red-100 px-4 py-1 text-sm font-semibold text-red-700 dark:bg-red-900/40 dark:text-red-200">Chào mừng trở lại</span>
            <div class="mt-6 space-y-4">
                <h1 class="panel-title">Đăng nhập vào hệ thống quản lý sinh viên</h1>
                <p class="panel-text">Nhập thông tin của bạn để truy cập hệ thống. Nếu bạn chưa có tài khoản, hãy đăng ký để bắt đầu.</p>
            </div>

            <div class="mt-8 grid gap-3 sm:grid-cols-2">
                <div class="info-card">
                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Nhanh chóng</p>
                    <p class="mt-2 panel-text">Đăng nhập chỉ với email và mật khẩu.</p>
                </div>
                <div class="info-card">
                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">An toàn</p>
                    <p class="mt-2 panel-text">Dữ liệu người dùng được bảo mật và xử lý bằng Eloquent.</p>
                </div>
            </div>
        </div>

        <div class="site-card-compact">
            <h2 class="text-2xl font-semibold text-slate-900 dark:text-white">Đăng nhập</h2>
            <p class="mt-2 panel-text">Nhập email và mật khẩu của bạn.</p>

            @if ($errors->any())
                <div class="alert-error mt-6">
                    <p class="font-semibold">Có lỗi xảy ra:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                @csrf
                <label class="block">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Email</span>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus class="form-input" />
                </label>

                <label class="block">
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Mật khẩu</span>
                    <input type="password" name="password" required class="form-input" />
                </label>

                <label class="inline-flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-red-500 focus:ring-red-500" />
                    Ghi nhớ đăng nhập
                </label>

                <button type="submit" class="btn-primary">Đăng nhập</button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-600 dark:text-slate-400">Chưa có tài khoản? <a href="{{ route('register') }}" class="font-semibold text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300">Đăng ký ngay</a></p>
        </div>
    </div>
@endsection
