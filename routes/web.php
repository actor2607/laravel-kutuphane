<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\EmailVerifyController;
use App\Http\Controllers\EmailResendController;
use App\Http\Controllers\SupheliOnayController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;

Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// Google Giriş Yönlendirmesi
Route::get('/auth/google/redirect', [GoogleController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');


// Anasayfa
Route::get('/', function () {
    return view('welcome');
});

// Kayıt (Register) Sayfası
Route::get('/register', [RegisterController::class, 'showForm']);
Route::post('/register', [RegisterController::class, 'submitForm'])->name('register.submit');

// Giriş (Login) Sayfası (Eğer controller hazırsa)
Route::get('/login', [LoginController::class, 'show'])->name('login.show');

Route::post('/giris-kontrol', [LoginController::class, 'login'])->name('login.submit');


// E-posta Doğrulama Gönder
Route::get('/email_verify', [EmailVerifyController::class, 'verify']);

// E-posta Doğrulama Tekrar Gönder (Varsa)
Route::get('/email_resend', [EmailResendController::class, 'handle'])->name('email.resend');

Route::get('/supheli-onay', [SupheliOnayController::class, 'handle']);


// Şifremi Unuttum sayfası
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');

// Şifre sıfırlama formu
Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
