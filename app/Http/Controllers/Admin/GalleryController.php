<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use App\Models\Gallery;
use Illuminate\Http\Request;
// use Image;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function list()
    {
        $data['getRecord'] = Gallery::with('category')->orderBy('galleries.id', 'desc')->where('galleries.status', '=', 1)->get();;
        $data['categories'] = GalleryCategory::where('status','=',1)->orderBy('name')->get();
        return view('admin.gallery.list', $data);
    }

    public function add()
    {
        $data['categories'] = GalleryCategory::where('status','=',1)->orderBy('name')->get();
        return view('admin.gallery.add', $data);
    }

    public function insert(Request $request)
    {

        $request->validate([
            'name' => 'required|max:255',
        ]);

        $gallery = new Gallery;
        $gallery->name = trim($request->name);
        $gallery->status = 1;
        $gallery->gal_category_id = trim($request->gal_category_id);
        $gallery->image_alt = trim($request->image_alt);
        $gallery->save();

        if (!empty($request->file('image_name')))
         {
             $file = $request->file('image_name');
             $imageType = $file->getClientOriginalExtension();
             $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
             $path = 'public/galleries/' . $gallery->id . '/';
 
             Storage::makeDirectory($path);
 
             // Save image
             $image = Image::make($file);
             Storage::put($path . $imageName, (string) $image->encode('jpg', 100));

             // Large Image (1600x1000)
             $largeImage = Image::make($file)->fit(1600, 1000)->encode('jpg', 90);
             Storage::put($path . 'large_' . $imageName, (string) $largeImage);

             // Medium Image (360x360)
             $mediumImage = Image::make($file)->fit(480, 360)->encode('jpg', 90);
             Storage::put($path . 'medium_' . $imageName, (string) $mediumImage);

             // Thumbnail (100x100)
             $thumbImage = Image::make($file)->fit(200, 100)->encode('jpg', 90);
             Storage::put($path . 'thumb_' . $imageName, (string) $thumbImage);

 
             $gallery->image_name = $imageName;
             $gallery->save();
        }

        return redirect('admin/gallery')->with('success', 'Gallery Created Successfully');
    }

    public function edit($id)
    {
        $gallery = Gallery::find($id);
    
        if(!empty($gallery)) {
            $data['gallery'] = $gallery;
            $data['categories'] = GalleryCategory::where('status','=',1)->orderBy('name')->get();
            return view('admin.gallery.edit', $data);
        }
        return redirect()->back()->with('error', 'Gallery not found.');
    }
    

    public function update(Request $request,$id)
    {
        $gallery = Gallery::find($id);

        if(!empty($gallery))
        {

            $gallery->name = trim($request->name);
            $gallery->status = 1;
            $gallery->gal_category_id = trim($request->gal_category_id);
            $gallery->image_alt = trim($request->image_alt);

            if ($request->hasFile('image_name')) {
                $path = 'public/galleries/' . $gallery->id . '/';
                Storage::delete([
                    $path . $gallery->image_name, // Original
                    $path . 'large_' . $gallery->image_name, // Large
                    $path . 'medium_' . $gallery->image_name, // Medium
                    $path . 'thumb_' . $gallery->image_name // Thumbnail
                ]);
        
                // Upload the new image
                $file = $request->file('image_name');
                $imageType = $file->getClientOriginalExtension();
                $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
                $path = 'public/galleries/' . $gallery->id . '/';
                
                Storage::makeDirectory($path);
        
                $image = Image::make($file);
                Storage::put($path . $imageName, (string) $image->encode('jpg', 100));

                // Large Image (1600x1000)
                $largeImage = Image::make($file)->fit(1600, 1000)->encode('jpg', 90);
                Storage::put($path . 'large_' . $imageName, (string) $largeImage);

                // Medium Image (360x360)
                $mediumImage = Image::make($file)->fit(480, 360)->encode('jpg', 90);
                Storage::put($path .  'medium_' . $imageName, (string) $mediumImage);

                // Thumbnail (100x100)
                $thumbImage = Image::make($file)->fit(200, 100)->encode('jpg', 90);
                Storage::put($path . 'thumb_' . $imageName, (string) $thumbImage);

        
                $gallery->image_name = $imageName;
                $gallery->save();

            }

            $gallery->save();

            return redirect('admin/gallery')->with('success','Gallery Updated Successfully');
        }
        else 
        {
            abort(404);
        }
    }

    public function delete($id)
    {
        $gallery  = Gallery::find($id);
        $path = 'public/galleries/';

        if($gallery)
        {
            Storage::deleteDirectory($path . $id);

            $gallery->delete();
            return redirect()->back()->with('success','Gallery Deleted Successfully');
        }
        return redirect()->back()->with('error', 'Gallery Id not found');
    }

    public function updateCategory(Request $request, $id)
    {
        $success = false;
        $message = "";

        $gallery = Gallery::find($id);
        $gallery->gal_category_id = $request->gal_category_id;
        if ($gallery->save()) {
            $success = true;
            $message = "Category updated successfully.";
        }

        return response()->json([
            'data' => (object) [],
            'success' => $success,
            'message' => $message
        ]);
    }

    public function updateBlock1Status($id)
    {
        $success = false;
        $message = "";

        $product = Gallery::find($id);

        if ($product) {
            if ($product->block_1 == 1) {
                $product->block_1 = 0;
            } else {
                $product->block_1 = 1;
            }

            if ($product->save()) {
                $message = "Gallery has been featured.";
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
