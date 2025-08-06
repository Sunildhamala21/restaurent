<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Seo extends Model
{
    use HasFactory;

	protected $table = 'seos';

	protected $appends = ['socialImageUrl'];
    protected $fillable = ['seoable_id', 'seoable_type'];

	public function seoable()
    {
        return $this->morphTo();
    }

	public function getSocialImageUrlAttribute()
	{
	    if (isset($this->attributes['social_image']) && !empty($this->attributes['social_image'])) {
	        $image_url = url('/storage/seos');
	    	return $image_url . '/' . $this->attributes['id'] . '/' . $this->attributes['social_image'];
	    }
	    return '';
	}

}