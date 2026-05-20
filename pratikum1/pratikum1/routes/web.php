
 <?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sini tempat mendefinisikan route untuk aplikasi Laravel.
|
*/

#dasar
Route::get('/', function () {
    return 'Selamat Datang di Laravel';
});

#route dengan parameter
Route::get('/user/{id}', function ($id) {
    return "User ID: " . $id;
});

#named route
Route::get('/dashboard', function () {
    return 'Halaman Dashboard';
})->name('dashboard');

#route grup
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return 'Admin Dashboard';
    });

    Route::get('/products', function () {
        return 'Data Products';
    });
});

use App\Http\Controllers\ProductController;

Route::get('/products', [ProductController::class, 'index']);

Route::get('/', function () {
    return redirect()->route('students.index');
});

Route::resource('students', StudentController::class);
