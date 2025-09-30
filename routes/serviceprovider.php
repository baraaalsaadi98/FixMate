<?php 
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Provider\{
ProviderAccountController,
ProviderOfferController,
ProviderGalleryController,
ProviderNotificationController,
ProviderRequestController
};
Route::prefix('provider')
    //->middleware(['auth:sanctum','role:provider']) 
    ->group(function () {
        
        // الحساب 
        Route::get('me', [ProviderAccountController::class, 'me']);
        Route::put('me', [ProviderAccountController::class, 'update']);

        // العروض
        Route::apiResource('offers', ProviderOfferController::class);

        // المعرض
        Route::get('galleries', [ProviderGalleryController::class, 'index']);
        Route::post('galleries', [ProviderGalleryController::class, 'store']);
        Route::delete('galleries/{gallery}', [ProviderGalleryController::class, 'destroy']);

        // الطلبات المرسلة له
        Route::get('join-requests', [ProviderRequestController::class, 'joinRequests']);
        Route::get('contact-requests', [ProviderRequestController::class, 'contactRequests']);

        // الإشعارات
        Route::get('notifications', [ProviderNotificationController::class, 'index']);
        Route::patch('notifications/{notification}/read', [ProviderNotificationController::class, 'markAsRead']);
    });
