<?php

use App\Http\Controllers\TermsCondition\TermsConditionController;
use App\Http\Middleware\Admin;
use App\Models\TermsCondition\TermsCondition;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Payment\PaymentController;
use App\Http\Controllers\Backend\Blog\BlogController;
use App\Http\Controllers\Backend\Visa\VisaController;
use App\Http\Controllers\Backend\About\AboutController;
use App\Http\Controllers\Backend\Order\OrderController;
use App\Http\Controllers\Backend\Banner\BannerController;
use App\Http\Controllers\Backend\Country\CountryController;
use App\Http\Controllers\Frontend\Message\MessageController;
use App\Http\Controllers\Backend\Category\CategoryController;
use App\Http\Controllers\Backend\Duration\DurationController;
use App\Http\Controllers\Backend\TourImages\TourImagesController;
use App\Http\Controllers\Backend\SeoSettings\SeoSettingController;
use App\Http\Controllers\Backend\Settings\FooterSettingController;
use App\Http\Controllers\Backend\TourPackage\TourPackageController;
use App\Http\Controllers\Backend\TrackerSettings\TrackerController;
use App\Http\Controllers\Backend\HomeController as BackendHomeController;
use App\Http\Controllers\Backend\UserAdd\UserAddController;
use App\Http\Controllers\Backend\VisaProcessing\VisaProcessingController;

Route::get('/', [HomeController::class, 'frontendIndex'])->name('home.page');


// Backend routes with middleware for auth, verification, and admin
Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('dashboard')
    ->name('dashboard.')
    ->group(function () {

        // Dashboard Home - accessible to all authenticated users
        Route::get('/home', [BackendHomeController::class, 'index'])->name('home');
        
        // Profile routes - accessible to all authenticated users
        Route::get('/my-profile', function () {
            return view('Backend.profile.index');
        })->name('profile');
        
        Route::post('/home/update-profile', [BackendHomeController::class, 'updateProfile'])->name('home.updateProfile');
        Route::post('/home/update-documents', [BackendHomeController::class, 'updateDocuments'])->name('home.updateDocuments');
        Route::post('/home/update-profile-and-documents', [BackendHomeController::class, 'updateProfileAndDocuments'])->name('home.updateProfileAndDocuments');
        Route::post('/home/update-password', [BackendHomeController::class, 'updatePassword'])->name('home.updatePassword');
        Route::get('/profile', [BackendHomeController::class, 'editProfile'])->name('profile.edit');
        Route::put('/profile', [BackendHomeController::class, 'updateProfile'])->name('profile.update');

        // Banner routes - requires 'edit banner' permission
        Route::middleware(['permission:edit banner'])
            ->prefix('banner')
            ->controller(BannerController::class)
            ->name('banner.')
            ->group(function () {
                Route::get('/edit', 'edit')->name('edit');
                Route::put('/update', 'update')->name('update');
            });

        // About routes - requires 'edit about' permission
        Route::middleware(['permission:edit about'])
            ->prefix('about')
            ->controller(AboutController::class)
            ->name('about.')
            ->group(function () {
                Route::get('/edit', 'edit')->name('edit');
                Route::put('/update', 'update')->name('update');
            });

        // Terms & Conditions - admin only
        Route::middleware(['role:admin'])
            ->prefix('termsCondition')
            ->controller(TermsConditionController::class)
            ->name('termsCondition.')
            ->group(function () {
                Route::get('/edit', 'edit')->name('edit');
                Route::put('/update', 'update')->name('update');
            });

        // Role and Permission Management - requires 'manage users' permission
        Route::middleware(['permission:manage users'])->group(function () {
            Route::get('/users', [BackendHomeController::class, 'usersIndex'])->name('users.index');
            Route::get('/users/roles', [BackendHomeController::class, 'userRoles'])->name('users.roles');
            Route::get('/users/roles/assign-user/{id}', [BackendHomeController::class, 'assignUser'])->name('users.roles.assignUser');
            Route::get('users/search', [BackendHomeController::class, 'userLiveSearch'])->name('users.search');
            Route::post('roles/{role}/users/assign', [BackendHomeController::class, 'assignUsers'])->name('roles.users.assign');
            Route::delete('roles/{role}/users/{user}/remove', [BackendHomeController::class, 'removeUser'])->name('roles.users.remove');
            Route::get('roles/{role}/permissions', [BackendHomeController::class, 'rolePermissions'])->name('roles.permissions');
            Route::put('roles/{role}/permissions/update', [BackendHomeController::class, 'updateRolePermissions'])->name('roles.permissions.update');
            Route::post('roles/store', [BackendHomeController::class, 'storeRole'])->name('roles.store');
            Route::put('/users/{user}/update-roles-permissions', [BackendHomeController::class, 'updateRolesPermissions'])->name('users.updateRolesPermissions');
        });

        // User Management - requires 'create user' permission
        Route::middleware(['permission:create user'])
            ->prefix('users-add')
            ->name('user.add.')
            ->group(function () {
                Route::get('/', [UserAddController::class, 'index'])->name('index');
                Route::post('/store-user', [UserAddController::class, 'storeUser'])->name('store');
                Route::get('/show', [UserAddController::class, 'show'])->name('show');
                Route::get('/edit/{id}', [UserAddController::class, 'edit'])->name('edit');
                Route::post('/update/{id}', [UserAddController::class, 'update'])->name('update');
                Route::delete('/delete/{id}', [UserAddController::class, 'destroy'])->name('delete');
            });

        // Visa Processing - Applicants (viewing applications)
        Route::prefix('visa-processing')->group(function () {
            Route::middleware(['permission:view visa application'])->group(function () {
                Route::get('/show', [VisaProcessingController::class, 'show'])->name('visa.show');
            });
            
            Route::middleware(['permission:edit visa application'])->group(function () {
                Route::post('/{id}/toggle-read', [VisaProcessingController::class, 'toggleRead'])->name('visa.toggleRead');
                Route::post('/{id}/remark', [VisaProcessingController::class, 'saveRemark'])->name('visa.remark');
            });
            
            Route::middleware(['permission:delete visa application'])->group(function () {
                Route::delete('/destroy/{id}', [VisaProcessingController::class, 'destroy'])->name('visa.destroy');
            });
            
            Route::middleware(['permission:create visa application'])->group(function () {
                Route::get('visa-processing-form', [VisaProcessingController::class, 'storeApplicantForm'])->name('visa.form.store');
                Route::post('visa-processing-form', [VisaProcessingController::class, 'submitApplicantForm'])->name('visa.form.submit');
            });
            
            Route::middleware(['permission:edit visa application'])->group(function () {
                Route::get('visa-processing-form/{id}/edit', [VisaProcessingController::class, 'editApplicantForm'])->name('visa.form.edit');
                Route::post('visa-processing-form/{id}/update', [VisaProcessingController::class, 'updateApplicantForm'])->name('visa.form.update');
            });
        });

        // Visa Information Management
        Route::prefix('visas')->name('visa.')->group(function () {
            Route::middleware(['permission:view visa application'])->group(function () {
                Route::get('/list', [VisaController::class, 'list'])->name('list');
                Route::get('/list/data', [VisaController::class, 'listData'])->name('list.data');
            });
            
            Route::middleware(['permission:create visa application'])->group(function () {
                Route::get('/', [VisaController::class, 'index'])->name('index');
                Route::get('/create', [VisaController::class, 'create'])->name('create');
                Route::post('/store', [VisaController::class, 'store'])->name('store');
                Route::post('/ckeditor-upload', [VisaController::class, 'ckeditorUpload'])->name('ckeditor.upload');
            });
            
            Route::middleware(['permission:edit visa application'])->group(function () {
                Route::get('/edit/{id}', [VisaController::class, 'edit'])->name('edit');
                Route::put('/update/{id}', [VisaController::class, 'update'])->name('update');
                Route::post('/additional-image/delete', [VisaController::class, 'deleteAdditionalImage'])->name('additional_image.delete');
                Route::post('/toggle-status', [VisaController::class, 'toggleStatus'])->name('toggleStatus');
            });
            
            Route::middleware(['permission:delete visa application'])->group(function () {
                Route::delete('/delete/{id}', [VisaController::class, 'destroy'])->name('destroy');
            });
        });

        // Messages
        Route::prefix('messages')->group(function () {
            Route::middleware(['permission:view user message'])->group(function () {
                Route::get('/', [MessageController::class, 'index'])->name('messages.index');
            });
            
            Route::middleware(['permission:edit user message'])->group(function () {
                Route::post('/{id}/toggle-read', [MessageController::class, 'toggleRead'])->name('messages.toggleRead');
                Route::post('/{id}/remark', [MessageController::class, 'saveRemark'])->name('messages.remark');
            });
            
            Route::middleware(['permission:delete user message'])->group(function () {
                Route::delete('/{id}', [MessageController::class, 'destroy'])->name('messages.destroy');
            });
        });

        // General Settings - requires 'manage settings' permission
        Route::middleware(['permission:manage settings'])
            ->prefix('footer')
            ->name('footer.')
            ->group(function () {
                Route::get('/footer-social', [FooterSettingController::class, 'footer_social'])->name('social.link');
                Route::post('/footer-social-update', [FooterSettingController::class, 'footer_social_update'])->name('social.update');
                Route::get('/footer-common-links', [FooterSettingController::class, 'footer_common_links'])->name('common.links');
                Route::post('/footer-common-links-update', [FooterSettingController::class, 'footer_common_links_update'])->name('common.links.update');
                Route::get('/footer-general', [FooterSettingController::class, 'footer_general'])->name('general.settings');
                Route::post('/footer-general-update', [FooterSettingController::class, 'footer_general_update'])->name('general.settings.update');
                
                // Tracker Settings
                Route::get('/tracker-settings', [TrackerController::class, 'index'])->name('tracker.settings');
                Route::post('/tracker-settings-update', [TrackerController::class, 'storeOrUpdate'])->name('tracker.settings.update');
                
                // SEO Settings
                Route::get('/seo-settings', [SeoSettingController::class, 'index'])->name('seo.settings');
                Route::post('/seo-settings-update', [SeoSettingController::class, 'storeOrUpdate'])->name('seo.settings.update');
            });

        // Categories - requires blog permissions
        Route::middleware(['permission:create blog'])->group(function () {
            Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
            Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
            Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
        });
        
        Route::middleware(['permission:delete blog'])->group(function () {
            Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        });

        // Countries - requires visa permissions
        Route::prefix('countries')->name('countries.')->group(function () {
            Route::middleware(['permission:create visa application'])->group(function () {
                Route::get('/', [CountryController::class, 'index'])->name('index');
                Route::post('/', [CountryController::class, 'store'])->name('store');
            });
            
            Route::middleware(['permission:edit visa application'])->group(function () {
                Route::put('/{id}', [CountryController::class, 'update'])->name('update');
            });
            
            Route::middleware(['permission:delete visa application'])->group(function () {
                Route::delete('/{id}', [CountryController::class, 'destroy'])->name('destroy');
            });
        });

        // Blog Management
        Route::prefix('blogs')->name('blogs.')->group(function () {
            Route::middleware(['permission:view blog'])->group(function () {
                Route::get('/show', [BlogController::class, 'show'])->name('show');
            });
            
            Route::middleware(['permission:create blog'])->group(function () {
                Route::get('/', [BlogController::class, 'index'])->name('index');
                Route::post('/', [BlogController::class, 'store'])->name('store');
            });
            
            Route::middleware(['permission:edit blog'])->group(function () {
                Route::get('/{id}/edit', [BlogController::class, 'edit'])->name('edit');
                Route::match(['put', 'post'], '/{id}', [BlogController::class, 'update'])->name('update');
            });
            
            Route::middleware(['permission:delete blog'])->group(function () {
                Route::delete('/{id}', [BlogController::class, 'destroy'])->name('destroy');
            });
        });

        // Tour Package Management
        Route::prefix('tour-package')->name('tour_package.')->group(function () {
            Route::middleware(['permission:view tour package'])->group(function () {
                Route::get('/list', [TourPackageController::class, 'list'])->name('list');
                Route::get('/list/data', [TourPackageController::class, 'listData'])->name('list.data');
            });
            
            Route::middleware(['permission:create tour package'])->group(function () {
                Route::get('/', [TourPackageController::class, 'index'])->name('index');
                Route::get('/create', [TourPackageController::class, 'create'])->name('create');
                Route::post('/store', [TourPackageController::class, 'store'])->name('store');
                Route::post('/ckeditor-upload', [TourPackageController::class, 'ckeditorUpload'])->name('ckeditor.upload');
            });
            
            Route::middleware(['permission:edit tour package'])->group(function () {
                Route::get('/edit/{id}', [TourPackageController::class, 'edit'])->name('edit');
                Route::put('/update/{id}', [TourPackageController::class, 'update'])->name('update');
                Route::post('/additional-image/delete', [TourPackageController::class, 'deleteAdditionalImage'])->name('additional_image.delete');
                Route::post('/toggle-status', [TourPackageController::class, 'toggleStatus'])->name('toggleStatus');
            });
            
            Route::middleware(['permission:delete tour package'])->group(function () {
                Route::delete('/delete/{id}', [TourPackageController::class, 'destroy'])->name('destroy');
            });
        });

        // Duration - requires tour package permissions
        Route::middleware(['permission:create tour package'])
            ->prefix('duration')
            ->name('duration.')
            ->group(function () {
                Route::get('/', [DurationController::class, 'index'])->name('index');
                Route::post('/store', [DurationController::class, 'store'])->name('store');
                Route::get('/edit/{id}', [DurationController::class, 'edit'])->name('edit');
                Route::put('/update/{id}', [DurationController::class, 'update'])->name('update');
                Route::delete('/destroy/{id}', [DurationController::class, 'destroy'])->name('destroy');
            });

        // Tour Images
        Route::prefix('tour-image')->name('tourimage.')->group(function () {
            Route::middleware(['permission:view tour package'])->group(function () {
                Route::get('/show', [TourImagesController::class, 'show'])->name('show');
            });
            
            Route::middleware(['permission:create tour package'])->group(function () {
                Route::get('/', [TourImagesController::class, 'index'])->name('index');
                Route::post('/store', [TourImagesController::class, 'store'])->name('store');
            });
            
            Route::middleware(['permission:edit tour package'])->group(function () {
                Route::get('/{id}/edit', [TourImagesController::class, 'edit'])->name('edit');
                Route::put('/{id}/update', [TourImagesController::class, 'update'])->name('update');
            });
            
            Route::middleware(['permission:delete tour package'])->group(function () {
                Route::delete('/{id}/destroy', [TourImagesController::class, 'destroy'])->name('destroy');
                Route::post('/delete', [TourImagesController::class, 'delete'])->name('delete');
            });
        });

        // Orders
        Route::prefix('orders')->name('orders.')->group(function () {
            Route::middleware(['permission:view order'])->group(function () {
                Route::get('/', [OrderController::class, 'index'])->name('index');
                Route::get('/search/ajax', [OrderController::class, 'ajaxSearch'])->name('search.ajax');
                Route::get('/{unique_id}', [OrderController::class, 'show'])->name('show');
            });
            
            Route::middleware(['permission:edit order'])->group(function () {
                Route::post('/update-status', [OrderController::class, 'updateStatus'])->name('update-status');
                Route::post('/update-remark', [OrderController::class, 'updateRemark'])->name('update-remark');
            });
        });
    });


// Frontend Routes - Public access
Route::prefix('frontend')->name('fontend.')->group(function () {
    Route::get('/about', [HomeController::class, 'about'])->name('about');
    Route::get('/visa', [HomeController::class, 'visaIndex'])->name('visa');
    Route::get('/visa-details/{slug}', [HomeController::class, 'visaDetails'])->name('visa.details');
    Route::post('/visa-form', [HomeController::class, 'visaApplicantDataStore'])->name('visa.form.store');
    Route::get('/visa-form', [HomeController::class, 'visaFormIndex'])->name('visa.form');
    Route::get('/packages', [HomeController::class, 'packageIndex'])->name('package');
    Route::get('/package-details/{id}', [HomeController::class, 'packageDetailsIndex'])->name('package.details');
    Route::get('/checkout', [HomeController::class, 'chceckoutIndex'])->name('checkout');
    Route::get('/blogs', [HomeController::class, 'blogIndex'])->name('blogs');
    Route::get('/blogs/category/{slug}', [HomeController::class, 'blogsByCategory'])->name('blogs.byCategory');
    Route::get('/blog-details/{slug}', [HomeController::class, 'blogDetails'])->name('blog.details');
    Route::get('/contact', [HomeController::class, 'contactIndex'])->name('contact');
    Route::get('/login', [HomeController::class, 'loginIndex'])->name('login');
    Route::get('/terms', [HomeController::class, 'termsIndex'])->name('terms');
    
    // Public message submission
    Route::post('/message', [MessageController::class, 'storeMessage'])->name('message');
    
    // Public visa applicant data
    Route::post('/applicant-data-store', [VisaController::class, 'applicantDataStore'])->name('applicant.data.store');
});


// Payment Routes - Public/Authenticated
Route::get('/payment/{id}', [PaymentController::class, 'paymentIndex'])->name('payment.index');
Route::post('/payment', [PaymentController::class, 'payment'])->name('payment');
Route::post('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/fail', [PaymentController::class, 'fail'])->name('payment.fail');
Route::get('/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');
Route::get('/order/confirmation/{unique_id}', [PaymentController::class, 'orderConfirm'])->name('order.confirm');
Route::get('/order/invoice/{unique_id}', [PaymentController::class, 'downloadInvoice'])->name('order.invoice');

require __DIR__ . '/auth.php';