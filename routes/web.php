<?php

use App\Http\Controllers\MemberController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\RewardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('members.index');
});

// Members
Route::get('/members/export', [MemberController::class, 'export'])->name('members.export');
Route::resource('members', MemberController::class);

// Promotions
Route::resource('promotions', PromotionController::class)->except(['show', 'destroy']);

// Rewards
Route::get('/rewards', [RewardController::class, 'index'])->name('rewards.index');
Route::get('/rewards/export', [RewardController::class, 'export'])->name('rewards.export');
