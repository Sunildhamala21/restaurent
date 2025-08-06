<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $table = 'reviews';
    
    public function getimageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/reviews');
        	return $image_url . '/' . $this->attributes['id'] . '/' . $this->attributes['image_name'];
        }
	    return config('constants.default_user');
    }

    public function getlargeImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/reviews');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'large_' . $this->attributes['image_name'];
        }
	    return config('constants.default_user');;
    }

    public function getmediumImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/reviews');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'medium_' . $this->attributes['image_name'];
        }
	    return config('constants.default_user');;
    }

    public function getthumbImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/reviews');
        	return $image_url . '/' . $this->attributes['id'] . '/' .'thumb_' . $this->attributes['image_name'];
        }
	    return config('constants.default_user');;
    }

    public function scopePublished($query)
    {
        return $query->where('status', 1);
    }

}
