<?php
// app/Http/Controllers/DashboardController.php 
class DashboardController extends Controller 
{ 
    public function __construct() 
    { 
        // Semua method butuh login 
        \$this->middleware('auth'); 
    } 
 
    public function index() 
    { 
        \$user = Auth::user(); 
        return view('dashboard', compact('user')); 
    } 
} 