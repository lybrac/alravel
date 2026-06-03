<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Http\Middleware\CheckWorkingHours;   // <-- TAMBAHKAN INI
use Spatie\Permission\Middlewares\RoleMiddleware;
use Spatie\Permission\Middlewares\PermissionMiddleware;
use Spatie\Permission\Middlewares\RoleOrPermissionMiddleware;

// Halaman publik
Route::get('/', function () {
    return view('welcome');
});

// Dashboard (hanya untuk user login)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// Contoh middleware custom dengan parameter age
Route::get('/adult', function () {
    return 'Welcome, adult!';
})->middleware('check.age');

// Redirect jika age < 18
Route::get('/home', function () {
    return 'You are not old enough to access this page.';
});

// Panel admin dengan jam kerja (harus auth, role admin, dan jam kerja)
Route::get('/admin-panel', function () {
    return 'Selamat datang di panel admin. Sekarang jam kerja.';
})->middleware(['auth', 'role:admin', 'working.hours']);

// Halaman login (hanya untuk guest - belum login)
Route::get('/login', function () {
    return view('login');
})->name('login');

// Contoh middleware role (harus login dan role admin)
Route::get('/admin-only', function () {
    return 'Halaman khusus admin';
})->middleware(['auth', 'role:admin']);

// ===== MIDDLEWARE WORKING HOURS (TAMBAHAN ROUTE UNTUK UJI COBA) =====

// Route sederhana dengan middleware working.hours (tanpa auth)
Route::get('/office', function () {
    return 'Hanya bisa diakses jam kerja (Senin-Jumat, 08:00-17:00 WIB)';
})->middleware('working.hours');

Route::get('/lang/{locale}', function ($locale) {
    // Validasi bahasa yang didukung
    if (!in_array($locale, ['en', 'id'])) {
        abort(400);
    }
    // Simpan pilihan bahasa ke session
    Session::put('locale', $locale);
    // Kembali ke halaman sebelumnya
    return redirect()->back();
})->name('lang.switch');

// Route dengan auth + working.hours
Route::middleware(['auth', 'working.hours'])->group(function () {
    Route::get('/employee/dashboard', function () {
        return 'Dashboard karyawan - hanya jam kerja';
    });
    Route::get('/employee/attendance', function () {
        return 'Absensi karyawan - hanya jam kerja';
    });
});

// Halaman redirect jika di luar jam kerja
Route::get('/out-of-hours', function () {
    return view('out-of-hours');
});

Route::get('/spatie/admin-only', function () {
    return 'Halaman khusus SPATIE ADMIN';
})->middleware(['auth', 'spatie.role:admin']);

// Hanya untuk user yang memiliki permission 'manage products'
Route::get('/products/manage', function () {
    return 'Mengelola produk';
})->middleware(['auth', 'spatie.permission:manage products']);

// Proses login
Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');

    if (auth()->attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ])->onlyInput('email');
})->middleware('throttle:5,1'); // Batasi percobaan login (5 percobaan per menit)

// Logout
Route::post('/logout', function (Request $request) {
    auth()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Route yang dilindungi auth:sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    
    Route::get('/todos', [TodoController::class, 'index']);
    Route::post('/todos', [TodoController::class, 'store']);
    Route::put('/todos/{todo}', [TodoController::class, 'update']);
    Route::delete('/todos/{todo}', [TodoController::class, 'destroy']);
});

use App\Http\Controllers\ReportController;

Route::get('/admin/reports', [ReportController::class, 'index'])
    ->middleware(['auth', 'active', 'verified', 'role:admin|super-admin', 'throttle:10,1', 'log.request']);