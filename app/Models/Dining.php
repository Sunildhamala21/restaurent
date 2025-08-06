<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sitemap\Contracts\Sitemapable;
use Carbon\Carbon;
use Spatie\Sitemap\Tags\Url;

class Dining extends Model implements Sitemapable
{
    use HasFactory;

    protected $table = 'dinings';

    protected $appends = ['imageUrl'];


    public function seo()
    {
        return $this->hasOne(DiningSeo::class,'dining_id');
    }

    public function getImage()
    {
        return $this->hasMany(DiningGallery::class,'dining_id')->orderBy('order_by', 'asc');
    }

    static function getImageSingle($dining_id)
    {
        return DiningGallery::where('dining_id', '=', $dining_id)->orderBy('order_by', 'asc')->first();
    }

    public function getLinkAttribute()
	{
	    return route('front.dining.show', ['slug' => $this->attributes['slug']]);
	}

    public function toSitemapTag(): Url|string|array    
    {
        return Url::create(route('front.dining.show', ['slug' => $this->attributes['slug']]))
        ->setLastModificationDate(Carbon::create($this->updated_at));
    }
}
