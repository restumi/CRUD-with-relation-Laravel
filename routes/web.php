<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\HobbyController;
use App\Http\Controllers\CommunityController;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Profile
    Route::get('/profile', [UserProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');

    // Hobbies
    Route::get('/hobbies', [HobbyController::class, 'index'])->name('hobbies.index');
    Route::get('/hobbies/create', [HobbyController::class, 'create'])->name('hobbies.create');
    Route::post('/hobbies', [HobbyController::class, 'store'])->name('hobbies.store');
    Route::get('/hobbies/{hobby}/edit', [HobbyController::class, 'edit'])->name('hobbies.edit');
    Route::put('/hobbies/{hobby}', [HobbyController::class, 'update'])->name('hobbies.update');
    Route::delete('/hobbies/{hobby}', [HobbyController::class, 'destroy'])->name('hobbies.destroy');

    // Communities
    Route::get('/communities', [CommunityController::class, 'index'])->name('communities.index');
    Route::get('/communities/create', [CommunityController::class, 'create'])->name('communities.create');
    Route::post('/communities', [CommunityController::class, 'store'])->name('communities.store');
    Route::get('/my-communities', [CommunityController::class, 'myCommunities'])->name('communities.my');
    Route::get('/communities/{community}', [CommunityController::class, 'show'])->name('communities.show');

    // Join / Leave
    Route::post('/communities/{community}/join', [CommunityController::class, 'join'])->name('communities.join');
    Route::delete('/communities/{community}/leave', [CommunityController::class, 'leave'])->name('communities.leave');
});

require __DIR__.'/auth.php';
