<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\WorkerController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\CaseStudyController;


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('services', ServiceController::class)->except('show');
    Route::get('/service/{slug}', [ServiceController::class, 'show'])->name('services.show');

    Route::resource('departments', DepartmentController::class)->only(['index','create','store','show']);
    Route::post('/workers', [WorkerController::class, 'store'])->name('workers.store');
    Route::resource('workers', WorkerController::class);

    Route::get('doctors-create', [DoctorController::class, 'createDoctor'])->name('doctor.create');
    Route::post('doctors-store', [DoctorController::class, 'storeDoctor'])->name('store.doctor');
    Route::get('doctors-edit', [DoctorController::class, 'editDoctor'])->name('edit.doctor');
    Route::put('doctor-update', [DoctorController::class, 'updateDoctor'])->name('update.doctor');
    Route::delete('doctor-delete', [DoctorController::class, 'destoryDoctor'])->name('doctors.destroy');


    Route::resource('case-studies', CaseStudyController::class);
    Route::post('case-studies-store', [CaseStudyController::class, 'caseStudyStore'])->name('case.study.store');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__. '/front.php';