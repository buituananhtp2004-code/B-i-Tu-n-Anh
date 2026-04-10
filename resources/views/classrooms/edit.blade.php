@extends('layouts.app')

@section('title', 'Sửa lớp học')

@section('content')
    <div class="site-card">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="panel-label">Sửa lớp học</p>
                <h1 class="mt-3 text-3xl font-semibold text-slate-900 dark:text-white">Chỉnh sửa lớp {{ $classroom->code }}</h1>
                <p class="mt-2 panel-text">Cập nhật thông tin lớp học và lưu lại thay đổi.</p>
            </div>
            <a href="{{ route('classrooms.index') }}" class="btn-secondary">Quay lại danh sách</a>
        </div>

        @if ($errors->any())
            <div class="alert-error mt-6">
                <p class="font-semibold">Có lỗi:</p>
                <ul class="mt-3 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('classrooms.update', $classroom) }}" class="mt-8 space-y-5">
            @csrf
            @method('PUT')
            <label class="block">
                <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Mã lớp</span>
                <input type="text" name="code" value="{{ old('code', $classroom->code) }}" required class="form-input" />
            </label>

            <label class="block">
                <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Tên lớp</span>
                <input type="text" name="name" value="{{ old('name', $classroom->name) }}" required class="form-input" />
            </label>

            <label class="block">
                <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Giáo viên</span>
                <input type="text" name="teacher" value="{{ old('teacher', $classroom->teacher) }}" required class="form-input" />
            </label>

            <label class="block">
                <span class="text-sm font-medium text-slate-700 dark:text-slate-200">Mô tả</span>
                <textarea name="description" rows="4" class="form-input">{{ old('description', $classroom->description) }}</textarea>
            </label>

            <button type="submit" class="btn-primary">Cập nhật lớp học</button>
        </form>
    </div>
@endsection
