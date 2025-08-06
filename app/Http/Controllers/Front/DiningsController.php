<?php

namespace App\Http\Controllers\Front;

use App\Helpers\Setting;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Mail;
use App\Mail\DiningBooking;
use App\Models\Dining;
use App\Services\Recaptcha\RecaptchaService;

class DiningsController extends Controller
{
    public function index()
    {
        $data['dinings'] = Dining::where('dinings.status', '=', 1)->orderBy('dinings.id', 'desc')->paginate(20);
        return view('front.dining.index',$data);
    }

    public function show($slug)
    {
        $data['dinings'] = Dining::where('slug','=',$slug)->with('seo')->first();
        if($data['dinings']){

            return view('front.dining.show',$data);
        }
        return abort(404);
    }
    
}
