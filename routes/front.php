<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthContoller;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\BlogsController;
use App\Http\Controllers\Front\PagesController;
use App\Http\Controllers\Front\TeamController;
use App\Http\Controllers\Front\DiningsController;
use App\Http\Controllers\Front\OffersController;
use App\Http\Controllers\Front\ReviewController;
use App\Http\Controllers\Front\EmailSubscriberController;
use App\Http\Controllers\Front\MenusController;
use Illuminate\Support\Facades\Artisan;


Route::get('/', [HomeController::class, 'home'])->name('home');
Route::post('subscribe', [EmailSubscriberController::class, 'store'])->name('front.email-subscribers.store');

Route::get('contact-us', [PagesController::class, 'contact'])->name('front.contact.index');
Route::get('blogs',[BlogsController::class, 'index'])->name('front.blogs.index');
Route::get('blogs/searchajax', [BlogsController::class, 'searchAjax'])->name('front.blogs.searchajax');
Route::get('blogs/{slug}',[BlogsController::class, 'show'])->name('front.blogs.show');

// Route::get('about-us', [PagesController::class, 'about']);

Route::get('teams', [TeamController::class, 'index'])->name('front.teams.index');
Route::get('teams/{slug}', [TeamController::class, 'show'])->name('front.teams.show');

// Route::post('auth_register', [AuthContoller::class, 'auth_register']);
// Route::post('auth_login', [AuthContoller::class, 'auth_login']);
// Route::get('forgot-password', [AuthContoller::class, 'forgot_password']);
// Route::post('forgot-password', [AuthContoller::class, 'auth_forgot_password']);

// Route::get('activate/{id}', [AuthContoller::class, 'activate_email']);
// Route::get('reset/{token}', [AuthContoller::class, 'reset']);
// Route::post('reset/{token}', [AuthContoller::class, 'auth_reset']);

Route::post('quick-inquiry', [HomeController::class, 'quickStore'])->name('front.quick.store');
Route::post('homebooking', [HomeController::class, 'homebookingStore'])->name('front.home.booking.store');

Route::get('booking', [HomeController::class, 'booking'])->name('front.booking.index');

Route::get('dining', [DiningsController::class, 'index'])->name('front.dining.index');
Route::get('dining/{slug}', [DiningsController::class, 'show'])->name('front.dining.show');

Route::get('menus', [MenusController::class, 'index'])->name('front.menus.index');
Route::get('menus/{slug}', [MenusController::class, 'show'])->name('front.menus.show');
Route::post('menus-quick-inquiry', [MenusController::class, 'quickStore'])->name('front.menus.quick.store');

Route::get('offers', [OffersController::class, 'index'])->name('front.offer.index');
Route::get('offers/{slug}', [OffersController::class, 'show'])->name('front.offer.show');
Route::get('gallery', [HomeController::class, 'gallery'])->name('front.gallery.index');

Route::get('reviews', [ReviewController::class, 'reviews'])->name('front.reviews.index');
Route::get('reviews/create', [ReviewController::class, 'create'])->name('front.reviews.create');
Route::post('reviews', [ReviewController::class, 'store'])->name('front.reviews.store');
Route::get('faqs', [HomeController::class, 'faqs'])->name('front.faqs.index');

Route::get('{slug}', [PagesController::class, 'show'])->name('front.pages.show');
