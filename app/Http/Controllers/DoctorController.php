<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use Illuminate\Support\Facades\Storage;


class DoctorController extends Controller
{
    public function createDoctor(){
        $doctors = Doctor::latest()->paginate(10);
        return view('admin.doctor.create', compact('doctors'));
    }

    public function  storeDoctor(Request $request){
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:40048',
        ]);

        if($request->hasFile('image')){
            $data['image'] = $request->file('image')->store('doctors', 'public');
        }

        Doctor::create($data);
        return redirect()->back()->with('success', 'Doctor added successfully');
    }


    public function editDoctor(Doctor $doctor){
        return view('admin.doctor.edit', compact('doctor'));
    }

    public function updateDoctor(Request $request, Doctor $doctor){
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if($data->hasFile('image')){
            if($doctor->image){
                Storage::disk('public')->delete($doctor->image);
            }
            $data['image'] = $request->file('image')->store('doctors', 'public');
        }
        $doctor->update($data);
        return redirect()->back()->with('success', 'Doctor updated successfully');
    }

    public function destoryDoctor(Doctor $doctor){
        if($doctor->image){
            Storage::disk('public')->delete($doctor->image);
        }
        $doctor->delete();
        return redirect()->back()->with('success', 'Doctor updated successfully');
    }
}
