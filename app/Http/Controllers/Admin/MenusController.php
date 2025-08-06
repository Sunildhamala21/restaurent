<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menucategory;
use App\Models\Menuitems;
use Illuminate\Http\Request;
use App\Models\Seo;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class MenusController extends Controller
{
    public function list()
    {
        $data['getRecord'] = Menuitems::with('category')->orderBy('menuitems.id', 'desc')->where('menuitems.status', '=', 1)->get();
        $data['categories'] = Menucategory::where('status','=',1)->orderBy('name')->get();
        return view('admin.menus.list', $data);
    }

    public function add()
    {
        $data['categories'] = Menucategory::where('status','=',1)->orderBy('name')->get();
        return view('admin.menus.add',$data);
    }

    public function insert(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'image_name' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $menu = new Menuitems;
        $menu->name = trim($request->name);
        $menu->short_description = trim($request->short_description);
        $menu->description = trim($request->description);
        $menu->quantity = trim($request->quantity);
        $menu->price = trim($request->price);
        $menu->offer_price = trim($request->offer_price);
        $menu->menu_category_id = trim($request->menu_category_id);
        $menu->status = 1;
        $menu->slug = $this->create_slug_title($menu->name);
        $menu->save();

        if (!empty($request->file('image_name')))
        {
            $file = $request->file('image_name');
            $imageType = $file->getClientOriginalExtension();
            $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
            $path = 'public/menus/' . $menu->id . '/';

            Storage::makeDirectory($path);

            // Save image
            $image = Image::make($file);
            // Save original image
            Storage::put($path . $imageName, (string) $image->encode('jpg', 100));

            // Large Image (800x400)
            $largeImage = Image::make($file)->fit(1600, 1000)->encode('jpg', 90);
            Storage::put($path . 'large_' . $imageName, (string) $largeImage);

            // Medium Image (600x300)
            $mediumImage = Image::make($file)->fit(480, 360)->encode('jpg', 90);
            Storage::put($path . 'medium_' . $imageName, (string) $mediumImage);

            // Thumbnail (200x100)
            $thumbImage = Image::make($file)->fit(100, 100)->encode('jpg', 90);
            Storage::put($path . 'thumb_' . $imageName, (string) $thumbImage);

            // Save image name in database
            $menu->image_name = $imageName;
            $menu->save();
        }

        if ($request->seo) {
            $this->createSeo($request->seo, $menu);
        }
        return redirect('admin/menus')->with('success', 'Menu Created Successfully');
    } 

    
    public function edit($id)
    {
        $getRecord = Menuitems::with(['seo'])->find($id);
        if(!empty($getRecord)) {
            $data['getRecord'] = $getRecord;
            $data['categories'] = Menucategory::where('status','=',1)->orderBy('name')->get();
            return view('admin.menus.edit', $data);
        }
        return redirect()->back()->with('error', 'Menu not found.');
    }

    public function update($id, Request $request)
    {
        $menu = Menuitems::find($id);

        if (!$menu) {
            return redirect('admin/menus')->with('error', 'Menu not found');
        }
        $menu->name = trim($request->name);
        $menu->short_description = trim($request->short_description);
        $menu->description = trim($request->description);
        $menu->quantity = trim($request->quantity);
        $menu->price = trim($request->price);
        $menu->offer_price = trim($request->offer_price);
        $menu->menu_category_id = trim($request->menu_category_id);
        $menu->status = 1;
        $menu->slug = $this->create_slug_title($menu->name);
        $menu->save();

        // image
        if ($request->hasFile('image_name')) {
            $path = 'public/menus/' . $menu->id . '/';
    
            Storage::delete([
                $path . $menu->image_name, // Original
                $path . 'large_' . $menu->image_name, // Large
                $path . 'medium_' . $menu->image_name, // Medium
                $path . 'thumb_' . $menu->image_name // Thumbnail
            ]);
    
            $file = $request->file('image_name');
            $imageType = $file->getClientOriginalExtension();
            $imageBaseName = md5($file->getClientOriginalName() . microtime());
            $imageName = $imageBaseName . '.' . $imageType; // Original image name
    
            Storage::makeDirectory($path);
    
            Storage::put($path . $imageName, file_get_contents($file));
    
            $largeImage = Image::make($file)->fit(1600, 1000)->encode('jpg', 90);
            Storage::put($path . 'large_' . $imageName, (string) $largeImage);
    
            $mediumImage = Image::make($file)->fit(480, 360)->encode('jpg', 90);
            Storage::put($path . 'medium_' . $imageName, (string) $mediumImage);
    
            $thumbImage = Image::make($file)->fit(100, 100)->encode('jpg', 90);
            Storage::put($path . 'thumb_' . $imageName, (string) $thumbImage);
    
            $menu->image_name = $imageName;
        }

        // update seo
        if ($menu->save()) {
            $this->updateSeo($request->seo, $menu);
        }

        return redirect('admin/menus')->with('success', 'Menu Updated Successfully');
    }

    public function delete($id)
    {
        $menu = Menuitems::with('seo')->find($id);
        $path = 'public/menus/';
        $seoPath = 'public/seo/';

        if ($menu) {
            Storage::deleteDirectory($path . $id);
            
            if ($menu->seo) {
                Storage::deleteDirectory($seoPath . $menu->seo->id);
                $menu->seo->delete();
            }
            
            $menu->save();

            $menu->delete();

            return redirect()->back()->with('success', 'Menu Deleted Successfully');
        }

        return redirect()->back()->with('error', 'Menu ID not found');
    }

    public function createSeo($request,Menuitems $menu)
    {
        $seo = new Seo;
        $seo->meta_title = $request['meta_title'];
        $seo->meta_keywords = $request['meta_keywords'];
        $seo->canonical_url = $request['canonical_url'];
        $seo->meta_description = $request['meta_description'];
        $seo->status = 1;
        $seo->seoable_id = $menu->id;
        $seo->seoable_type = 'Menuitems';

        if ($seo->save()) {
            if (isset($request['social_image']) && !empty($request['social_image'])) {
                $social_image = $request['social_image'];
                $socialImageName = $social_image->getClientOriginalName();
                $socialImageFileSize = $social_image->getSize();
                $socialImageType = $social_image->getClientOriginalExtension();
                $socialImageNameUniqid = md5(microtime()) . '.' . $socialImageType;
                $socialImageName = $socialImageNameUniqid;
                $seo->social_image = $socialImageName;

                $image_quality = 100;
                if (($socialImageFileSize / 1000000) > 1) {
                    $image_quality = 75;
                }

                $path = 'public/seos/';
                $image = Image::make($social_image);

                // store new image
                Storage::put($path . $seo->id . '/' . $socialImageName, (string) $image->encode('jpg', $image_quality));
                $file = $path . $seo->id . '/' . $socialImageName;

                $seo->save();
            }
            return 1;
        }

        return 0;
    }

    public function updateSeo($request, $menu)
    {
        if ($menu->seo) {
            $seo = $menu->seo;
        } else {
            $seo = new Seo;
            $seo->seoable_id = $menu->id;
            $seo->seoable_type = 'Menuitems';
        }

        $seo->meta_title = $request['meta_title'];
        $seo->meta_keywords = $request['meta_keywords'];
        $seo->canonical_url = $request['canonical_url'];
        $seo->meta_description = $request['meta_description'];
        $seo->status = 1;

        if ($seo->save()) {
            if (isset($request['social_image']) && !empty($request['social_image'])) {
                $social_image = $request['social_image'];
                $social_image_name = $social_image->getClientOriginalName();
                $old_social_image_name = $seo->social_image;
                $socialImageFileSize = $social_image->getSize();
                $socialImageType = $social_image->getClientOriginalExtension();
                $social_image_name = md5(microtime()) . '.' . $socialImageType;
                $seo->social_image = $social_image_name;

                $image_quality = 100;
                if (($socialImageFileSize / 1000000) > 1) {
                    $image_quality = 75;
                }

                $path = 'public/seos/';
                $image = Image::make($social_image);

                // store new image
                Storage::put($path . $seo->id . '/' . $social_image_name, (string) $image->encode('jpg', $image_quality));
                // delete old image
                Storage::delete($path . $seo->id . '/' . $old_social_image_name);

                $file = $path . $seo->id . '/' . $social_image_name;
                if (!Storage::exists($file)) {
                    $seo->social_image = "";
                    $seo->save();
                }

                $seo->save();
            }
            return 1;
        }
        return 0;
    }

    public function updateCategory(Request $request, $id)
    {
        $success = false;
        $message = "";

        $menu = Menuitems::find($id);
        $menu->menu_category_id = $request->menu_category_id;
        if ($menu->save()) {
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

        $menu = Menuitems::find($id);

        if ($menu) {
            if ($menu->block_1 == 1) {
                $menu->block_1 = 0;
            } else {
                $menu->block_1 = 1;
            }

            if ($menu->save()) {
                $message = "Menu has been featured.";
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
