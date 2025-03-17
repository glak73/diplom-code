<?php
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MarkController;
use App\Http\Controllers\DashboardController;
use App\Http\Middleware\EnsureUserIsTeacher;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;
Route::get('marks/create', [MarkController::class, 'create'])->name('marks.create')->middleware(EnsureUserIsTeacher::class);
Route::post('marks/', [MarkController::class, 'store'])->name('marks.store')->middleware(EnsureUserIsTeacher::class);
Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::resource('subjects', SubjectController::class);

Route::post('/group/create', [DashboardController::class, 'createGroup'])
    ->name('group.create')
    ->middleware('auth', EnsureUserIsAdmin::class);
Route::post('/student/register', [DashboardController::class, 'registerStudent'])
    ->name('student.register')
    ->middleware('auth', EnsureUserIsAdmin::class);
    require __DIR__ . '/auth.php';
