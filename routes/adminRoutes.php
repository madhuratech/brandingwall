<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;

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
    SupplierController,
    FlashsaleController,
    ArticleController,
    TransactionController,
    LeadCostController,
    CommissionReportController,
    PaymentHistoryController,
    GroupsController,
    MemberController,
    BannerController,
    AdminFlashSaleController,
    AdminKSLController
};

Route::prefix(ADMIN_ROUTE_PREFIX)->name(ADMIN_ROUTE_NAME_PREFIX.".")->group(function () {

    Route::middleware('guest:admin')->group(function() {
        Route::match(['get', 'post'], 'login', [LoginController::class, 'login'])->name('login');
        Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register-form');
        Route::post('register', [RegisterController::class, 'register'])->name('register');

        Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
        Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

        Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
        Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');        
    });

    Route::get('email/verify', [VerificationController::class, 'show'])->name('verification.notice');
    Route::get('email/verify/{id}', [VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('email/resend', [VerificationController::class, 'resend'])->name('verification.resend');

    Route::middleware(['authUser:admin'])->group(function() {

        Route::patch('banners/{banner}/activate', [BannerController::class, 'activate'])->name('banners.activate');
        Route::patch('banners/{banner}/deactivate', [BannerController::class, 'deactivate'])->name('banners.deactivate');
        Route::resource('ksl_registrations', AdminKSLController::class);

        Route::patch('ksl_registrations/update_status/{id}', [AdminKSLController::class, 'updateStatus'])
            ->name('admin.ksl_registrations.update_status');

        Route::delete('ksl_registrations/{id}', [AdminKSLController::class, 'destroy'])
            ->name('admin.ksl_registrations.destroy');

        Route::resource('flashsales', AdminFlashSaleController::class);
        
        // BULK UPDATE ROUTES FOR FLASHSALES - ADD THESE LINES
        Route::post('flashsales/bulk-update', [AdminFlashSaleController::class, 'bulkUpdate'])->name('flashsales.bulkUpdate');
        Route::post('flashsales/bulk-update-company', [AdminFlashSaleController::class, 'bulkUpdateCompany'])->name('flashsales.bulkUpdateCompany');
        Route::post('flashsales/bulk-extend-end-date', [AdminFlashSaleController::class, 'bulkExtendEndDate'])->name('flashsales.bulkExtendEndDate');
        
        Route::post('flashsales/{flashsale}/levels', [AdminFlashSaleController::class, 'storeLevel'])->name('flashsales.levels.store');
        Route::delete('flashsales/levels/{level}', [AdminFlashSaleController::class, 'destroyLevel'])->name('flashsales.levels.destroy');
        Route::get('logout', [LoginController::class, 'logout'])->name('logout');
        
        Route::middleware(['verified:admin'])->group(function() {
            Route::post('save_commision', [LeadCostController::class, 'save_commision'])->name('save_commision');
            Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::get('customer/verify', [CustomerController::class, 'verify'])->name('customer.verify');
            Route::post('export_commission_report', [CommissionReportController::class, 'export_commission_report'])->name('export');
            Route::post('save_payment', [PaymentHistoryController::class, 'save_payment'])->name('save_payment');    
            Route::get('totalLeads', [PaymentHistoryController::class, 'totalLeads'])->name('totalLeads');
            
            Route::post('export_payment_history_report', [PaymentHistoryController::class, 'export_payment_history_report'])->name('export_payment_history_report'); 
            
            Route::resources([
                'country' => CountryController::class,
                'state' => StateController::class,
                'city' => CityController::class,
                'zone' => ZoneController::class,
                'package' => PackageController::class,
                'customer' => CustomerController::class,
                'supplier' => SupplierController::class,
                'flashsale' => FlashsaleController::class,
                'lead_cost' => LeadCostController::class,
                'commission_report' => CommissionReportController::class,
                'payment_history' => PaymentHistoryController::class,
                'article' => ArticleController::class,
                'transaction' => TransactionController::class,
                'groups' => GroupsController::class,
                'members' => MemberController::class,
                'banners' => BannerController::class
            ]);

            Route::post('members/reset-scorecard', [MemberController::class, 'resetScorecard'])
                ->name('members.resetScorecard');
        });
    });
});