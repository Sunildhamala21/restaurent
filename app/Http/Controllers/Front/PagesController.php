<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Page;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    // public function about()
    // {
    //     $getPage = Page::getSlug('about-us');
    //     $data['getPage'] = $getPage;
    //     $seo = $getPage->seo;
    //     $data['seo'] = $seo;
    //     $data['Settings'] = SiteSetting::getSingle();
    //     $data['HomeSetting'] = HomeSetting::getSingle();
    //     return view('front.page.about', $data);
    // }

    public function show($slug)
	{
		$getPage = Page::where('slug', '=', $slug)->where('pages.is_delete', '=', 0)->where('pages.status', '=', 1)->firstorFail();
        if ($getPage) {
            $data['getPage'] = $getPage;
            $seo = $getPage->seo;
            $data['seo'] = $seo;
			return view('front.page.show', $data);
		}
		return abort(404);
	}

    public function contact()
    {
        return view('front.page.contact-us');
    }

}
