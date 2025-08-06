<?php

namespace App\Providers;

// use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use App\Http\View\Composers\MenuComposer;
use App\Models\SmtpSetting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Config;
use Illuminate\Database\Eloquent\Relations\Relation;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // View::composer(
        //     '*', // Or specify the views you want
        //     MenuComposer::class
        // );

        Relation::morphMap([
            'App\Models\Page' => \App\Models\Page::class,
            'Page' => \App\Models\Page::class,
            'Menuitems' => \App\Models\Menuitems::class,
            'Menucategory' => \App\Models\Menucategory::class,
            'Dining' => \App\Models\Dining::class,
            'Offer' => \App\Models\Offer::class,
            'App\Models\Blog' => \App\Models\Blog::class,
            // 'Blog' => \App\Models\Blog::class,
        ]);

        Paginator::useBootstrap();
        // $mailsetting = SmtpSetting::getSingle();

        // if(!empty($mailsetting))
        // {
        //     $data_mail =[
        //         'driver' =>$mailsetting->mail_mailer,
        //         'host' =>$mailsetting->mail_host,
        //         'port' =>$mailsetting->mail_port,
        //         'encryption' =>$mailsetting->mail_encryption,
        //         'username' =>$mailsetting->mail_username,
        //         'password' =>$mailsetting->mail_password,
        //         'from' => [
        //             'address' =>$mailsetting->mail_from_address,
        //             'name' =>$mailsetting->name,
        //         ],
        //     ];
        //     Config::set('mail',$data_mail);
        // }
    }
}
