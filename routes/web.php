<?php

use App\Livewire\Auth\LoginLivewire;
use App\Livewire\Auth\PasswordResetLivewire;
use App\Livewire\Auth\ForgotPasswordLivewire;

use App\Livewire\BannerLivewire;
use App\Livewire\DashboardLivewire;
use App\Livewire\CategoryLivewire;
use App\Livewire\SubCategoryLivewire;
use App\Livewire\VendorLivewire;
use App\Livewire\ProductLivewire;
use App\Livewire\FavouriteLivewire;
use App\Livewire\ReviewLivewire;
use App\Livewire\OptionGroupLivewire;
use App\Livewire\MenuLivewire;
use App\Livewire\OptionLivewire;
use App\Livewire\WalletTransactionLivewire;

use App\Livewire\OrderLivewire;
use App\Livewire\CouponLivewire;
use App\Livewire\DeliveryAddressLivewire;

use App\Livewire\CurrencyLivewire;
use App\Livewire\AppSettingsLivewire;
use App\Livewire\ServerSettingsLivewire;
use App\Livewire\SettingsLivewire;
use App\Livewire\PaymentMethodivewire;
use App\Livewire\VendorPaymentMethodLivewire;
use App\Livewire\Payment\OrderPaymentLivewire;
use App\Livewire\Payment\OrderPaymentCallbackLivewire;

use App\Livewire\PackageTypeLivewire;
use App\Livewire\PackageTypePricingLivewire;
use App\Livewire\CountryLivewire;
use App\Livewire\StateLivewire;
use App\Livewire\CitiesLivewire;
use App\Livewire\VendorCitiesLivewire;
use App\Livewire\VendorStatesLivewire;
use App\Livewire\VendorCountriesLivewire;

use App\Livewire\UserLivewire;
use App\Livewire\DriverLivewire;
use App\Livewire\DriverEarningLivewire;
use App\Livewire\VendorEarningLivewire;
use App\Livewire\PayoutLivewire;

use App\Livewire\BackUpLivewire;
use App\Livewire\NotificationLivewire;
use App\Livewire\TranslationLivewire;
use App\Livewire\ImportLivewire;
use App\Livewire\UpgradeLivewire;

use App\Livewire\Payment\WalletTopUpLivewire;
use App\Livewire\Payment\WalletTopUpCallbackLivewire;

use App\Livewire\ProfileLivewire;
use Illuminate\Support\Facades\Auth;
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

Route::group(['middleware' => ['web']], function () {

    // Auth
    Route::get('login', LoginLivewire::class)->name('login');
    Route::get('logout', function () {
        Auth::logout();
        return redirect()->route('login');
    })->name('logout');

    Route::get('password/forgot', ForgotPasswordLivewire::class)->name('password.forgot');
    Route::get('password/update/{code}/{email}', PasswordResetLivewire::class)->name('password.reset.link');


    // Pages
    Route::get('privacy/policy', function () {
        return view('layouts.pages.privacy');
    })->name('privacy');

    Route::get('pages/contact', function () {
        return view('layouts.pages.contact');
    })->name('contact');

    // AUth routes
    Route::group(['middleware' => ['auth']], function () {

        //
        Route::get('profile', ProfileLivewire::class)->name('profile');
        Route::get('', DashboardLivewire::class)->name('dashboard');
        Route::get('product/products', ProductLivewire::class)->name('products');
        Route::get('product/menus', MenuLivewire::class)->name('products.menus');
        Route::get('product/options/group', OptionGroupLivewire::class)->name('products.options.group');
        Route::get('product/options', OptionLivewire::class)->name('products.options');

        Route::get('order/orders', OrderLivewire::class)->name('orders');
        Route::get('coupons', CouponLivewire::class)->name('coupons');

        Route::get('vendors', VendorLivewire::class)->name('vendors');

        //admin/manager routes
        Route::get('earnings/drivers', DriverEarningLivewire::class)->name('earnings.drivers');
        Route::get('payouts', PayoutLivewire::class)->name('payouts');


        //admin routes
        Route::group(['middleware' => ['role:admin']], function () {

            //
            Route::get('banners', BannerLivewire::class)->name('banners');
            Route::get('categories', CategoryLivewire::class)->name('categories');
            Route::get('categories/subcategories', SubCategoryLivewire::class)->name('subcategories');
            Route::get('product/favourites', FavouriteLivewire::class)->name('favourites');
            Route::get('reviews', ReviewLivewire::class)->name('reviews');
            // Route::get('order/delivery/addresses', DeliveryAddressLivewire::class)->name('delivery.addresses');

            Route::get('wallet/transactions', WalletTransactionLivewire::class)->name('wallet.transactions');
            //
            Route::get('setting/currencies', CurrencyLivewire::class)->name('currencies');
            Route::get('setting/settings', SettingsLivewire::class)->name('settings');
            Route::get('setting/app/settings', AppSettingsLivewire::class)->name('settings.app');
            Route::get('setting/app/server', ServerSettingsLivewire::class)->name('settings.server');
            Route::get('setting/payment/methods', PaymentMethodivewire::class)->name('payment.methods');
            Route::get('setting/translation', TranslationLivewire::class)->name('translation');
            Route::get('setting/upgrade', UpgradeLivewire::class)->name('upgrade');
            Route::get('notification/send', NotificationLivewire::class)->name('notification.send');
            
            //package
            Route::get('package/types', PackageTypeLivewire::class)->name('package.types');
            Route::get('package/countries', CountryLivewire::class)->name('package.countries');
            Route::get('package/states', StateLivewire::class)->name('package.states');
            Route::get('package/cities', CitiesLivewire::class)->name('package.cities');
            
            
            //imports
            Route::get('operations/imports', ImportLivewire::class)->name('imports');
            Route::get('operations/backup', BackUpLivewire::class)->name('backups');
            Route::get('logs', '\Rap2hpoutre\LaravelLogViewer\LogViewerController@index')->name('logs');
        });
        
        Route::group(['middleware' => ['role:admin|city-admin']], function () {
            
            Route::get('users', UserLivewire::class)->name('users');
            Route::get('order/delivery/addresses', DeliveryAddressLivewire::class)->name('delivery.addresses');
            Route::get('earnings/vendors', VendorEarningLivewire::class)->name('earnings.vendors');

        });

        //manager routes
        Route::group(['middleware' => ['role:manager']], function () {

            Route::get('package/pricing', PackageTypePricingLivewire::class)->name('package.pricing');
            Route::get('package/my/cities', VendorCitiesLivewire::class)->name('package.cities.my');
            Route::get('package/my/states', VendorStatesLivewire::class)->name('package.states.my');
            Route::get('package/my/countries', VendorCountriesLivewire::class)->name('package.countries.my');
            Route::get('drivers', DriverLivewire::class)->name('drivers');
            Route::get('vendor/payment/methods', VendorPaymentMethodLivewire::class)->name('payment.methods.my');

        });
    });



    //Unauth routes
    Route::get('order/payment', OrderPaymentLivewire::class)->name('order.payment');
    Route::get('order/payment/callback', OrderPaymentCallbackLivewire::class)->name('payment.callback');
    //Wallet
    Route::get('wallet/topup', WalletTopUpLivewire::class)->name('wallet.topup');
    Route::get('wallet/topup/callback', WalletTopUpCallbackLivewire::class)->name('wallet.topup.callback');
});
