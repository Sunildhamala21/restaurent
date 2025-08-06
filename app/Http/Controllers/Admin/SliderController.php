<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
// use Image;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class SliderController extends Controller
{
    public function list()
    {
        $data['getRecord'] = Slider::orderBy('slider.id', 'desc')->where('slider.is_delete', '=', 0)->get();
        return view('admin.slider.list', $data);
    }

    public function add()
    {
        return view('admin.slider.add');
    }

    public function insert(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        $slider  = new Slider;
        $slider->title = trim($request->title);
        $slider->sub_title = trim($request->sub_title);
        $slider->button_name = trim($request->button_name);
        $slider->button_link = trim($request->button_link);
        $slider->status = 1;
        $slider->save();

        if (!empty($request->file('image_name')))
         {
             $file = $request->file('image_name');
             $imageType = $file->getClientOriginalExtension();
             $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
             $path = 'public/slider/' . $slider->id . '/';
 
             Storage::makeDirectory($path);
 
             // Save image
             $image = Image::make($file);
             Storage::put($path . $imageName, (string) $image->encode('jpg', 100));

             // Large Image (800x400)
            $largeImage = Image::make($file)->fit(1600, 1000)->encode('jpg', 90);
            Storage::put($path . 'large_' . $imageName, (string) $largeImage);

            // Medium Image (600x300)
            $mediumImage = Image::make($file)->fit(1200, 800)->encode('jpg', 90);
            Storage::put($path . 'medium_' . $imageName, (string) $mediumImage);

            // Thumbnail (200x100)
            $thumbImage = Image::make($file)->fit(200, 100)->encode('jpg', 90);
            Storage::put($path . 'thumb_' . $imageName, (string) $thumbImage);
 
             $slider->image_name = $imageName;
             $slider->image_type = $imageType;
             $slider->save();
        }

        return redirect('admin/slider')->with('success','Slider Created Successfully');
    }

    public function edit($id)
    {
        $data['getRecord'] = Slider::find($id);
        return view('admin.slider.edit', $data);
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        $slider  = Slider::find($id);
        $slider->title = trim($request->title);
        $slider->sub_title = trim($request->sub_title);
        $slider->button_name = trim($request->button_name);
        $slider->button_link = trim($request->button_link);
        $slider->status = 1;
        $slider->save();

        // image
        if ($request->hasFile('image_name')) {
            $file = $request->file('image_name');
            $imageType = $file->getClientOriginalExtension();
            $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
            
            $path = 'public/slider/' . $slider->id . '/';

            Storage::delete([
                $path . $slider->image_name, // Original
                $path . 'large_' . $slider->image_name, // Large
                $path . 'medium_' . $slider->image_name, // Medium
                $path . 'thumb_' . $slider->image_name // Thumbnail
            ]);

            $path = 'public/slider/';

            $image = Image::make($file);
            Storage::put($path . $slider->id . '/' . $imageName, (string) $image->encode('jpg', 100));

            $largeImage = Image::make($file)->fit(1600, 1000)->encode('jpg', 90);
            Storage::put($path . $slider->id . '/' . 'large_' . $imageName, (string) $largeImage);
    
            $mediumImage = Image::make($file)->fit(1200, 800)->encode('jpg', 90);
            Storage::put($path . $slider->id . '/' . 'medium_' . $imageName, (string) $mediumImage);
    
            $thumbImage = Image::make($file)->fit(200, 100)->encode('jpg', 90);
            Storage::put($path . $slider->id . '/' . 'thumb_' . $imageName, (string) $thumbImage);
    
            $slider->image_name = $imageName;
            $slider->image_type = $imageType;
            $slider->save();
        }

        return redirect('admin/slider')->with('success','Slider Updated Successfully');

    }

    public function delete($id)
    {
        $slider  = Slider::find($id);
        $path = 'public/slider/';
        if($slider)
        {
            Storage::deleteDirectory($path . $id);
            $slider->is_delete = 1;
            $slider->save();
            $slider->delete();
            return redirect()->back()->with('success','Slider Deleted Successfully');
        }
        return redirect()->back()->with('error', 'Slider charges Id not found');
    }
}
