<?php
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MarkController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\EnsureUserIsTeacher;
use Illuminate\Support\Facades\Route;
Route::get('marks/{group}/create', [MarkController::class, 'create'])->name('marks.create')->middleware(EnsureUserIsTeacher::class);
Route::post('marks/', [MarkController::class, 'store'])->name('marks.store')->middleware(EnsureUserIsTeacher::class);
Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::resource('subjects', SubjectController::class);
//Route::resource('marks', MarkController::class);
require __DIR__.'/auth.php';
