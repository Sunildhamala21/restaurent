<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DiningSeo extends Model
{
    use HasFactory;

    protected $table = 'dining_seo';

	protected $appends = ['ogImageUrl'];

    public function getOgImageUrlAttribute()
	{
	    if (isset($this->attributes['og_image']) && !empty($this->attributes['og_image'])) {
	        $image_url = url('/storage/dining_seos');
	    	return $image_url . '/' . $this->attributes['id'] . '/' . $this->attributes['og_image'];
	    }
	    return '';
	}

	public function dining()
    {
        return $this->hasMany('seo');
    }
}
