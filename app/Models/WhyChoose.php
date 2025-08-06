<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhyChoose extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'why_chooses';

    protected $appends = ['imageUrl', 'thumbImageUrl', 'link'];


    static public function getSlug($slug)
    {
        return self::where('slug','=',$slug)
            ->first();
    }


    public function getimageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/why-chooses');
        	return $image_url . '/' . $this->attributes['id'] . '/' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function getlargeImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/why-chooses');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'large_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function getmediumImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/why-chooses');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'medium_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function getthumbImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/why-chooses');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'thumb_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }
}
