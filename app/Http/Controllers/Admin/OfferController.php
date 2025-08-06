<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Http\Request;
// use Image;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class OfferController extends Controller
{
    public function list()
    {
        $data['getRecord'] = Offer::orderBy('offers.id', 'desc')->where('offers.status', '=', 1)->get();
        return view('admin.offer.list', $data);
    }

    public function add()
    {
        return view('admin.offer.add');
    }

    public function insert(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        $offer  = new Offer;
        $offer->title = trim($request->title);
        $offer->offer_date = trim($request->offer_date);
        $offer->includes = trim($request->includes);
        $offer->description = trim($request->description);
        $offer->slug = $this->create_slug_title($offer->title);
        $offer->status = 1;
        $offer->save();

        if (!empty($request->file('image_name')))
         {
             $file = $request->file('image_name');
             $imageType = $file->getClientOriginalExtension();
             $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
             $path = 'public/offers/' . $offer->id . '/';
 
             Storage::makeDirectory($path);
 
             // Save image
             $image = Image::make($file);
             Storage::put($path . $imageName, (string) $image->encode('jpg', 100));

             // Large Image (1600x1000)
             $largeImage = Image::make($file)->fit(880, 660)->encode('jpg', 90);
             Storage::put($path . 'large_' . $imageName, (string) $largeImage);

             // Medium Image (360x360)
             $mediumImage = Image::make($file)->fit(480, 360)->encode('jpg', 90);
             Storage::put($path . 'medium_' . $imageName, (string) $mediumImage);

             // Thumbnail (100x100)
             $thumbImage = Image::make($file)->fit(100, 100)->encode('jpg', 90);
             Storage::put($path . 'thumb_' . $imageName, (string) $thumbImage);

 
             $offer->image_name = $imageName;
             $offer->save();
        }

        return redirect('admin/offer')->with('success','Offer Created Successfully');
    }

    public function edit($id)
    {
        $data['dining'] = Offer::find($id);
        return view('admin.offer.edit', $data);
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);
    
        $offer = Offer::find($id);
        
        $offer->title = trim($request->title);
        $offer->offer_date = trim($request->offer_date);
        $offer->includes = trim($request->includes);
        $offer->description = trim($request->description);
        $offer->slug = $this->create_slug_title($offer->title);
        $offer->status = 1;
        $offer->save();
    
        // Check if a new image is uploaded
        if ($request->hasFile('image_name')) {
            // Get the path of the old image
            
            $path = 'public/offers/' . $offer->id . '/';
            Storage::delete([
                $path . $offer->image_name, // Original
                $path . 'large_' . $offer->image_name, // Large
                $path . 'medium_' . $offer->image_name, // Medium
                $path . 'thumb_' . $offer->image_name // Thumbnail
            ]);
    
            // Upload the new image
            $file = $request->file('image_name');
            $imageType = $file->getClientOriginalExtension();
            $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
            $path = 'public/offers/' . $offer->id . '/';
            
            Storage::makeDirectory($path);
    
            $image = Image::make($file);
            Storage::put($path . $imageName, (string) $image->encode('jpg', 100));

            // Large Image (1600x1000)
            $largeImage = Image::make($file)->fit(880, 660)->encode('jpg', 90);
            Storage::put($path . 'large_' . $imageName, (string) $largeImage);

            // Medium Image (360x360)
            $mediumImage = Image::make($file)->fit(480, 360)->encode('jpg', 90);
            Storage::put($path . 'medium_' . $imageName, (string) $mediumImage);

            // Thumbnail (100x100)
            $thumbImage = Image::make($file)->fit(100, 100)->encode('jpg', 90);
            Storage::put($path . 'thumb_' . $imageName, (string) $thumbImage);
    
            // Update the offer with the new image info
            $offer->image_name = $imageName;
        }
    
        $offer->save();
    
        return redirect('admin/offer')->with('success', 'Offer Updated Successfully');
    }

    public function delete($id)
    {
        $offer  = Offer::find($id);
        $path = 'public/offers/';
        if($offer)
        {
            Storage::deleteDirectory($path . $id);
            $offer->save();
            $offer->delete();
            return redirect()->back()->with('success','Offer Deleted Successfully');
        }
        return redirect()->back()->with('error', 'Offer charges Id not found');
    }

    
    public function updateBlock1Status($id)
    {
        $success = false;
        $message = "";

        $menu = Offer::find($id);

        if ($menu) {
            if ($menu->block_1 == 1) {
                $menu->block_1 = 0;
            } else {
                $menu->block_1 = 1;
            }

            if ($menu->save()) {
                $message = "Offer has been featured.";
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
