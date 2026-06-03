<?php

namespace App\Http\Controllers;

use App\Models\User;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $users = User::all();
        
        $totalAdmin = $users->filter(function($u) {
            $levels = json_decode($u->level, true) ?? [];
            return in_array('ADMIN', $levels);
        })->count();
        
        $totalGuru = $users->filter(function($u) {
            $levels = json_decode($u->level, true) ?? [];
            return in_array('GURU', $levels);
        })->count();
        
        $totalStaff = $users->filter(function($u) {
            $levels = json_decode($u->level, true) ?? [];
            return in_array('STAFF', $levels);
        })->count();
        
        $totalUsers = $users->count();

        return view('home', compact('totalAdmin', 'totalGuru', 'totalStaff', 'totalUsers'));
    }
}