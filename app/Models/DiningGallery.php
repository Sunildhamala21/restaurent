<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiningGallery extends Model
{
    use HasFactory;

    protected $table = 'dining_image';

    protected $appends = ['imageUrl'];


    public function getimageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/dinings');
            return $image_url . '/' . $this->attributes['dining_id'] . '/' . $this->attributes['image_name'];
        }
        return config('constants.default_image_url');
    }

    public function getlargeImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/dinings');
        	return $image_url . '/' . $this->attributes['dining_id'] . '/' .'large_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function getmediumImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/dinings');
        	return $image_url . '/' . $this->attributes['dining_id'] . '/' .'medium_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    public function getthumbImageUrl()
    {
        if (isset($this->attributes['image_name']) && !empty($this->attributes['image_name'])) {
            $image_url = url('/storage/dinings');
        	return $image_url . '/' . $this->attributes['dining_id'] . '/' .'thumb_' . $this->attributes['image_name'];
        }
	    return config('constants.default_image_url');;
    }

    static function getSingle($id)
    {
        return self::find($id);
    }
}
