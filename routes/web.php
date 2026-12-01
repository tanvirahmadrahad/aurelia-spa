<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminCouponController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEmailTemplateController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminInquiryController;
use App\Http\Controllers\Admin\AdminPackageController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\AdminSpecialistController;
use App\Http\Controllers\Admin\AdminTestimonialController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CouponCheckController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ReceptionController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SpaHomeController;
use Illuminate\Support\Facades\Route;

// Sanctuary Main Portal
Route::get('/', [SpaHomeController::class, 'index'])->name('home');
Route::get('/thermal-circuit', [SpaHomeController::class, 'thermalCircuit'])->name('thermal-circuit');
Route::get('/contrast-lounge', [SpaHomeController::class, 'contrastLounge'])->name('contrast-lounge');
Route::get('/about', [SpaHomeController::class, 'about'])->name('about');
Route::get('/specialists', [SpaHomeController::class, 'specialists'])->name('specialists');
Route::get('/gallery', [SpaHomeController::class, 'gallery'])->name('gallery');
Route::get('/packages', [SpaHomeController::class, 'packages'])->name('packages');
Route::get('/gift-cards', [SpaHomeController::class, 'giftCards'])->name('gift-cards');
Route::get('/contact', [SpaHomeController::class, 'contact'])->name('contact');
Route::post('/recommend', [SpaHomeController::class, 'recommend'])->name('recommend');

// Treatments & Services Catalog
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{slug}', [ServiceController::class, 'show'])->name('services.show');

// Appointment Booking & Tracking
Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/confirmation/{reference}', [BookingController::class, 'confirmation'])->name('booking.confirmation');
Route::get('/booking-lookup', [BookingController::class, 'lookup'])->name('booking.lookup');
Route::post('/booking/{reference}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');

// Front-Desk / Reception Portal
Route::get('/reception', [ReceptionController::class, 'index'])->name('reception.index');
Route::post('/reception/booking/{id}/status', [ReceptionController::class, 'updateStatus'])->name('reception.status');

// Contact & Inquiries
Route::post('/inquiry', [InquiryController::class, 'store'])->name('inquiry.store');

// Coupon Validation Check
Route::post('/coupon/check', [CouponCheckController::class, 'check'])->name('coupon.check');

// Canonical Login Fallback
Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

// Admin Sanctuary Portal
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest Authentication
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Authenticated Admin Dashboard & Operations
    Route::middleware('auth')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index']);

        // Services
        Route::resource('services', AdminServiceController::class)->except(['show']);
        Route::post('services/{service}/toggle-featured', [AdminServiceController::class, 'toggleFeatured'])->name('services.toggle-featured');
        Route::post('services/{service}/toggle-active', [AdminServiceController::class, 'toggleActive'])->name('services.toggle-active');

        // Categories
        Route::resource('categories', AdminCategoryController::class)->only(['index', 'store', 'update', 'destroy']);

        // Specialists / Therapists
        Route::resource('specialists', AdminSpecialistController::class)->except(['show']);
        Route::post('specialists/{specialist}/toggle-availability', [AdminSpecialistController::class, 'toggleAvailability'])->name('specialists.toggle-availability');

        // Bookings
        Route::get('bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('bookings/create', [AdminBookingController::class, 'create'])->name('bookings.create');
        Route::post('bookings', [AdminBookingController::class, 'store'])->name('bookings.store');
        Route::post('bookings/manual', [AdminBookingController::class, 'store'])->name('bookings.manual.store');
        Route::get('bookings/export', [AdminBookingController::class, 'export'])->name('bookings.export');
        Route::get('bookings/{booking}/print', [AdminBookingController::class, 'print'])->name('bookings.print');
        Route::get('bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
        Route::post('bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
        Route::delete('bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');

        // Gallery Portfolio
        Route::resource('gallery', AdminGalleryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::post('gallery/{gallery}/toggle-active', [AdminGalleryController::class, 'toggleActive'])->name('gallery.toggle-active');

        // Coupons & Promo Codes
        Route::resource('coupons', AdminCouponController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::post('coupons/{coupon}/toggle-active', [AdminCouponController::class, 'toggleActive'])->name('coupons.toggle-active');
        Route::post('coupons/{coupon}/clone', [AdminCouponController::class, 'clone'])->name('coupons.clone');
        Route::get('coupons/{coupon}/logs', [AdminCouponController::class, 'logs'])->name('coupons.logs');
        Route::get('coupons/{coupon}/export-logs', [AdminCouponController::class, 'exportLogs'])->name('coupons.export-logs');

        // Inquiries & Messages
        Route::get('inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
        Route::post('inquiries/{inquiry}/status', [AdminInquiryController::class, 'updateStatus'])->name('inquiries.status');
        Route::delete('inquiries/{inquiry}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');

        // Memberships & Packages
        Route::resource('packages', AdminPackageController::class)->except(['show']);

        // Testimonials & Reviews
        Route::resource('testimonials', AdminTestimonialController::class)->except(['show']);
        Route::post('testimonials/{testimonial}/toggle-featured', [AdminTestimonialController::class, 'toggleFeatured'])->name('testimonials.toggle-featured');

        // Email Templates Studio & Code Editor
        Route::get('email-templates', [AdminEmailTemplateController::class, 'index'])->name('email-templates.index');
        Route::get('email-templates/{template}/edit', [AdminEmailTemplateController::class, 'edit'])->name('email-templates.edit');
        Route::put('email-templates/{template}', [AdminEmailTemplateController::class, 'update'])->name('email-templates.update');
        Route::post('email-templates/{template}/reset', [AdminEmailTemplateController::class, 'reset'])->name('email-templates.reset');
        Route::get('email-templates/{template}/preview', [AdminEmailTemplateController::class, 'preview'])->name('email-templates.preview');
        Route::post('email-templates/{template}/send-sample', [AdminEmailTemplateController::class, 'sendSample'])->name('email-templates.send-sample');

        // Site Settings & SMTP
        Route::get('settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [AdminSettingController::class, 'update'])->name('settings.update');
        Route::post('settings/test-email', [AdminSettingController::class, 'testEmail'])->name('settings.test-email');

        // Profile & Security
        Route::get('profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::post('profile', [AdminProfileController::class, 'updateProfile'])->name('profile.update');
        Route::post('profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
    });
});
