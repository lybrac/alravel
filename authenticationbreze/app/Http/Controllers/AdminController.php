<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Ambil semua data user dari database
        $users = User::all();
        // Tampilkan ke view 'admin.index' dan kirim data users
        return view('admin.index', compact('users'));
    }
}