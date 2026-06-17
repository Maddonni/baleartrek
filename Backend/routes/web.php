<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MunicipalityControllerCRUD;
use App\Http\Controllers\InterestingPlaceControllerCRUD;
use App\Http\Controllers\TrekControllerCRUD;
use App\Http\Controllers\MeetingControllerCRUD;
use App\Http\Controllers\UserControllerCRUD;
use App\Http\Controllers\CommentControllerCRUD;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('/municipalityCRUD', MunicipalityControllerCRUD::class);

    Route::resource('/interestingPlaceCRUD', InterestingPlaceControllerCRUD::class);

    Route::resource('/trekCRUD', TrekControllerCRUD::class);

    Route::resource('/meetingCRUD', MeetingControllerCRUD::class);

    Route::resource('/userCRUD', UserControllerCRUD::class);

    Route::resource('/commentCRUD', CommentControllerCRUD::class);

    Route::post('/commentCRUD/{comment}/edit/image', [CommentControllerCRUD::class, 'image'])->name('comment.image');

    Route::delete('/commentCRUD/destroy/{image}', [CommentControllerCRUD::class, 'destroyImage'])->name('image.destroy');
});

require __DIR__ . '/auth.php';
