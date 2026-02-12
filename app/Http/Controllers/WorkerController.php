<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Worker;
use App\Models\Department;


class WorkerController extends Controller
{
    public function index()
    {
        $workers = Worker::with('department')->latest()->paginate(10);
        return view('admin.workers.index', compact('workers'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('admin.workers.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'email' => 'nullable|email'
        ]);

        Worker::create($request->all());

        return redirect()->route('workers.index')
            ->with('success', 'Worker created successfully');
    }

    public function edit(Worker $worker)
    {
        $departments = Department::all();
        return view('admin.workers.edit', compact('worker', 'departments'));
    }

    public function update(Request $request, Worker $worker)
    {
        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'email' => 'nullable|email'
        ]);

        $worker->update($request->all());

        return redirect()->route('workers.index')
            ->with('success', 'Worker updated successfully');
    }

    public function destroy(Worker $worker)
    {
        $worker->delete();

        return redirect()->route('workers.index')
            ->with('success', 'Worker deleted successfully');
    }
}
