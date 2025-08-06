<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Seo;
use Illuminate\Http\Request;
// use Image;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    public function list()
    {
        $data['getRecord'] = Page::orderBy('pages.id', 'desc')->where('pages.is_delete', '=', 0)->where('pages.status', '=', 1)->get();
        return view('admin.page.list', $data);
    }

    public function add()
    {
        return view('admin.page.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);
        
        $page  = new Page;
        $page->title = trim($request->title);
        $page->name = $page->title;
        $page->description = trim($request->description);
        $page->slug = $this->create_slug_title($page->title);
        $page->status = 1;
        $page->save();

        if (!empty($request->file('image_name')))
         {
             $file = $request->file('image_name');
             $imageType = $file->getClientOriginalExtension();
             $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
             $path = 'public/page/' . $page->id . '/';
 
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

             $page->image_name = $imageName;
             $page->image_type = $imageType;
             $page->save();
        }
 
            // Handle SEO
        if ($request->seo) {
            // dd($request->seo);
            $this->createSeo($request->seo, $page);
        }

        return redirect('admin/pages')->with('success','Page Create Successfully');

    }

    public function edit($id)
    {
        $data['getRecord'] = Page::with('seo')->find($id);
        return view('admin.page.edit', $data);
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);
        
        $page  = Page::find($id);
        $page->title = trim($request->title);
        $page->name = $page->title;
        $page->description = trim($request->description);
        $page->slug = $this->create_slug_title($page->title);
        $page->status = 1;
        $page->save();

        // image
        if ($request->hasFile('image_name')) {
            $file = $request->file('image_name');
            $imageType = $file->getClientOriginalExtension();
            $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
            
            $path = 'public/page/' . $page->id . '/';
            Storage::delete([
                $path . $page->image_name, // Original
                $path . 'large_' . $page->image_name, // Large
                $path . 'medium_' . $page->image_name, // Medium
                $path . 'thumb_' . $page->image_name // Thumbnail
            ]);

            $path = 'public/page/';

            $image = Image::make($file);
            Storage::put($path . $page->id . '/' . $imageName, (string) $image->encode('jpg', 100));

            // Large Image (1600x1000)
            $largeImage = Image::make($file)->fit(600, 400)->encode('jpg', 90);
            Storage::put($path . $page->id . '/' . 'large_' . $imageName, (string) $largeImage);

            // Medium Image (360x360)
            $mediumImage = Image::make($file)->fit(480, 360)->encode('jpg', 90);
            Storage::put($path . $page->id .  '/' . 'medium_' . $imageName, (string) $mediumImage);

            // Thumbnail (100x100)
            $thumbImage = Image::make($file)->fit(200, 100)->encode('jpg', 90);
            Storage::put($path . $page->id . '/' . 'thumb_' . $imageName, (string) $thumbImage);
    

            $page->image_name = $imageName;
            $page->image_type = $imageType;
            $page->save();
        }

        // update seo
        if ($page->save()) {
            $this->updateSeo($request->seo, $page);
        }

        return redirect('admin/pages')->with('success','Page charges Updated Successfully');
    }

    public function delete($id)
    {
        $page  = Page::with('seo')->find($id);
        $path = 'public/page/';
        $seoPath = 'public/seos/';

        if ($page) {
            Storage::deleteDirectory($path . $id);
            
            if ($page->seo) {
                Storage::deleteDirectory($seoPath . $page->seo->id);
                $page->seo->delete();
            }
            
            $page->is_delete = 1;
            $page->save();

            $page->delete();

            return redirect()->back()->with('success', 'Page Deleted Successfully');
        }
        return redirect()->back()->with('error', 'Page Id not found');
    }

    public function createSeo($request,Page $page)
    {
        $seo = new Seo;
        $seo->meta_title = $request['meta_title'];
        $seo->meta_keywords = $request['meta_keywords'];
        $seo->canonical_url = $request['canonical_url'];
        $seo->meta_description = $request['meta_description'];
        $seo->status = 1;
        $seo->seoable_id = $page->id;
        $seo->seoable_type = 'Page';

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

    public function updateSeo($request, $page)
    {
        if ($page->seo) {
            $seo = $page->seo;
        } else {
            $seo = new Seo;
            $seo->seoable_id = $page->id;
            $seo->seoable_type = 'Page';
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
