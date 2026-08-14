<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RecruitmentController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;

// Home
Route::get('/', [HomeController::class, 'index']);
Route::get('/about', [HomeController::class, 'about']);

// Services
Route::get('/services', [\App\Http\Controllers\ServiceController::class, 'index']);
Route::get('/services/network-security', [\App\Http\Controllers\ServiceController::class, 'security']);
Route::get('/services/it-rental', [\App\Http\Controllers\ServiceController::class, 'rental']);
Route::get('/services/relocation', [\App\Http\Controllers\ServiceController::class, 'relocation']);
// Policies
Route::view('/policies/warranty', 'policies.warranty');
Route::view('/policies/privacy', 'policies.privacy');
Route::view('/policies/payment', 'policies.payment');
Route::view('/policies/return', 'policies.return');

// Products
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/detail/{id}', [ProductController::class, 'details']);
Route::get('/products/best-sellers', [ProductController::class, 'bestSellers']);

// Cart
Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/add', [CartController::class, 'add']);
Route::post('/cart/update', [CartController::class, 'updateQuantity']);
Route::post('/cart/remove', [CartController::class, 'remove']);
Route::get('/cart/count', [CartController::class, 'count']);

// Checkout
Route::get('/checkout', [OrderController::class, 'checkout']);
Route::post('/checkout', [OrderController::class, 'processCheckout']);
Route::get('/checkout/payment/{id}', [OrderController::class, 'payment']);
Route::get('/checkout/payment-status/{id}', [OrderController::class, 'checkPaymentStatus']);
Route::get('/checkout/success/{id}', [OrderController::class, 'success']);
Route::post('/api/sepay/webhook', [\App\Http\Controllers\PaymentController::class, 'sepayWebhook']);

// Recruitment
Route::get('/recruitment', [RecruitmentController::class, 'index']);
Route::get('/recruitment/details/{id}', [RecruitmentController::class, 'details']);
Route::get('/recruitment/apply/{id}', [RecruitmentController::class, 'apply']);
Route::post('/recruitment/apply/{id}', [RecruitmentController::class, 'submitApplication']);

// Articles
Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/articles/details/{id}', [ArticleController::class, 'details']);

// Contact
Route::get('/contact', [ContactController::class, 'index']);
Route::post('/contact', [ContactController::class, 'submit']);
