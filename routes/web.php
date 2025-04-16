<?php
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MarkController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\EnsureUserIsTeacher;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;
Route::get('marks/create', [MarkController::class, 'create'])->name('marks.create')->middleware(EnsureUserIsTeacher::class);
Route::post('marks/', [MarkController::class, 'store'])->name('marks.store')->middleware(EnsureUserIsTeacher::class);
Route::get('/', [DashboardController::class, 'index'])->middleware(['auth', 'verified']);


Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::resource('subjects', SubjectController::class);

Route::post('/group/create', [AdminController::class, 'createGroup'])
    ->name('group.create')
    ->middleware('auth', EnsureUserIsAdmin::class);
Route::post('/user/register', [AdminController::class, 'registerUser'])
    ->name('user.register')
    ->middleware('auth', EnsureUserIsAdmin::class);
    Route::get('/admin/groups/{group}/detailed-statistics', [AdminController::class, 'detailedGroupStatistics'])
    ->name('admin.group.detailed-statistics')->middleware('auth', EnsureUserIsAdmin::class);
require __DIR__ . '/auth.php';
