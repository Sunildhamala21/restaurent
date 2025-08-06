<?php

namespace App\Http\Controllers\Front;

use App\Helpers\Setting;
use App\Http\Controllers\Controller;
use App\Models\Menuitems;
use Illuminate\Http\Request;
use Mail;
use App\Mail\MenuQuickInquiry;
use App\Services\Recaptcha\RecaptchaService;

class MenusController extends Controller
{
    public function index()
    {
        $data['menuitems'] = Menuitems::with('category')->orderBy('menuitems.id', 'desc')->where('menuitems.status', '=', 1)->get(); 
        return view('front.menus.index',$data);
    }

    public function show($slug)
    {
        $data['menuitems'] = Menuitems::where('slug','=',$slug)->with('seo')->first();
        if($data['menuitems']){

            return view('front.menus.show',$data);
        }
        return abort(404);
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
            'quantity' => 'required|integer',
            'redirect_url' => 'nullable|url',
        ]);

        $request->merge([
            'ip_address' => $request->ip(),
            'redirect_url' => $request->redirect_url,          
        ]);


        Mail::to(Setting::get('email'))->send(new MenuQuickInquiry($request));

        return back()->with('success', 'Your message has been sent.');
    }

}
