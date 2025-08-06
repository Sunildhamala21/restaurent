<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menucategory;
use Illuminate\Http\Request;
use App\Models\Seo;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class MenuCategoryController extends Controller
{
    public function list()
    {
        $data['getRecord'] = Menucategory::with('menus')->orderBy('menu_categories.id', 'desc')->where('menu_categories.status', '=', 1)->get();
        return view('admin.menu_category.list', $data);
    }

    public function add()
    {
        return view('admin.menu_category.add');
    }

    public function insert(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'image_name' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $category = new Menucategory;
        $category->name = trim($request->name);
        $category->description = trim($request->description);
        $category->short_description = trim($request->short_description);
        $category->status = 1;
        $category->slug = $this->create_slug_title($category->name);
        $category->save();

        if (!empty($request->file('image_name')))
        {
            $file = $request->file('image_name');
            $imageType = $file->getClientOriginalExtension();
            $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
            $path = 'public/menu-categories/' . $category->id . '/';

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
            $category->image_name = $imageName;
            $category->save();
        }

        if ($request->seo) {
            $this->createSeo($request->seo, $category);
        }
        return redirect('admin/menu-categories')->with('success', 'Menu Category Created Successfully');
    } 

    
    public function edit($id)
    {
        $data['getRecord'] = Menucategory::with(['seo'])->find($id);
        return view('admin.menu_category.edit', $data);
    }

    public function update($id, Request $request)
    {
        $category = Menucategory::find($id);

        if (!$category) {
            return redirect('admin/menu-categories')->with('error', 'Menu Category not found');
        }

        $category->name = trim($request->name);
        $category->description = trim($request->description);
        $category->short_description = trim($request->short_description);
        $category->slug = $this->create_slug_title($category->name);
        $category->status = 1;
        $category->save();

        // image
        if ($request->hasFile('image_name')) {
            $path = 'public/menu-categories/' . $category->id . '/';
    
            Storage::delete([
                $path . $category->image_name, // Original
                $path . 'large_' . $category->image_name, // Large
                $path . 'medium_' . $category->image_name, // Medium
                $path . 'thumb_' . $category->image_name // Thumbnail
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
    
            $category->image_name = $imageName;
        }

      

        // update seo
        if ($category->save()) {
            $this->updateSeo($request->seo, $category);
        }

        return redirect('admin/menu-categories')->with('success', 'Menu Category Updated Successfully');
    }

    public function delete($id)
    {
        $category = Menucategory::with('seo')->find($id);
        $path = 'public/menu-categories/';
        $seoPath = 'public/seo/';

        if ($category) {
            Storage::deleteDirectory($path . $id);
            
            if ($category->seo) {
                Storage::deleteDirectory($seoPath . $category->seo->id);
                $category->seo->delete();
            }
            
            $category->save();

            $category->delete();

            return redirect()->back()->with('success', 'Menu Category Deleted Successfully');
        }

        return redirect()->back()->with('error', 'Menu Category ID not found');
    }

    public function createSeo($request,Menucategory $category)
    {
        $seo = new Seo;
        $seo->meta_title = $request['meta_title'];
        $seo->meta_keywords = $request['meta_keywords'];
        $seo->canonical_url = $request['canonical_url'];
        $seo->meta_description = $request['meta_description'];
        $seo->status = 1;
        $seo->seoable_id = $category->id;
        $seo->seoable_type = 'Menucategory';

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

    public function updateSeo($request, $category)
    {
        if ($category->seo) {
            $seo = $category->seo;
        } else {
            $seo = new Seo;
            $seo->seoable_id = $category->id;
            $seo->seoable_type = 'Menucategory';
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
}
