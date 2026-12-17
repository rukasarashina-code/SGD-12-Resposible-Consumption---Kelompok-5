<?php

use App\Http\Controllers\RewardItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('reward-items', RewardItemController::class)
    ->parameters(['reward-items' => 'rewardItem']);
