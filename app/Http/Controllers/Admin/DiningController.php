<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningGallery;
use App\Models\Dining;
use App\Models\DiningSeo;
use Illuminate\Http\Request;
// use Image;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class DiningController extends Controller
{
    public function list()
    {
        $data['getRecord'] = Dining::orderBy('dinings.id', 'desc')->get();
        return view('admin.dining.list', $data);
    }

    public function add()
    {
        $data['dining'] = Dining::orderBy('name')->get();
        return view('admin.dining.add', $data);
    }

    public function insert(Request $request)
    {

        $request->validate([
            'name' => 'required|max:255',
            // 'image' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $dining = new Dining;
        $dining->name = trim($request->name);
        $dining->sub_title = trim($request->sub_title);
        $dining->open_close_time = trim($request->open_close_time);
        $dining->saturday_open_close_time = trim($request->saturday_open_close_time);
        $dining->status = 1;
        $dining->slug = $this->create_slug_title($dining->name);

        $dining->cuisine = trim($request->cuisine);
        $dining->capacity = trim($request->capacity);
        $dining->facilities = trim($request->facilities);
        $dining->description = trim($request->description);
        $dining->contact = trim($request->contact);
        $dining->days = trim($request->days);
        $dining->price = trim($request->price);
        $dining->save();

        // Handle images
        if (!empty($request->file('image'))) {
            foreach ($request->file('image') as $value) {
                if ($value->isValid()) {
                    $imageType = $value->getClientOriginalExtension();
                    $imageName = md5($value->getClientOriginalName() . microtime()) . '.' . $imageType;
                    $path = 'public/dinings/'. $dining->id . '/';
                    Storage::makeDirectory($path);

                    $image = Image::make($value);
                    Storage::put($path . $imageName, (string)$image->encode('jpg', 100));

                    // Large Image (1600x1000)
                    $largeImage = Image::make($value)->fit(880, 660)->encode('jpg', 90);
                    Storage::put($path . 'large_' . $imageName, (string) $largeImage);

                    // Medium Image (360x360)
                    $mediumImage = Image::make($value)->fit(480, 360)->encode('jpg', 90);
                    Storage::put($path . 'medium_' . $imageName, (string) $mediumImage);

                    // Thumbnail (100x100)
                    $thumbImage = Image::make($value)->fit(100, 100)->encode('jpg', 90);
                    Storage::put($path . 'thumb_' . $imageName, (string) $thumbImage);

                    $imageUpload = new DiningGallery;
                    $imageUpload->image_name = $imageName;
                    $imageUpload->image_type = $imageType;
                    $imageUpload->dining_id = $dining->id;
                    $imageUpload->save();
                }
            }
        }

            // Handle SEO
        if ($request->seo) {
            // dd($request->seo);
            $this->createSeo($request->seo, $dining);
        }

        return redirect('admin/dining')->with('success', 'Dining Created Successfully');
    }

    public function edit($id)
    {
        $dining = Dining::with('seo')->find($id);
    
        if(!empty($dining)) {
            $data['dining'] = $dining;
            $data['dinings'] = Dining::orderBy('name', 'ASC')
                            ->where('id', '!=', $id)
                            ->get();
            return view('admin.dining.edit', $data);
        }
        return redirect()->back()->with('error', 'Dining not found.');
    }
    

    public function update(Request $request,$id)
    {
        $dining = Dining::find($id);

        if(!empty($dining))
        {

            $dining->name = trim($request->name);
            $dining->sub_title = trim($request->sub_title);
            $dining->open_close_time = trim($request->open_close_time);
            $dining->saturday_open_close_time = trim($request->saturday_open_close_time);
            $dining->status = 1;
            $dining->slug = $this->create_slug_title($dining->name);

            $dining->cuisine = trim($request->cuisine);
            $dining->capacity = trim($request->capacity);
            $dining->facilities = trim($request->facilities);
            $dining->description = trim($request->description);
            $dining->contact = trim($request->contact);
            $dining->days = trim($request->days);
            $dining->price = trim($request->price);
            $dining->save();

            if(!empty($request->file('image')))
            {
                foreach($request->file('image') as $value)
                {
                    if($value->isValid())
                    {
                        $imageType = $value->getClientOriginalExtension();
                        $imageName = $value->getClientOriginalName();
                        $imageNameUniqid = md5($imageName . microtime()) . '.' . $imageType;
                        $imageName = $imageNameUniqid;
                        $path = 'public/dinings/';
                        
                        $image = Image::make($value);
                        Storage::put($path . $dining['id'] . '/' . $imageName,(string) $image->encode('jpg', 100));

                        // Large Image (1600x1000)
                        $largeImage = Image::make($value)->fit(880, 660)->encode('jpg', 90);
                        Storage::put($path . $dining['id'] . '/' . 'large_' . $imageName, (string) $largeImage);

                        // Medium Image (360x360)
                        $mediumImage = Image::make($value)->fit(480, 360)->encode('jpg', 90);
                        Storage::put($path . $dining['id'] . '/' . 'medium_' . $imageName, (string) $mediumImage);

                        // Thumbnail (100x100)
                        $thumbImage = Image::make($value)->fit(100, 100)->encode('jpg', 90);
                        Storage::put($path . $dining['id'] . '/' . 'thumb_' . $imageName, (string) $thumbImage);

                        $imageupload = New DiningGallery;
                        $imageupload->image_name = $imageName;
                        $imageupload->image_type = $imageType;
                        $imageupload->dining_id = $dining->id;
                        $imageupload->save();

                    }
                }
            }

            // update seo
            if ($dining->save()) {
                $this->updateSeo($request->seo, $dining);
            }

            return redirect('admin/dining')->with('success','Dining Updated Successfully');
        }
        else 
        {
            abort(404);
        }
    }

    public function delete($id)
    {
        $dining  = Dining::find($id);
        $path = 'public/dinings/';
        $seoPath = 'public/dining_seos/';

        if($dining)
        {
            Storage::deleteDirectory($path . $id);

            if ($dining->seo) {
                Storage::deleteDirectory($seoPath . $dining->seo->id);
                $dining->seo->delete();
            }

            $dining->delete();
            return redirect()->back()->with('success','Dining Deleted Successfully');
        }
        return redirect()->back()->with('error', 'Product Id not found');
    }
    public function createSeo($request, Dining $dining)
    {
        $seo = new DiningSeo;
        $seo->meta_title = $request['meta_title'];
        $seo->meta_keywords = $request['meta_keywords'];
        $seo->canonical_url = $request['canonical_url'];
        $seo->meta_description = $request['meta_description'];
        $seo->status = 1;
        $seo->dining_id = $dining->id;

        if ($seo->save()) {
            if (isset($request['og_image']) && !empty($request['og_image'])) {
                $og_image = $request['og_image'];
                $socialImageName = $og_image->getClientOriginalName();
                $socialImageFileSize = $og_image->getSize();
                $socialImageType = $og_image->getClientOriginalExtension();
                $socialImageNameUniqid = md5(microtime()) . '.' . $socialImageType;
                $socialImageName = $socialImageNameUniqid;
                $seo->og_image = $socialImageName;

                $image_quality = 100;
                if (($socialImageFileSize / 1000000) > 1) {
                    $image_quality = 75;
                }

                $path = 'public/dining_seos/';
                $image = Image::make($og_image);

                // store new image
                Storage::put($path . $seo->id . '/' . $socialImageName, (string) $image->encode('jpg', $image_quality));
                $file = $path . $seo->id . '/' . $socialImageName;

                $seo->save();
            }
            return 1;
        }

        return 0;
    }
    public function updateSeo($request, $dining)
    {
        if ($dining->seo) {
            $seo = $dining->seo;
        } else {
            $seo = new DiningSeo;
            $seo->dining_id = $dining->id;
        }

        $seo->meta_title = $request['meta_title'];
        $seo->meta_keywords = $request['meta_keywords'];
        $seo->canonical_url = $request['canonical_url'];
        $seo->meta_description = $request['meta_description'];
        $seo->status = 1;

        if ($seo->save()) {
            if (isset($request['og_image']) && !empty($request['og_image'])) {
                $og_image = $request['og_image'];
                $og_image_name = $og_image->getClientOriginalName();
                $old_og_image_name = $seo->og_image;
                $socialImageFileSize = $og_image->getSize();
                $socialImageType = $og_image->getClientOriginalExtension();
                $og_image_name = md5(microtime()) . '.' . $socialImageType;
                $seo->og_image = $og_image_name;

                $image_quality = 100;
                if (($socialImageFileSize / 1000000) > 1) {
                    $image_quality = 75;
                }

                $path = 'public/dining_seos/';
                $image = Image::make($og_image);

                // store new image
                Storage::put($path . $seo->id . '/' . $og_image_name, (string) $image->encode('jpg', $image_quality));
                // delete old image
                Storage::delete($path . $seo->id . '/' . $old_og_image_name);

                $file = $path . $seo->id . '/' . $og_image_name;
                if (!Storage::exists($file)) {
                    $seo->og_image = "";
                    $seo->save();
                }

                $seo->save();
            }
            return 1;
        }
        return 0;
    }

    Public  function image_delete($id)
    {
        $image = DiningGallery::find($id);

        if (!$image) {
            return redirect()->back()->with('error', 'Image ID not found');
        }

        $path = 'dinings/' . $image->dining_id . '/';

        $imageVariants = [
            $image->image_name,
            'large_' . $image->image_name,
            'medium_' . $image->image_name,
            'thumb_' . $image->image_name,
        ];

        foreach ($imageVariants as $variant) {
            if (Storage::disk('public')->exists($path . $variant)) {
                Storage::disk('public')->delete($path . $variant);
            }
        }
        
        $image->delete();

        return redirect()->back()->with('success', 'Dining Image Deleted Successfully');
    }

    public function dining_image_sortable(Request $request)
    {
        if(!empty($request->photo_id))
        {
            $i = 1;
            foreach($request->photo_id as $photo_id)
            {
                $image = DiningGallery::getSingle($photo_id);
                $image->order_by = $i;
                $image->save();
                $i++;
            }
        }
        $json['success'] = true;
        echo json_encode($json);
    }

    public function updateBlock1Status($id)
    {
        $success = false;
        $message = "";

        $product = Dining::find($id);

        if ($product) {
            if ($product->block_1 == 1) {
                $product->block_1 = 0;
            } else {
                $product->block_1 = 1;
            }

            if ($product->save()) {
                $message = "Dining has been featured.";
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

    public function updateBlock2Status($id)
    {
        $success = false;
        $message = "";

        $product = Dining::find($id);

        if ($product) {
            if ($product->block_2 == 1) {
                $product->block_2 = 0;
            } else {
                $product->block_2 = 1;
            }

            if ($product->save()) {
                $message = "dining has been featured.";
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
