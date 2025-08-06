<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Http\Request;
use Mail;
use App\Mail\OfferQuickInquiry;
use App\Models\SiteSetting;

class OffersController extends Controller
{
    public function index()
    {
        $data['offers'] = Offer::where('offers.status', '=', 1)->orderBy('offers.id', 'desc')->paginate(9);
        return view('front.offer.index',$data);
    }

    public function show($slug)
    {
        $data['offers'] = Offer::where('slug','=',$slug)->first();
        if($data['offers']){

            return view('front.offer.show',$data);
        }
        return abort(404);
    }

}
