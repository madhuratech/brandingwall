<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\{
    LoginController,
    RegisterController,
    ForgotPasswordController,
    ResetPasswordController,
    VerificationController
};
use App\Http\Controllers\Admin\{
    DashboardController,
    CountryController,
    CityController,
    ZoneController,
    StateController,
    PackageController,
    CustomerController,
    ArticleController,
    TransactionController,
    LeadCostController,
    PickupPointController,
    CommissionReportController,
    PaymentHistoryController,
    VariantsController,
    AdminFlashSaleController
};

Route::prefix(ADMIN_ROUTE_PREFIX)->name(ADMIN_ROUTE_NAME_PREFIX . ".")->group(function () {

    // Authentication routes for admin
    Route::middleware('guest:admin')->group(function () {
        Route::match(['get', 'post'], 'login', [LoginController::class, 'login'])->name('login');
        Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register-form');
        Route::post('register', [RegisterController::class, 'register'])->name('register');

        Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

        Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
        Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
    });

    // Email verification routes
    Route::get('email/verify', [VerificationController::class, 'show'])->name('verification.notice');
    Route::get('email/verify/{id}', [VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('email/resend', [VerificationController::class, 'resend'])->name('verification.resend');

    // Authenticated routes for admin
    Route::middleware(['authUser:admin'])->group(function () {
        Route::get('logout', [LoginController::class, 'logout'])->name('logout');

        Route::middleware(['verified:admin'])->group(function () {
            Route::resource('flashsales', AdminFlashSaleController::class);
            Route::post('flashsales/{flashsale}/levels', [AdminFlashSaleController::class, 'storeLevel'])->name('flashsales.levels.store');
            Route::delete('flashsales/levels/{level}', [AdminFlashSaleController::class, 'destroyLevel'])->name('flashsales.levels.destroy');
            
                // Dashboard and additional actions
            Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::get('customer/verify', [CustomerController::class, 'verify'])->name('customer.verify');

            // Export and save operations
            Route::post('export_commission_report', [CommissionReportController::class, 'export_commission_report'])->name('export');
            Route::post('export_payment_history_report', [PaymentHistoryController::class, 'export_payment_history_report'])->name('export_payment_history_report');
            Route::post('save_payment', [PaymentHistoryController::class, 'save_payment'])->name('save_payment');
            Route::post('save_commision', [LeadCostController::class, 'save_commision'])->name('save_commision');

            // Pickup Point Routes
            Route::post('save_pickup', [PickupPointController::class, 'save_pickup'])->name('save-pickup');

            Route::post('check_existing_pickup', [PickupPointController::class, 'checkExistingPickup'])->name('check-existing-pickup');

            // Resource routes for various modules
            Route::resources([
                'country' => CountryController::class,
                'state' => StateController::class,
                'city' => CityController::class,
                'zone' => ZoneController::class,
                'package' => PackageController::class,
                'customer' => CustomerController::class,
                'lead_cost' => LeadCostController::class,
                'pickup_point_master' => PickupPointController::class,
                'commission_report' => CommissionReportController::class,
                'payment_history' => PaymentHistoryController::class,
                'article' => ArticleController::class,
                'transaction' => TransactionController::class,
                'variants' => VariantsController::class,
                
            ]);
        });
    });
});
