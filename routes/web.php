<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\admin\BookController;
use App\Http\Controllers\admin\ReportController;
use App\Http\Controllers\user\CatalogController;
use App\Http\Controllers\user\ProfileController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\UserManagementController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ================== PUBLIC ================== //

Route::get('/', function () {
    return view('landing');
});

// Catalog (guest)
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/bookdetail/{id}', [BookController::class, 'index'])->name('details');




// ================== AUTH ================== //

// Login
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

// Register
Route::get('/register', [LoginController::class, 'showRegister'])->name('register');
Route::post('/register', [LoginController::class, 'register'])->name('register.submit');

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// ================== USER ================== //

Route::middleware('auth')->group(function () {

    Route::get('/home', fn () => view('user.home'))
        ->name('user.home');

    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('user.profile');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('user.profile.update');

    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])
        ->name('user.profile.update-avatar');

    Route::get('/collections', fn () => view('user.collections'))
        ->name('user.collections');

    Route::get('/notifications', fn () => view('user.notifications'))
        ->name('user.notifications');

});


// ================== ADMIN ================== //

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
        
         Route::put('/pinjaman/{id}/approve', [DashboardController::class, 'approve'])
        ->name('pinjaman.approve');

    Route::put('/pinjaman/{id}/decline', [DashboardController::class, 'decline'])
        ->name('pinjaman.decline');

        

    // Book Management
    Route::resource('/books', BookController::class);
    /*
        admin.books.index
        admin.books.create
        admin.books.store
        admin.books.show
        admin.books.edit
        admin.books.update
        admin.books.destroy
    */

    // Category Management
    Route::get('/category', [CategoryController::class, 'index'])
        ->name('category.index');

    Route::post('/category', [CategoryController::class, 'store'])
        ->name('category.store');

    Route::put('/category/{category}', [CategoryController::class, 'update'])
        ->name('category.update');

    Route::delete('/category/{category}', [CategoryController::class, 'destroy'])
        ->name('category.destroy');

    // User Management
    Route::resource('/users', UserManagementController::class)
        ->only(['index', 'show', 'edit', 'update', 'destroy']);

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/export', [ReportController::class, 'export'])
        ->name('reports.export');
});
