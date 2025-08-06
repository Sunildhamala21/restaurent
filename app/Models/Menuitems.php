<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sitemap\Contracts\Sitemapable;
use Carbon\Carbon;
use Spatie\Sitemap\Tags\Url;

class Menuitems extends Model implements Sitemapable
{
    use HasFactory;

    protected $table = 'menuitems';

    protected $guarded = ['id'];

    public function category()
    {
        return $this->belongsTo(Menucategory::class, 'menu_category_id');
    }

    public function getimageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/menus');
        	return $image_url . '/' . $this->attributes['id'] . '/' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function getlargeImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/menus');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'large_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function getmediumImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/menus');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'medium_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function getthumbImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/menus');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'thumb_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function seo()
    {
        return $this->morphOne(Seo::class, 'seoable');
    }

    public function getLinkAttribute()
	{
	    return route('front.menus.show', ['slug' => $this->attributes['slug']]);
	}


	public function toSitemapTag(): Url|string|array    
    {
        return Url::create(route('front.menus.show', ['slug' => $this->attributes['slug']]))
        ->setLastModificationDate(Carbon::create($this->updated_at));
    }
}
