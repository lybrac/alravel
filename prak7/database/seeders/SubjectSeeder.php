<?php 
// database/seeders/SubjectSeeder.php 
  
namespace Database\Seeders; 
  
use App\Models\Subject; 
use Illuminate\Database\Seeder; 
  
class SubjectSeeder extends Seeder 
{ 
    public function run() 
    { 
        $subjects = [
            ['name' => 'Pemrograman Web', 'sks' => 3, 'schedule' => 'Senin, 08:00 - 10:30'],
            ['name' => 'Struktur Data', 'sks' => 3, 'schedule' => 'Selasa, 10:00 - 12:30'],
            ['name' => 'Basis Data', 'sks' => 4, 'schedule' => 'Rabu, 08:00 - 11:20'],
            ['name' => 'Kecerdasan Buatan', 'sks' => 3, 'schedule' => 'Kamis, 13:00 - 15:30'],
        ];
  
        foreach ($subjects as $subject) { 
            Subject::create($subject); 
        } 
    } 
} 