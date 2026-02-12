<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;


Route::get('/', [IndexController::class, 'homeIndex'])->name('index.home');
Route::get('/contact-us', [IndexController::class, 'homeContact'])->name('contact.us');
Route::get('/progress-flow', [IndexController::class, 'ourFlow'])->name('flow.us');
Route::get('/welcome-note', [IndexController::class, 'welcomeNote'])->name('welcome.note');
Route::get('/about-us', [IndexController::class, 'aboutUs'])->name('about.us');
Route::get('/our-background-history', [IndexController::class, 'ourHistory'])->name('Our.Hitory');
Route::get('/our-mission', [IndexController::class, 'ourMission'])->name('our.mission');

#services routes
Route::get('/our-services', [IndexController::class, 'ourServices'])->name('our.services');
Route::get('/service/{slug}', [IndexController::class, 'showServices'])->name('our.services.show');

#departemnt route
Route::get('/our-departments', [IndexController::class, 'ourDepartements'])->name('our.department');

#case study Routes
Route::get('/our-case-studies', [IndexController::class, 'caseIndexPage'])->name('case.study.index');
Route::get('/our-case-studies/{slug}', [IndexController::class, 'caseIndexShow'])->name('case.study.index.show');

#blog routes
Route::get('blogging', [IndexController::class, 'blogIndexPage'])->name('blog.index.page');

Route::prefix('clinic')->group(function(){
    Route::get('dental-clinic', [IndexController::class, 'dentalClinic'])->name('dental.clinic');
    Route::get('rch-clinic', [IndexController::class, 'rchClinic'])->name('rch.clinic');
});