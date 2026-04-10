@extends('layouts.app')

@section('title', 'Quản lý lớp học')

@section('content')
    <div class="site-card">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="panel-label">Quản lý lớp học</p>
                <h1 class="mt-3 text-3xl font-semibold text-slate-900 dark:text-white">Danh sách lớp học</h1>
                <p class="mt-2 panel-text">Xem, sửa hoặc xóa lớp học. Hỗ trợ phân trang để quản lý nhiều lớp.</p>
            </div>
            <a href="{{ route('classrooms.create') }}" class="btn-primary w-full max-w-sm text-center lg:w-auto">Tạo lớp học mới</a>
        </div>

        @if (session('status'))
            <div class="alert-success mt-6">{{ session('status') }}</div>
        @endif

        <div class="mt-8 overflow-x-auto rounded-3xl border border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-950">
            <table class="min-w-full border-collapse text-left text-sm text-slate-700 dark:text-slate-200">
                <thead class="bg-slate-100 text-slate-900 dark:bg-slate-900 dark:text-slate-100">
                    <tr>
                        <th class="px-5 py-4 font-medium">Mã lớp</th>
                        <th class="px-5 py-4 font-medium">Tên lớp</th>
                        <th class="px-5 py-4 font-medium">Giáo viên</th>
                        <th class="px-5 py-4 font-medium">Mô tả</th>
                        <th class="px-5 py-4 font-medium">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($classrooms as $classroom)
                        <tr class="border-t border-slate-200 dark:border-slate-800">
                            <td class="px-5 py-4 font-medium text-slate-900 dark:text-slate-100">{{ $classroom->code }}</td>
                            <td class="px-5 py-4">{{ $classroom->name }}</td>
                            <td class="px-5 py-4">{{ $classroom->teacher }}</td>
                            <td class="px-5 py-4 text-slate-600 dark:text-slate-400">{{ \Illuminate\Support\Str::limit($classroom->description, 80) }}</td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap gap-3">
                                    <a href="{{ route('classrooms.edit', $classroom) }}" class="rounded-full border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 transition hover:bg-slate-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:hover:bg-slate-800">Sửa</a>
                                    <form action="{{ route('classrooms.destroy', $classroom) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa lớp này?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-full border border-red-500 bg-red-500/10 px-3 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-500 hover:text-white dark:text-red-200 dark:hover:bg-red-500">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-slate-600 dark:text-slate-400">Chưa có lớp học nào. Hãy thêm lớp mới.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $classrooms->links() }}</div>
    </div>
@endsection
