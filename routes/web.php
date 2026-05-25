<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
});

// SPA catch-all - Vue Router handles all frontend routing
Route::get('/{any?}', function () {
    return view('layouts.app');
})->where('any', '.*');
