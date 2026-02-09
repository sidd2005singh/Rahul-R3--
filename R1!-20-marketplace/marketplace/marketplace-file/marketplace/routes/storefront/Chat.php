<?php

use App\Http\Controllers\Storefront\ChatController;
use Illuminate\Support\Facades\Route;

Route::get('chat/{shop}', [ChatController::class, 'conversation'])->name('chat.conversation')->middleware('ajax');

Route::post('chat', [ChatController::class, 'save'])->name('chat.start')->middleware('ajax');
