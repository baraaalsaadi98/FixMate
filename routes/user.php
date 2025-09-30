<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\User\{
    UserController,
    ProfileController,
    ProviderController,
    CategoryController,
    LocationController,
    OfferController,
    SliderController,
    GovernmentEntityController,
    JoinRequestController,
    ContactRequestController,
    NotificationController,
    SettingController
};

Route::prefix('auth')->group(function () {
    Route::post('register', [UserController::class, 'register']);
    Route::post('login',    [UserController::class, 'login']);
    Route::post('verify-otp', [UserController::class, 'verifyOtp']);
    Route::post('forgot-password', [UserController::class, 'forgotPassword']);
    Route::post('sendotp',  [UserController::class, 'sendOtp']);
   
}); 


Route::get('states', [LocationController::class, 'states']);
Route::get('cities', [LocationController::class, 'cities']); 

Route::get('categories', [CategoryController::class, 'categories']);
Route::get('subcategories', [CategoryController::class, 'subcategories']); 
Route::get('tags', [CategoryController::class, 'tags']);

Route::get('providers', [ProviderController::class, 'index']);    
Route::get('providers/{provider}', [ProviderController::class, 'show']);
Route::get('providers/{provider}/galleries', [ProviderController::class, 'galleries']);

Route::get('offers',  [OfferController::class, 'index']);
Route::get('offers/{offer}',  [OfferController::class, 'show']);
Route::get('sliders', [SliderController::class, 'index']);

Route::get('government-entities', [GovernmentEntityController::class, 'index']);
Route::get('government-entities/{entity}/phones', [GovernmentEntityController::class, 'phones']);

Route::post('join-requests',    [JoinRequestController::class, 'store'])->middleware('auth:user');    
Route::post('contact-requests', [ContactRequestController::class, 'store']); 


Route::get('settings', [SettingController::class, 'index']); 


Route::middleware('auth:sanctum')->group(function () {
    Route::get('me', [ProfileController::class, 'me']);
    Route::put('me', [ProfileController::class, 'update']); 
    Route::patch('me/password', [ProfileController::class, 'changePassword']);

    Route::get('notifications', [NotificationController::class, 'index']);
    Route::patch('notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
});

 Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout',      [UserController::class, 'logout']);
        Route::post('logout-all',  [UserController::class, 'logoutAll']);
 });
