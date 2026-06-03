<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
     
    // create() — Menampilkan form login 
    public function create(): View 
    { 
        return view('auth.login'); 
    } 
    
    // store() — Memproses form login 
    public function store(LoginRequest \$request): RedirectResponse 
    { 
        \$request->authenticate();            // Validasi & login 
        \$request->session()->regenerate();   // Cegah session fixation 
        return redirect()->intended(route('dashboard')); 
    } 
    
    // destroy() — Logout 
    public function destroy(Request \$request): RedirectResponse 
    { 
        Auth::logout(); 
        \$request->session()->invalidate(); 
        \$request->session()->regenerateToken(); 
        return redirect('/'); 
    }
}
