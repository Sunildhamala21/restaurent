<?php

namespace App\Http\Controllers\Front;

use App\Helpers\Setting;
use App\Http\Controllers\Controller;
use App\Mail\Booking;
use App\Models\Offer;
use App\Models\WhyChoose;
use Illuminate\Http\Request;
use Mail;
use App\Mail\QuickInquiry;
use App\Models\Blog;
use App\Models\FaqCategory;
use App\Models\Gallery;
use App\Models\Review;
use App\Models\Slider;
use App\Models\Menuitems;
use App\Models\Teams;
use App\Services\Recaptcha\RecaptchaService;

class HomeController extends Controller
{
    public function home()
    {
        $data['getSlider'] = Slider::orderBy('slider.id', 'asc')->where('slider.is_delete', '=', 0)->where('slider.status', '=', 1)->get();
        $data['getBlog'] = Blog::where('blogs.is_delete', '=', 0)->where('blogs.status', '=', 1)->orderBy('blogs.id','desc')->limit(1)->get();
        $data['reviews'] = Review::latest()->published()->where('publish','1')->get();
        $data['faq_categories'] = FaqCategory::with('faqs')->get();
        $data['galleries'] = Gallery::with('category')->orderBy('galleries.id', 'desc')->where('galleries.status', '=', 1)->get();
        $data['menuitems'] = Menuitems::where('block_1','1')->get(); 
        $data['offers'] = Offer::where('offers.status', '=', 1)->orderBy('offers.id', 'desc')->where('block_1','1')->get();
        $data['teams'] = Teams::orderBy('id','desc')->get(); 
        $data['whychooses'] = WhyChoose::orderBy('id','desc')->limit(3)->get(); 
        return view('front.index', $data);
    }

    public function quickStore(Request $request)
    {
        $verifiedRecaptcha = RecaptchaService::verifyRecaptcha($request->get('g-recaptcha-response'));

        if (! $verifiedRecaptcha) {
            return back()->with('error_message', 'Recaptcha error.');
        }

        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'phone' => 'required|string',
            'address' => 'required|string',
            'message' => 'required|string',
            'redirect_url' => 'nullable|url',
        ]);

        $request->merge([
            'ip_address' => $request->ip(),
            'redirect_url' => $request->redirect_url,          
        ]);


        Mail::to(Setting::get('email'))->send(new QuickInquiry($request));

        return back()->with('success', 'Your message has been sent.');
    }

    public function homebookingStore(Request $request)
    {
        $verifiedRecaptcha = RecaptchaService::verifyRecaptcha($request->get('g-recaptcha-response'));
        if (! $verifiedRecaptcha) {
            return back()->with('error_message', 'Recaptcha error.');
        }

        $request->validate([
            'name'         => 'required|string',
            'email'        => 'required|email',
            'phone'        => 'required|string',
            'people' => 'sometimes|nullable|integer',
            'check_in'     => 'required|date',
            'time'         => 'required|date_format:H:i',
            'message'      => 'required|string',
            'redirect_url' => 'nullable|url',
        ]);
        
    
        $request->merge([
            'ip_address' => $request->ip(),
            'redirect_url' => $request->redirect_url,
            'dining_time' => \Carbon\Carbon::createFromFormat('H:i', $request->time)->format('h:i A'),
        ]);
    
        Mail::to(Setting::get('email'))->send(new Booking((object) $request));
    
        return back()->with('success', 'Your booking request has been sent.');
    }

    public function gallery()
    {
        $galleries = Gallery::with('category')->orderBy('galleries.id', 'desc')->where('galleries.status', '=', 1)->get(); 
        return view('front.gallery.index',compact('galleries'));
    }

    public function faqs()
    {
        $faq_categories = FaqCategory::with('faqs')->get();

        // $faqs = Faq::where('status', '=', 1)->get();
        return view('front.faqs.index', compact('faq_categories'));
    }

}
