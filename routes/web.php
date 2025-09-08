<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JlptClassController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuperadminUserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SswClassController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\NewsController;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// SSW Preparation standalone page
Route::get('/ssw-preparation', [SswClassController::class, 'preparationPage'])->name('ssw.preparation');

Route::get('/news', [NewsController::class, 'publicIndex']);
Route::get('/news/{slug}', [NewsController::class, 'publicShow'])->name('news.show');

// Secure image serving
Route::get('/images/{path}', [NewsController::class, 'serveImage'])->where('path', '.*');

// Debug route to test image serving
Route::get('/test-image', function() {
    $news = \App\Models\News::whereNotNull('thumbnail_url')->first();
    if ($news) {
        $url = url('images/' . $news->thumbnail_url);
        return "Image URL: " . $url . "<br>Direct storage URL: " . asset('storage/' . $news->thumbnail_url);
    }
    return "No news with thumbnails found";
});
// Auth
Route::get('/sign-in', [AuthController::class, 'showLogin'])->name('login');
Route::post('/sign-in', [AuthController::class, 'login'])->name('login.perform');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/sign-up', [AuthController::class, 'showRegister'])->name('register');
Route::post('/sign-up', [AuthController::class, 'register'])->name('register.perform');
// Student page
Route::get('/jlpt-preparation', [JlptClassController::class, 'preparationPage'])->name('jlpt.preparation');

// Admin page (restricted to admin or superadmin)
Route::get('/jlpt-preparation-admin', [JlptClassController::class, 'index'])
    ->middleware('adminOrSuperadmin')
    ->name('jlpt.admin');

// SSW admin page (restricted)
Route::middleware('adminOrSuperadmin')->group(function () {
    Route::get('/ssw-preparation-admin', [SswClassController::class, 'index'])->name('ssw.admin');
    Route::post('/ssw-classes', [SswClassController::class, 'store'])->name('ssw-classes.store');
    Route::get('/ssw-classes/{sswClass}/edit', [SswClassController::class, 'edit'])->name('ssw-classes.edit');
    Route::put('/ssw-classes/{sswClass}', [SswClassController::class, 'update'])->name('ssw-classes.update');
    Route::delete('/ssw-classes/{sswClass}', [SswClassController::class, 'destroy'])->name('ssw-classes.destroy');
});

// Superadmin user management
Route::middleware('superadmin')->group(function () {
    Route::get('/superadmin/users', [SuperadminUserController::class, 'index'])->name('superadmin.users');
    Route::post('/superadmin/users/{user}/role', [SuperadminUserController::class, 'updateRole'])->name('superadmin.users.role');
    Route::post('/superadmin/users/{user}/password', [SuperadminUserController::class, 'changePassword'])->name('superadmin.users.password');
    Route::delete('/superadmin/users/{user}', [SuperadminUserController::class, 'destroy'])->name('superadmin.users.delete');
});

// Enrollments management (admin or superadmin) – keep delete only; list moved into program pages
Route::middleware('adminOrSuperadmin')->group(function () {
    Route::delete('/superadmin/enrollments/{enrollment}', [EnrollmentController::class, 'destroy'])->name('superadmin.enrollments.delete');
    // News management
    Route::get('/superadmin/news', [NewsController::class, 'index'])->name('superadmin.news');
    Route::post('/superadmin/news', [NewsController::class, 'store'])->name('superadmin.news.store');
    Route::put('/superadmin/news/{news}', [NewsController::class, 'update'])->name('superadmin.news.update');
    Route::delete('/superadmin/news/{news}', [NewsController::class, 'destroy'])->name('superadmin.news.delete');
    Route::post('/superadmin/news/{news}/toggle', [NewsController::class, 'togglePublish'])->name('superadmin.news.toggle');
});

// Resource routes (CRUD)
Route::resource('jlpt-classes', JlptClassController::class);

// Enrollment (auth only; exclude admin/superadmin from my-classes)
Route::middleware('auth')->group(function () {
    Route::post('/enroll', [EnrollmentController::class, 'store'])->name('enroll');
    Route::get('/my-classes', [EnrollmentController::class, 'myClasses'])->name('my.classes');
});
