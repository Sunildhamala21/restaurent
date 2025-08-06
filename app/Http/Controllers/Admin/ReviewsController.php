<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
// use Image;
use Intervention\Image\Facades\Image;

class ReviewsController extends Controller
{
    public function list()
    {
        $data['getRecord'] = Review::where('status','1')->get();
        return view('admin.review.list', $data);
    }

    public function add()
    {
        return view('admin.review.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'image_name' => 'nullable|image',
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
        return redirect('admin/reviews')->with('success', 'Review Created Successfully');
    }

    public function edit($id)
    {
        $review = review::find($id);
    
        if(!empty($review)) {
            $data['review'] = $review;
            return view('admin.review.edit', $data);
        }
        return redirect()->back()->with('error', 'Dining not found.');
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);
        
        $reviews  = Review::find($id);
        $reviews->title = trim($request->title);
        $reviews->email = trim($request->email);
        $reviews->name = trim($request->name);
        $reviews->country = trim($request->country);
        $reviews->review = trim($request->review);
        $reviews->rating = trim($request->rating);

        $reviews->save();

        // image
        if ($request->hasFile('image_name')) {
            $file = $request->file('image_name');
            $imageType = $file->getClientOriginalExtension();
            $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
            
            $path = 'public/reviews/' . $reviews->id . '/';
            Storage::delete([
                $path . $reviews->image_name, // Original
                $path . 'large_' . $reviews->image_name, // Large
                $path . 'medium_' . $reviews->image_name, // Medium
                $path . 'thumb_' . $reviews->image_name // Thumbnail
            ]);

            $path = 'public/reviews/';

            $image = Image::make($file);
            Storage::put($path . $reviews->id . '/' . $imageName, (string) $image->encode('jpg', 100));

            // Large Image (1600x1000)
            $largeImage = Image::make($file)->fit(1600, 1000)->encode('jpg', 90);
            Storage::put($path . $reviews->id . '/' . 'large_' . $imageName, (string) $largeImage);

            // Medium Image (360x360)
            $mediumImage = Image::make($file)->fit(480, 480)->encode('jpg', 90);
            Storage::put($path . $reviews->id .  '/' . 'medium_' . $imageName, (string) $mediumImage);

            // Thumbnail (100x100)
            $thumbImage = Image::make($file)->fit(100, 100)->encode('jpg', 90);
            Storage::put($path . $reviews->id . '/' . 'thumb_' . $imageName, (string) $thumbImage);
    
            $reviews->image_name = $imageName;
            $reviews->image_type = $imageType;
            $reviews->save();
        }
      
        return redirect('admin/reviews')->with('success','Review Updated Successfully');
    }


    public function delete($id)
    {
        $reviews  = Review::find($id);
        $path = 'public/reviews/';

        if($reviews)
        {
            Storage::deleteDirectory($path . $id);

            $reviews->delete();
            return redirect()->back()->with('success','Review Deleted Successfully');
        }
        return redirect()->back()->with('error', 'Review Id not found');
    }



    public function updateBlock1Status($id)
    {
        $success = false;
        $message = "";

        $Review = Review::find($id);

        if ($Review) {
            if ($Review->publish == 1) {
                $Review->publish = 0;
            } else {
                $Review->publish = 1;
            }

            if ($Review->save()) {
                $message = "Review has been featured.";
                $success = true;
            }

        } else {
            $message = __('alerts.not_found_error');
        }

        return response()->json([
            'data' => [],
            'success' => $success,
            'message' => $message
        ]);
    }
}
