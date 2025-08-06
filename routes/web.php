<?php
use App\Http\Controllers\Admin\MenusController;
use App\Http\Controllers\Admin\WhyChooseController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthContoller;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\TeamsController;
use App\Http\Controllers\Admin\DiningController;
use App\Http\Controllers\Admin\ReviewsController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\GalleryCategoryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\DescriptionImageController;
use App\Http\Controllers\Admin\FaqCategoryController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\EmailSubscriberController;
use App\Http\Controllers\Admin\MenuCategoryController;
use App\Http\Controllers\SitemapController;

use Illuminate\Support\Facades\Artisan;

// Route::get('admin', function () {
//     return view('admin.auth.login');
// });

Route::get('admin', [AuthContoller::class, 'login_admin']);
Route::post('admin', [AuthContoller::class, 'auth_login_admin']);
Route::get('admin/logout', [AuthContoller::class, 'logout_admin']);


Route::group(['prefix' => 'admin', 'as' => 'admin.', 'namespace' => 'Admin', 'middleware' => ['admin']], function(){

    // Route::get('dashboard', [DashboardController::class, 'dashboard']);
    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    // Route::get('dashboard', function () {
        //     return view('admin.dashboard');
        // });
    
    // Route::get('admin/list', function () {
        //     $data['header_title'] = 'Admin';
        //     return view('admin.admin.list', $data);
        // });
    // Route::get('admin', [AdminController::class, 'list']);
    // Route::get('admin/add', [AdminController::class, 'add']);
    // Route::post('admin/add', [AdminController::class, 'insert']);
    // Route::get('admin/edit/{id}', [AdminController::class, 'edit']);
    // Route::post('admin/edit/{id}', [AdminController::class, 'update']);
    // Route::get('admin/delete/{id}', [AdminController::class, 'delete']);

    Route::get('update-admin', [AdminController::class, 'update_admin']);
    Route::post('update-admin', [AdminController::class, 'update_admin_store']);
    
    Route::get('menu', [MenuController::class, 'list']);
    Route::get('menu/add', [MenuController::class, 'add']);
    Route::post('menu/add', [MenuController::class, 'insert']);
    Route::get('menu/edit/{id}', [MenuController::class, 'edit']);
    Route::post('menu/update', [MenuController::class, 'update']);
    Route::get('menu/delete/{id}', [MenuController::class, 'delete']);
   
    Route::get('teams', [TeamsController::class, 'list']);
    Route::get('teams/add', [TeamsController::class, 'add']);
    Route::post('teams/add', [TeamsController::class, 'insert']);
    Route::get('teams/edit/{id}', [TeamsController::class, 'edit']);
    Route::post('teams/edit/{id}', [TeamsController::class, 'update']);
    Route::get('teams/delete/{id}', [TeamsController::class, 'delete']);
     
    Route::get('slider', [SliderController::class, 'list']);
    Route::get('slider/add', [SliderController::class, 'add']);
    Route::post('slider/add', [SliderController::class, 'insert']);
    Route::get('slider/edit/{id}', [SliderController::class, 'edit']);
    Route::post('slider/edit/{id}', [SliderController::class, 'update']);
    Route::get('slider/delete/{id}', [SliderController::class, 'delete']);
      
    Route::get('pages', [PageController::class, 'list']);
    Route::get('pages/add', [PageController::class, 'add']);
    Route::post('pages/add', [PageController::class, 'store']);
    Route::get('pages/edit/{id}', [PageController::class, 'edit']);
    Route::post('pages/edit/{id}', [PageController::class, 'update']);
    Route::get('pages/delete/{id}', [PageController::class, 'delete']);

    Route::get('why-choose-us', [WhyChooseController::class, 'list']);
    Route::get('why-choose-us/add', [WhyChooseController::class, 'add']);
    Route::post('why-choose-us/add', [WhyChooseController::class, 'store']);
    Route::get('why-choose-us/edit/{id}', [WhyChooseController::class, 'edit']);
    Route::post('why-choose-us/edit/{id}', [WhyChooseController::class, 'update']);
    Route::get('why-choose-us/delete/{id}', [WhyChooseController::class, 'delete']);


    Route::get('contactus', [ContactController::class, 'contactus']);
    Route::get('contactus/delete/{id}', [ContactController::class, 'delete_contact']);
    
    Route::get('blog', [BlogController::class, 'list']);
    Route::get('blog/add', [BlogController::class, 'add']);
    Route::post('blog/add', [BlogController::class, 'insert']);
    Route::get('blog/edit/{id}', [BlogController::class, 'edit']);
    Route::post('blog/edit/{id}', [BlogController::class, 'update']);
    Route::get('blog/delete/{id}', [BlogController::class, 'delete']);

    // dining routes
    Route::get('dining', [DiningController::class, 'list']);
    Route::get('dining/add', [DiningController::class, 'add']);
    Route::post('dining/add', [DiningController::class, 'insert']);
    Route::get('dining/edit/{id}', [DiningController::class, 'edit']);
    Route::post('dining/edit/{id}', [DiningController::class, 'update']);
    Route::get('dining/delete/{id}', [DiningController::class, 'delete']);
    Route::post('dining/update-block1/{id}', [DiningController::class,'updateBlock1Status']);
    Route::post('dining/update-block2/{id}', [DiningController::class,'updateBlock2Status']);
    
    Route::get('dining/image_delete/{id}', [DiningController::class, 'image_delete']);
    Route::post('dining_image_sortable', [DiningController::class, 'dining_image_sortable']);
    
    Route::get('menu-categories', [MenuCategoryController::class, 'list']);
    Route::get('menu-categories/add', [MenuCategoryController::class, 'add']);
    Route::post('menu-categories/add', [MenuCategoryController::class, 'insert']);
    Route::get('menu-categories/edit/{id}', [MenuCategoryController::class, 'edit']);
    Route::post('menu-categories/edit/{id}', [MenuCategoryController::class, 'update']);
    Route::get('menu-categories/delete/{id}', [MenuCategoryController::class, 'delete']);

    Route::get('menus', [MenusController::class, 'list']);
    Route::get('menus/add', [MenusController::class, 'add']);
    Route::post('menus/add', [MenusController::class, 'insert']);
    Route::get('menus/edit/{id}', [MenusController::class, 'edit']);
    Route::post('menus/edit/{id}', [MenusController::class, 'update']);
    Route::get('menus/delete/{id}', [MenusController::class, 'delete']);
    Route::post('menus/update-block1/{id}', [MenusController::class,'updateBlock1Status']);
    Route::post('menus/update-category/{id}', [MenusController::class,'updateCategory']);

    Route::get('reviews', [ReviewsController::class, 'list']);
    Route::get('reviews/add', [ReviewsController::class, 'add']);
    Route::post('reviews/add', [ReviewsController::class, 'store']);
    Route::get('reviews/edit/{id}', [ReviewsController::class, 'edit']);
    Route::post('reviews/edit/{id}', [ReviewsController::class, 'update']);
    Route::get('reviews/delete/{id}', [ReviewsController::class, 'delete']);
    Route::post('reviews/update-block1/{id}', [ReviewsController::class,'updateBlock1Status']);

    // Offer routes
    Route::get('offer', [OfferController::class, 'list']);
    Route::get('offer/add', [OfferController::class, 'add']);
    Route::post('offer/add', [OfferController::class, 'insert']);
    Route::get('offer/edit/{id}', [OfferController::class, 'edit']);
    Route::post('offer/edit/{id}', [OfferController::class, 'update']);
    Route::get('offer/delete/{id}', [OfferController::class, 'delete']);
    Route::post('offer/update-block1/{id}', [OfferController::class,'updateBlock1Status']);


    // Gallery category
    Route::get('gallery-categories', [GalleryCategoryController::class, 'list']);
    Route::get('gallery-categories/add', [GalleryCategoryController::class, 'add']);
    Route::post('gallery-categories/add', [GalleryCategoryController::class, 'insert']);
    Route::get('gallery-categories/delete/{id}', [GalleryCategoryController::class, 'delete']);

    // Gallery
    Route::get('gallery', [GalleryController::class, 'list']);
    Route::get('gallery/add', [GalleryController::class, 'add']);
    Route::post('gallery/add', [GalleryController::class, 'insert']);
    Route::get('gallery/edit/{id}', [GalleryController::class, 'edit']);
    Route::post('gallery/edit/{id}', [GalleryController::class, 'update']);
    Route::get('gallery/delete/{id}', [GalleryController::class, 'delete']);
    Route::post('gallery/update-block1/{id}', [GalleryController::class,'updateBlock1Status']);
    Route::post('gallery/update-category/{id}', [GalleryController::class,'updateCategory']);

    Route::get('faq-categories', [FaqCategoryController::class, 'list']);
    Route::post('faq-categories', [FaqCategoryController::class, 'insert']);
    Route::get('faq-categories/delete/{id}', [FaqCategoryController::class, 'delete']);

    Route::get('faqs', [FaqController::class, 'list']);
    Route::get('faqs/add', [FaqController::class, 'add']);
    Route::post('faqs/add', [FaqController::class, 'insert']);
    Route::get('faqs/edit/{id}', [FaqController::class, 'edit']);
    Route::post('faqs/edit/{id}', [FaqController::class, 'update']);
    Route::get('faqs/delete/{id}', [FaqController::class, 'delete']);
    Route::post('faqs/update-category/{id}', [FaqController::class, 'updateCategory']);

    Route::get('subscribers', [EmailSubscriberController::class, 'list']);
    Route::get('subscribers/export-to-excel', [EmailSubscriberController::class, 'exportToExcel']);
    Route::get('subscribers/delete/{id}', [EmailSubscriberController::class, 'delete']);

    Route::get('general', [SiteSettingController::class, 'general'])->name('settings.general');
    Route::post('general/store', [SiteSettingController::class, 'generalStore'])->name('settings.general.store');
    Route::post('social-media/store', [SiteSettingController::class, 'socialMediaStore'])->name('settings.socialmedia.store');
    Route::post('home-page/store', [SiteSettingController::class, 'homePageStore'])->name('settings.home-page.store');
    Route::post('contact-us/store', [SiteSettingController::class, 'contactUsStore'])->name('settings.contact-us.store');
    Route::get('seo-manager', [SiteSettingController::class, 'seoManager'])->name('settings.seo-manager');
    Route::post('seo-manager', [SiteSettingController::class, 'seoManagerStore'])->name('settings.seo-manager.store');

    Route::get('smtp-setting', [SiteSettingController::class, 'smtp_setting']);
    Route::post('smtp-setting', [SiteSettingController::class, 'update_smtp_setting']);

    Route::get('payment-setting', [SiteSettingController::class, 'payment_setting']);
    Route::post('payment-setting', [SiteSettingController::class, 'update_payment_setting']);

    Route::post('description-images/save', [DescriptionImageController::class, 'saveDescImage'])->name('description.save.image');
    Route::post('description-images/delete', [DescriptionImageController::class, 'deleteDescImage'])->name('description.delete.image');


});

Route::group(['as' => 'admin.', 'middleware' => 'admin'], function () {

    Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
    Route::get('/generate-sitemap', [SitemapController::class, 'generate'])->name('generate-sitemap');

});

Route::get('/system-clear-cache', function () {
	Artisan::call('optimize:clear');
	Artisan::call('cache:clear');
	Artisan::call('config:clear');
	Artisan::call('view:clear');
	Artisan::call('route:clear');
	// Artisan::call('migrate');
	// Artisan::call('db:seed');
    // Artisan::call('storage:link');
	return "Cache is cleared";
});

require __DIR__.'/front.php';



