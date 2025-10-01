<?php

// routes/api.php
use App\Http\Controllers\PaystackWebhookController;
use Illuminate\Support\Facades\Route;



Route::post('/paystack/webhook', [PaystackWebhookController::class, 'handle']);
