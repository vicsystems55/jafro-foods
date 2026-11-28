<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\TradeEnquiryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\TradeEnquiryController as AdminTradeEnquiryController;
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

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [PageController::class, 'index'])->name('home');

Route::get('/about-us', [PageController::class, 'about_us'])->name('about');

Route::get('/contact-us', [PageController::class, 'contact_us'])->name('contact');

Route::get('/our-products', [PageController::class, 'our_products'])->name('products');
Route::get('/wholesale', [PageController::class, 'wholesale'])->name('wholesale');
Route::get('/quality-and-product-information', [PageController::class, 'quality'])->name('quality');
Route::get('/how-we-work', [PageController::class, 'how_we_work'])->name('how-we-work');
Route::post('/trade-enquiries', [TradeEnquiryController::class, 'store'])->middleware('throttle:6,1')->name('trade-enquiries.store');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'create'])->name('login');
    Route::post('/admin/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', AdminProductController::class)->except(['show', 'destroy']);
    Route::get('/enquiries', [AdminTradeEnquiryController::class, 'index'])->name('enquiries.index');
    Route::get('/enquiries/{enquiry}', [AdminTradeEnquiryController::class, 'show'])->name('enquiries.show');
    Route::patch('/enquiries/{enquiry}', [AdminTradeEnquiryController::class, 'update'])->name('enquiries.update');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});








