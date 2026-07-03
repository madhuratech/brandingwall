<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

require __DIR__ . '/adminRoutes.php';
// require __DIR__ . '/shopKeeperRoutes.php';
// Auth::routes();

use App\Http\Controllers\Auth\{
    LoginController,
    RegisterController,
    ForgotPasswordController,
    ResetPasswordController,
    VerificationController
};
use App\Http\Controllers\{
    DashboardController,
    HomeController,
    ProfileController,
    CountryController,
    StateController,
    CityController,
    CompanyController,
    PackageController,
    TransactionController,
    ArticleController,
    NewsFeedController,
    ZoneController,
    FlashSaleController,
    PickupPointController,
    SearchController,
    EVoucherController
};


Route::get('/clear-cache', function() {
    Artisan::call('route:clear');
    Artisan::call('optimize:clear');
     Artisan::call('cache:clear');
     Artisan::call('config:cache');
     Artisan::call('view:clear');
     Cache::flush();
     return 'Application cache cleared'; 
});

            
Route::name(USER_ROUTE_NAME_PREFIX . ".")->group(function () {
Route::get('/flashsales', [FlashSaleController::class, 'index'])->name('flashsales.index');
Route::get('/emart_flash_sale', [FlashSaleController::class, 'index'])->name('flashsales.index');
Route::get('/flashsales/{flashsale}', [FlashSaleController::class, 'show'])->name('flashsales.show');
Route::post('/flashsales/{flashsale}/book', [FlashSaleController::class, 'book'])->name('flashsales.book');
    Route::get('/', [NewsFeedController::class, 'index'])->name('home');
    Route::get('contact-us', [HomeController::class, 'contact'])->name('contact');
    Route::get('about-us', [HomeController::class, 'about'])->name('about');
    Route::get('news-feed', [NewsFeedController::class, 'index'])->name('news-feed');
    Route::get('brandingwall-community', [HomeController::class, 'index'])->name('community');
    Route::get('brand-profile/', [NewsFeedController::class, 'brandProfile'])->name('brand-profile');
    Route::get('news-feed/keyword', [NewsFeedController::class, 'keyword'])->name('news-feed.keyword');
    Route::post('zone-change', [ZoneController::class, 'zoneUpdate'])->name('zone-change');
    Route::get('zone-search', [ZoneController::class, 'zoneSearch'])->name('zone-search');
    // Route::get('emart_flash_sale', [FlashSaleController::class, 'list_page']);
    // Route::post('book_sale', [FlashSaleController::class, 'book_sale']);  
    //Route::get('view_sale/{id}', [FlashSaleController::class, 'view_sale']); 
    Route::get('view_url/{id}', [EVoucherController::class, 'view_url']);
    Route::get('/search', [SearchController::class, 'index'])->name('search');
    Route::get('evoucher_registration',[RegisterController::class,'showevoucherRegistrationForm']);
    Route::post('evoucher_register',[RegisterController::class,'evoucher_register'])->name('evoucher_register');   ;
    
    Route::middleware('guest:web')->group(
        function () {
            Route::get('login', [LoginController::class, 'showLoginForm'])->name('login-form');
            Route::post('login', [LoginController::class, 'login'])->name('login');
            Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register-form');
            Route::post('user_register', [RegisterController::class, 'user_register'])->name('user_register');           
            
            Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
            Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

            Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
            Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

            
        }
    );

    Route::get('email/verify', [VerificationController::class, 'show'])->name('verification.notice');
    Route::get('email/verify/{id}', [VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('email/resend', [VerificationController::class, 'resend'])->name('verification.resend');
    Route::get('verify/status', [VerificationController::class, 'status'])->name('verification.status');


    Route::middleware(['authUser:web'])->group(
        function () {

            Route::get('logout', [LoginController::class, 'logout'])->name('logout');

            Route::middleware(['verified:web', 'status:web'])->prefix(USER_ROUTE_PREFIX)->group(
                function () {

                        Route::name('dashboard.')->group(
                            function () {
                                            Route::get('company/edit', [CompanyController::class, 'edit'])->name('company.edit');
                                            Route::post('company/general', [CompanyController::class, 'general'])->name('company.general');
                                            Route::post('company/address', [CompanyController::class, 'address'])->name('company.address');
                                            Route::post('company/contact', [CompanyController::class, 'contact'])->name('company.contact');
                                        }
                        );

                        Route::middleware(['company'])->group(function () {
                            
                            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

                            Route::name('dashboard.')->group(function () {
                                Route::resource('evoucher', EVoucherController::class);
                                Route::get('evoucher/view_bookings/{id}', [EVoucherController::class, 'view_bookings'])->name('evoucher.view_bookings/{id}');           
                                Route::post('evoucher/verify_booking', [EVoucherController::class, 'verify_booking'])->name('evoucher.verify_booking');
                                Route::get('company', [CompanyController::class, 'index'])->name('company');
                                Route::get('profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
                                Route::get('profile', [ProfileController::class, 'index'])->name('profile');
                                Route::post('profile/personal', [ProfileController::class, 'personal'])->name('profile.personal');
                                Route::post('profile/address', [ProfileController::class, 'address'])->name('profile.address');
                                Route::post('profile/social-media', [ProfileController::class, 'socialMedia'])->name('profile.social-media');
                                Route::post('profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');
                                Route::get('package', [PackageController::class, 'index'])->name('package');
                                Route::match (['get', 'post'], 'package/subscribe/{package_id}', [PackageController::class, 'subscribe'])->name('package.subscribe');
                                Route::get('transaction', [TransactionController::class, 'index'])->name('transaction.index');
                                Route::get('transaction/show', [TransactionController::class, 'show'])->name('transaction.show');
                                Route::get('article/live_mode', [ArticleController::class, 'liveMode'])->name('article.live_mode');
                                Route::get('article/status', [ArticleController::class, 'status'])->name('article.status');
                                Route::resource('article', ArticleController::class);
                                // Route::get('flash-sale/clone_flashsale/{id}', [FlashSaleController::class, 'clone_flashsale'])->name('flash-sale.clone_flashsale/{id}');
                                // Route::get('flash-sale/live_mode', [FlashSaleController::class, 'liveMode'])->name('flash-sale.live_mode');
                                // Route::get('flash-sale/status', [FlashSaleController::class, 'status'])->name('flash-sale.status');
                                // Route::resource('flash-sale', FlashSaleController::class);
                                // Route::get('flash-sale/view_bookings/{id}', [FlashSaleController::class, 'view_bookings'])->name('flash-sale.view_bookings/{id}');                                
                                // Route::post('flash-sale/verify_booking', [FlashSaleController::class, 'verify_booking'])->name('flash-sale.verify_booking');
                                
                            });
                        });
                    }
            );
            Route::resources([
                'country' => CountryController::class,
                'state' => StateController::class,
                'city' => CityController::class,                
                'pickup_point_master' => PickupPointController::class,
            ]);
        }
    );
});