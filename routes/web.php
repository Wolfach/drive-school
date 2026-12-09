<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DriveSchoolController;
use App\Http\Controllers\NewAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;

// Главная
Route::get('/', [DriveSchoolController::class, 'index'])->name('home');

// Статические страницы
use App\Http\Controllers\PageController;

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/navigation-help', [PageController::class, 'navigationHelp'])->name('navigation.help');
Route::get('/instructor/{id}', [PageController::class, 'instructorDetails'])->name('instructor.details');

// Авторизация
Route::get('register', [NewAuthController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [NewAuthController::class, 'register']);
Route::get('login', [NewAuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [NewAuthController::class, 'login']);
Route::post('logout', [NewAuthController::class, 'logout'])->name('logout');

// Личный кабинет (только для авторизованных)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/enroll', [DashboardController::class, 'enroll'])->name('dashboard.enroll');
    Route::post('/dashboard/pay/{enrollment}', [DashboardController::class, 'pay'])->name('dashboard.pay');
    
    // Новые маршруты для работы с расписанием
    Route::post('/dashboard/book', [DashboardController::class, 'bookSlot'])->name('dashboard.book');
    Route::post('/dashboard/cancel/{schedule}', [DashboardController::class, 'cancelSlot'])->name('dashboard.cancel');
});

// Админ-панель
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/instructor', [AdminController::class, 'createInstructor'])->name('admin.instructor.create');
    
    // Создание свободного времени
    Route::post('/slot', [AdminController::class, 'createSlot'])->name('admin.slot.create');
    
    // Старый маршрут для назначения (если оставили метод addSchedule)
    Route::post('/schedule', [AdminController::class, 'addSchedule'])->name('admin.schedule.create');
});

require __DIR__.'/settings.php';