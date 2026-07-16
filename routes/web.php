<?php


use Illuminate\Support\Facades\Route;


use App\Http\Controllers\DashboardController;

use App\Http\Controllers\ProfileController;

use App\Http\Controllers\ScreeningController;

use App\Http\Controllers\ConsultationController;

use App\Http\Controllers\ArticleController;




/*
|--------------------------------------------------------------------------
| Landing Page
|--------------------------------------------------------------------------
*/


Route::get('/', function () {

    return view('landing.index');

});





/*
|--------------------------------------------------------------------------
| Semua halaman setelah login
|--------------------------------------------------------------------------
*/


Route::middleware(['auth', 'verified'])->group(function () {



    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */


    Route::get('/dashboard', [
        DashboardController::class,
        'index'
    ])
    ->name('dashboard');





    /*
    |--------------------------------------------------------------------------
    | Skrining
    |--------------------------------------------------------------------------
    */


    Route::get('/screening', [
        ScreeningController::class,
        'index'
    ])
    ->name('screening.index');



    Route::post('/screening', [
        ScreeningController::class,
        'store'
    ])
    ->name('screening.store');



    Route::get('/screening/result', [
        ScreeningController::class,
        'result'
    ])
    ->name('screening.result');







    /*
    |--------------------------------------------------------------------------
    | Konseling
    |--------------------------------------------------------------------------
    */


    Route::get('/consultation', [
        ConsultationController::class,
        'index'
    ])
    ->name('consultation.index');



    Route::post('/consultation/send', [
        ConsultationController::class,
        'send'
    ])
    ->name('consultation.send');








    /*
    |--------------------------------------------------------------------------
    | Artikel Edukasi
    |--------------------------------------------------------------------------
    */


    Route::get('/article', [
        ArticleController::class,
        'index'
    ])
    ->name('article.index');



    Route::get('/article/{id}', [
        ArticleController::class,
        'show'
    ])
    ->name('article.show');









    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */


    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])
    ->name('profile.edit');



    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])
    ->name('profile.update');



    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])
    ->name('profile.destroy');



});



require __DIR__.'/auth.php';