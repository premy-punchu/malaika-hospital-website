<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\DepartmentImage;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::latest()->paginate(6);
        return view('admin.departments.index', compact('departments'));
    }

    public function create()
    {
        return view('admin.departments.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'images.*' => 'image|max:2048'
        ]);

        $department = Department::create($request->only('name', 'description'));

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                DepartmentImage::create([
                    'department_id' => $department->id,
                    'image' => $image->store('departments', 'public')
                ]);
            }
        }

        return redirect()->route('departments.index');
    }

    public function show(Department $department)
    {
        $department->load('workers', 'images');
        return view('admin.departments.show', compact('department'));
    }
}
