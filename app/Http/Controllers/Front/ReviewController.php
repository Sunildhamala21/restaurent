<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\Recaptcha\RecaptchaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
// use Image;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;


class ReviewController extends Controller
{
    public function reviews()
    {
        $reviews = Review::latest()->published()->where('publish','1')->paginate(9);
        return view('front.reviews.index', compact('reviews'));
    }

    public function create()
    {
        return view('front.reviews.create');
    }

    public function store(Request $request)
    {
        $verifiedRecaptcha = RecaptchaService::verifyRecaptcha($request->get('g-recaptcha-response'));

        if (! $verifiedRecaptcha) {
            return back()->with('error_message', 'Recaptcha error.');
        }

        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'country' => 'required',
            'title' => 'required',
            'rating' => 'required',
            'review' => 'required',
            'image_name' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $reviews = new Review;

        $reviews->title = trim($request->title);
        $reviews->email = trim($request->email);
        $reviews->name = trim($request->name);
        $reviews->country = trim($request->country);
        $reviews->review = trim($request->review);
        $reviews->rating = trim($request->rating);

        $reviews->save();

        if ($request->hasFile('image_name')) {
            $file = $request->file('image_name');
            $imageType = $file->getClientOriginalExtension();
            $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;

            $path = 'public/reviews/' . $reviews->id . '/';

            Storage::makeDirectory($path);


            $image = Image::make($file)->encode('jpg', 100);
            Storage::put($path . $imageName, (string) $image);

            $largeImage = Image::make($file)->fit(1600, 1000)->encode('jpg', 90);
             Storage::put($path . 'large_' . $imageName, (string) $largeImage);

             // Medium Image (360x360)
             $mediumImage = Image::make($file)->fit(480, 480)->encode('jpg', 90);
             Storage::put($path . 'medium_' . $imageName, (string) $mediumImage);

             // Thumbnail (100x100)
             $thumbImage = Image::make($file)->fit(100, 100)->encode('jpg', 90);
             Storage::put($path . 'thumb_' . $imageName, (string) $thumbImage);

            $reviews->image_name = $imageName;
            $reviews->image_type = $imageType;
            $reviews->save();                      
        }

        return redirect()->route('front.reviews.index')->with('success', 'Thank you for your review. Have a nice day!');
    }
}
