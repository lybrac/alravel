<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // $fillable adalah daftar kolom yang boleh diisi secara massal
    protected $fillable = [
        'name',
        'price',
        'description'
    ];
}