<?php

namespace App\Actions;

use App\Models\Blog;
use App\Models\Dining;
use App\Models\Offer;
use App\Models\Page;
use App\Models\Room;
use Carbon\Carbon;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class BuildSitemap
{
    public function handle()
    {
        $sitemap = Sitemap::create()
            ->add(Room::where('status', 1)->get())
            ->add(Url::create(route('front.rooms.index'))
                    ->setLastModificationDate(Carbon::today())
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                    ->setPriority(1))
                ->add(Dining::where('status', 1)->get())
            ->add(Url::create(route('front.dining.index'))
                ->setLastModificationDate(Carbon::today())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                ->setPriority(0.9))
            ->add(Offer::where('status', 1)->get())
            ->add(Url::create(route('front.offer.index'))
                ->setLastModificationDate(Carbon::today())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                ->setPriority(0.9))
                ->add(Offer::where('status', 1)->get())
            ->add(Blog::where('status', 1)->get())
            ->add(Url::create(route('front.blogs.index'))
                ->setLastModificationDate(Carbon::today())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                ->setPriority(0.9))
            ->add(Page::where('status', 1)->get())
            ->add(Url::create(route('home'))
                ->setLastModificationDate(Carbon::today())
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                ->setPriority(0.8));
        $sitemap->writeToFile(public_path('sitemap.xml'));
    }
}