<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

Route::get('/debug/current-user-cards', function() {
    $user = Auth::user();
    
    if (!$user) {
        return response()->json(['error' => 'Not authenticated'], 401);
    }
    
    $cards = $user->creditCards()
        ->where('is_active', true)
        ->get();
    
    return response()->json([
        'user_id' => $user->id,
        'user_name' => $user->name,
        'user_email' => $user->email,
        'total_cards' => $user->creditCards()->count(),
        'active_cards' => $cards->count(),
        'cards' => $cards->toArray(),
    ]);
})->middleware('auth');
///asasasas
