<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Request;
use Spatie\Sitemap\Contracts\Sitemapable;
use Carbon\Carbon;
use Spatie\Sitemap\Tags\Url;

class Blog extends Model implements Sitemapable
{
    use HasFactory;

    protected $table = 'blogs';


    public function seo()
    {
        return $this->morphOne(Seo::class, 'seoable');
    }


    static public function getRecordAll()
    {
        $return = self::select('blogs.*');

        if(!empty(Request::get('search')))
        {
            $return = $return->where('blogs.title',  'like', '%'.Request::get('search').'%');
        }

        $return =   $return->where('blogs.is_delete', '=', 0)
                    ->where('blogs.status', '=', 1)
                    ->orderBy('blogs.id', direction: 'desc')
                    ->paginate(10);
        return $return;
    }

   

    public function getimageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/blog');
        	return $image_url . '/' . $this->attributes['id'] . '/' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function getlargeImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/blog');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'large_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function getmediumImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/blog');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'medium_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function getthumbImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/blog');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'thumb_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

   
    public function getComment()
    {
        return $this->hasMany(BlogComment::class,'blog_id')
            ->select('blog_comment.*')
            ->join('users', 'users.id', '=', 'blog_comment.user_id')
            ->orderBy('blog_comment.id', 'desc');
    }

    public function getCommentCount()
    {
        return $this->hasMany(BlogComment::class,'blog_id')
            ->select('blog_comment.id')
            ->join('users', 'users.id', '=', 'blog_comment.user_id')
            ->count();
    }

    public function similar_blogs()
    {
        return $this->belongsToMany(Blog::class, 'similar_blogs', 'parent_id', 'blog_id');
    }

    public function toSitemapTag(): Url|string|array    
    {
        return Url::create(route('front.blogs.show', ['slug' => $this->attributes['slug']]))
        ->setLastModificationDate(Carbon::create($this->updated_at));
    }
}
