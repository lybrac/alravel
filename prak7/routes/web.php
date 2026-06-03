<?php 
// routes/web.php 
  
use App\Http\Controllers\StudentController; 
use Illuminate\Support\Facades\Route; 

use App\Http\Controllers\SubjectController;
Route::resource('subjects', SubjectController::class);
Route::get('/subjects/{subject}/students', [SubjectController::class, 'students'])->name('subjects.students');
  
// Route::get('/', function () { 
//     return redirect()->route('students.index'); 
// }); 
  
// Route::resource('students', StudentController::class);