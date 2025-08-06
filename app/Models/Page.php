<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Sitemap\Contracts\Sitemapable;
use Carbon\Carbon;
use Spatie\Sitemap\Tags\Url;

class Page extends Model implements Sitemapable
{
    use HasFactory;
    protected $guarded = ['id'];

    protected $table = 'pages';

    protected $appends = ['imageUrl', 'thumbImageUrl', 'link'];


    static public function getSlug($slug)
    {
        return self::where('slug','=',$slug)
            // ->where('pages.is_delete', '=', 0)
            // ->where('pages.status', '=', 1)
            ->first();
    }

    public function seo()
    {
        return $this->morphOne(Seo::class, 'seoable');
    }
    
    // public function getLinkAttribute()
    // {
    //     return $this->attributes['link'] ?? 'javascript:;';
    // }

    public function getLinkAttribute()
    {
        return route('front.pages.show', ['slug' => $this->attributes['slug']]);
    }

    public function getimageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/page');
        	return $image_url . '/' . $this->attributes['id'] . '/' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function getlargeImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/page');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'large_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function getmediumImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/page');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'medium_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function getthumbImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/page');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'thumb_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function toSitemapTag(): Url|string|array    
    {
        return Url::create(route('front.pages.show', ['slug' => $this->attributes['slug']]))
        ->setLastModificationDate(Carbon::create($this->updated_at));
    }
}
