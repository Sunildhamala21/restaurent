<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhyChoose;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class WhyChooseController extends Controller
{
    public function list()
    {
        $data['getRecord'] = WhyChoose::orderBy('why_chooses.id', 'desc')->where('why_chooses.is_delete', '=', 0)->where('why_chooses.status', '=', 1)->get();
        return view('admin.whychoose.list', $data);
    }

    public function add()
    {
        return view('admin.whychoose.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);
        
        $whychoose  = new WhyChoose;
        $whychoose->title = trim($request->title);
        $whychoose->description = trim($request->description);
        $whychoose->slug = $this->create_slug_title($whychoose->title);
        $whychoose->status = 1;
        $whychoose->save();

        if (!empty($request->file('image_name')))
         {
             $file = $request->file('image_name');
             $imageType = $file->getClientOriginalExtension();
             $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
             $path = 'public/why-chooses/' . $whychoose->id . '/';
 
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
             $thumbImage = Image::make($file)->fit(200, 100)->encode('jpg', 90);
             Storage::put($path . 'thumb_' . $imageName, (string) $thumbImage);

             $whychoose->image_name = $imageName;
             $whychoose->image_type = $imageType;
             $whychoose->save();
        }

        return redirect('admin/why-choose-us')->with('success','Why Choose Us Create Successfully');

    }

    public function edit($id)
    {
        $data['getRecord'] = WhyChoose::find($id);
        return view('admin.whychoose.edit', $data);
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);
        
        $whychoose  = WhyChoose::find($id);
        $whychoose->title = trim($request->title);
        $whychoose->description = trim($request->description);
        $whychoose->slug = $this->create_slug_title($whychoose->title);
        $whychoose->status = 1;
        $whychoose->save();

        // image
        if ($request->hasFile('image_name')) {
            $file = $request->file('image_name');
            $imageType = $file->getClientOriginalExtension();
            $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
            
            $path = 'public/why-chooses/' . $whychoose->id . '/';
            Storage::delete([
                $path . $whychoose->image_name, // Original
                $path . 'large_' . $whychoose->image_name, // Large
                $path . 'medium_' . $whychoose->image_name, // Medium
                $path . 'thumb_' . $whychoose->image_name // Thumbnail
            ]);

            $path = 'public/why-chooses/';

            $image = Image::make($file);
            Storage::put($path . $whychoose->id . '/' . $imageName, (string) $image->encode('jpg', 100));

            // Large Image (1600x1000)
            $largeImage = Image::make($file)->fit(600, 400)->encode('jpg', 90);
            Storage::put($path . $whychoose->id . '/' . 'large_' . $imageName, (string) $largeImage);

            // Medium Image (360x360)
            $mediumImage = Image::make($file)->fit(480, 360)->encode('jpg', 90);
            Storage::put($path . $whychoose->id .  '/' . 'medium_' . $imageName, (string) $mediumImage);

            // Thumbnail (100x100)
            $thumbImage = Image::make($file)->fit(200, 100)->encode('jpg', 90);
            Storage::put($path . $whychoose->id . '/' . 'thumb_' . $imageName, (string) $thumbImage);
    

            $whychoose->image_name = $imageName;
            $whychoose->image_type = $imageType;
            $whychoose->save();
        }

        return redirect('admin/why-choose-us')->with('success','Why Choose Us Updated Successfully');
    }

    public function delete($id)
    {
        $whychoose  = WhyChoose::find($id);
        $path = 'public/why-chooses/';

        if ($whychoose) {
            Storage::deleteDirectory($path . $id);
            $whychoose->is_delete = 1;
            $whychoose->save();

            $whychoose->delete();

            return redirect()->back()->with('success', 'Why Choose Us Deleted Successfully');
        }
        return redirect()->back()->with('error', 'Why Choose Us Id not found');
    }
}
