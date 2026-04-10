<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function index()
    {
        $classrooms = Classroom::orderBy('created_at', 'desc')->paginate(10);

        return view('classrooms.index', compact('classrooms'));
    }

    public function create()
    {
        return view('classrooms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:classrooms,code'],
            'teacher' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Classroom::create($request->only(['name', 'code', 'teacher', 'description']));

        return redirect()->route('classrooms.index')->with('status', 'Lớp học đã được tạo thành công.');
    }

    public function edit(Classroom $classroom)
    {
        return view('classrooms.edit', compact('classroom'));
    }

    public function update(Request $request, Classroom $classroom)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:classrooms,code,' . $classroom->id],
            'teacher' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $classroom->update($request->only(['name', 'code', 'teacher', 'description']));

        return redirect()->route('classrooms.index')->with('status', 'Thông tin lớp học đã được cập nhật.');
    }

    public function destroy(Classroom $classroom)
    {
        $classroom->delete();

        return redirect()->route('classrooms.index')->with('status', 'Lớp học đã được xóa.');
    }
}
