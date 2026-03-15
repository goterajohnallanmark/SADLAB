<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Termwind\Components\Raw;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\EnrollmentController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //route for user management
    Route::get('users/index', [ProfileController::class, 'index'])->name('users.index');
    Route::get('users/create', [ProfileController::class, 'create'])->name('users.create');
    Route::post('users/store', [ProfileController::class, 'store'])->name('users.store');
    Route::get('users/edit/{id}', [ProfileController::class, 'editUser'])->name('users.edit');
    Route::put('users/update/{id}', [ProfileController::class, 'updateUser'])->name('users.update');
    Route::delete('users/destroy/{id}', [ProfileController::class, 'destroyUser'])->name('users.destroy');

    //route for subject management
    Route::get('subjects/index', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('subjects/create', [SubjectController::class, 'create'])->name('subjects.create');
    Route::post('subjects/store', [SubjectController::class, 'store'])->name('subjects.store');
    Route::get('subjects/edit/{subject}', [SubjectController::class, 'edit'])->name('subjects.edit');
    Route::put('subjects/update/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('subjects/destroy/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

    //route for enrollment management
    Route::get('enrollment/index',[EnrollmentController::class, 'index'])->name('enrollment.index');
});

require __DIR__.'/auth.php';
