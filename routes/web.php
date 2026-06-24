<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PartnerDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\PlaceController; // 👈 زدنا هاد الـ Controller باش نتحكمو ف الـ Places والـ Taxis
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// الصفحة الرئيسية وسطح البحث
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [HomeController::class, 'search'])->name('search');

// واجهة الشركاء (التسجيل والتحديث بالكود)
Route::get('/partner-space', [PartnerDashboardController::class, 'index'])->name('partner.space');
Route::post('/partner-register', [PartnerDashboardController::class, 'register'])->name('partner.register');
Route::post('/partner-update', [PartnerDashboardController::class, 'updateGuard'])->name('partner.update');

// 🔓 لوحة تحكم الـ Admin (بدون حماية مؤقتاً لتسهيل التجربة)
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
Route::post('/admin/partner/store', [AdminDashboardController::class, 'storePartner'])->name('admin.partner.store');
Route::post('/admin/partner/delete/{id}', [AdminDashboardController::class, 'deletePartner'])->name('admin.partner.delete');

// 🚗 الـ Routes ديال الـ Places وإضافة التاكسيات (الخدمات الليلية)
Route::get('/admin/places', [PlaceController::class, 'index'])->name('admin.places.index');
Route::post('/admin/places', [PlaceController::class, 'store'])->name('admin.places.store'); // 👈 هادي باش يتحل مشكل الـ store()
Route::post('/admin/taxis/quick-store', [PlaceController::class, 'storeTaxi'])->name('admin.taxis.quick-store'); 

// لوحة التحكم الافتراضية للمستخدمين العاديين
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// إدارة البروفايل (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ملفات الـ Auth الافتراضية
require __DIR__.'/auth.php';