<?php

use App\Http\Controllers\admin\AdminProfileController;
use App\Http\Controllers\admin\BookController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\admin\PeminjamanController;
use App\Http\Controllers\admin\ReportController;
use App\Http\Controllers\admin\UserManagementController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\User\BookController as UserBookController;
use App\Http\Controllers\user\BorrowController;
use App\Http\Controllers\user\CatalogController;
use App\Http\Controllers\user\CollectionController;
use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\user\ProfileController;
use App\Http\Controllers\user\RiwayatController;
use App\Http\Controllers\user\UlasanController;
use Illuminate\Support\Facades\Route;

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

        Route::get('/home', [HomeController::class, 'home'])
        ->name('user.home');

        Route::get('/buku/{buku}', [UserBookController::class, 'show'])
    ->name('bookdetail');

    Route::post('/buku/{buku}/pinjam', [BorrowController::class, 'store'])
    ->name('buku.pinjam');

    Route::post('/pinjaman/{pinjaman}/kembalikan', [BorrowController::class, 'returnBook'])
    ->name('pinjaman.kembali');

    Route::post('/buku/{buku}/ulasan', [UlasanController::class, 'store'])
    ->middleware('auth')
    ->name('ulasan.store');


    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('user.profile');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('user.profile.update');

    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])
        ->name('user.profile.update-avatar');


        // Collections
    Route::get('/collections', [CollectionController::class, 'index'])
        ->name('user.collections');

    Route::post('/collections', [CollectionController::class, 'store'])
        ->name('user.collections.store');

        Route::post('/collections/{collection}/add/{buku}', 
    [CollectionController::class, 'addBook']
        )->name('user.collections.addBook');

        Route::get('/collections/{collection}', 
            [CollectionController::class, 'show']
        )->name('user.collections.show');

        Route::delete('/collections/{collection}/remove/{book}',
    [CollectionController::class, 'removeBook']
            )->name('user.collections.remove');

            Route::delete('/collections/{collection}', 
    [CollectionController::class, 'destroy']
)->name('user.collections.destroy');


            // Notifications
    Route::get('/notifications', fn () => view('user.notifications'))
        ->name('user.notifications');
        
        Route::post('/notifications/read', [NotificationController::class, 'markAsRead'])
    ->middleware('auth');
    
    //riwayat
        Route::get('/riwayat', [RiwayatController::class, 'index'])
        ->name('user.riwayat');

    // Return Book
    Route::put('/pinjaman/{peminjaman}/kembalikan',[PeminjamanController::class, 'kembali']
        )->name('pinjaman.kembali');

    // QR Code Display
    Route::get('/pinjaman/{id}/qr', [BorrowController::class, 'qr'])
        ->name('pinjaman.qr');

    // Book Detail
    Route::get('/buku/{id}', [UserBookController::class, 'show'])
        ->name('buku.show');
        


});


// ================== ADMIN ================== //

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

       Route::get('/download-all-riwayat', [AdminDashboardController::class, 'downloadAllRiwayat'])->name('downloadAllRiwayat');

    Route::get('/pinjaman/{id}', [AdminDashboardController::class, 'detail'])
        ->name('pinjaman.detail');

    Route::post('/notifications/read', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return response()->json(['success' => true]);
})->name('notifications.read');

        Route::get('/pinjaman/{pinjaman}/detail',[AdminDashboardController::class,'detail']
    )->name('pinjaman.detail');

    Route::get('/pinjaman/{pinjaman}/qr',[AdminDashboardController::class,'qr']
    )->name('pinjaman.qr');

    Route::get('/pinjaman/{pinjaman}/pdf',[AdminDashboardController::class,'pdf']
    )->name('pinjaman.pdf');

        Route::post('/kembali/{peminjaman}', [PeminjamanController::class, 'kembali'])
    ->name('pinjam.kembali');
    
    Route::put('/peminjaman/{id}', [PeminjamanController::class, 'update']);


        Route::resource('/peminjaman', PeminjamanController::class)
            ->only(['index', 'show', 'update']);

    // Book Management
    Route::resource('/books', BookController::class);
    Route::get('/books/search', [BookController::class, 'search']);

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
    Route::resource('category', CategoryController::class)
         ->parameters(['category' => 'kategori']); // <-- key fix


    // User Management
    Route::get('/users', [UserManagementController::class, 'index'])
        ->name('users.index');

    Route::put('/users/{user}/role', [UserManagementController::class, 'updateRole'])
        ->name('users.updateRole');

    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])
        ->name('users.destroy');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/export', [ReportController::class, 'export'])
        ->name('reports.export');
        
        Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');

    // Profile
    Route::get('/profile', [AdminProfileController::class, 'index'])
        ->name('profile');

    Route::put('/profile', [AdminProfileController::class, 'update'])
        ->name('profile.update');

        Route::post('/profile/avatar', [AdminProfileController::class, 'updateAvatar'])
    ->name('profile.avatar');

});

// ==================   PETUGAS ================== //

Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

       Route::get('/download-all-riwayat', [AdminDashboardController::class, 'downloadAllRiwayat'])->name('downloadAllRiwayat');

    Route::get('/pinjaman/{id}', [AdminDashboardController::class, 'detail'])
        ->name('pinjaman.detail');

    Route::post('/notifications/read', function () {
    auth()->user()->unreadNotifications->markAsRead();
    return response()->json(['success' => true]);
})->name('notifications.read');

        Route::get('/pinjaman/{pinjaman}/detail',[AdminDashboardController::class,'detail']
    )->name('pinjaman.detail');

    Route::get('/pinjaman/{pinjaman}/qr',[AdminDashboardController::class,'qr']
    )->name('pinjaman.qr');

    Route::get('/pinjaman/{pinjaman}/pdf',[AdminDashboardController::class,'pdf']
    )->name('pinjaman.pdf');

        Route::post('/kembali/{peminjaman}', [PeminjamanController::class, 'kembali'])
    ->name('pinjam.kembali');
    
    Route::put('/peminjaman/{id}', [PeminjamanController::class, 'update']);


        Route::resource('/peminjaman', PeminjamanController::class)
            ->only(['index', 'show', 'update']);

    // Book Management
    Route::resource('/books', BookController::class);
    Route::get('/books/search', [BookController::class, 'search']);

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
    Route::resource('category', CategoryController::class)
         ->parameters(['category' => 'kategori']); // <-- key fix


    // User Management
    Route::get('/users', [UserManagementController::class, 'index'])
        ->name('users.index');

    Route::put('/users/{user}/role', [UserManagementController::class, 'updateRole'])
        ->name('users.updateRole');

    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])
        ->name('users.destroy');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/export', [ReportController::class, 'export'])
        ->name('reports.export');
        
        Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');

    // Profile
    Route::get('/profile', [AdminProfileController::class, 'index'])
        ->name('profile');

    Route::put('/profile', [AdminProfileController::class, 'update'])
        ->name('profile.update');

        Route::post('/profile/avatar', [AdminProfileController::class, 'updateAvatar'])
    ->name('profile.avatar');

});