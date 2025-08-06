<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\LatestBlog;
use App\Models\Blog;
use App\Models\EmailSubscriber;
use App\Models\Seo;
use Carbon\Carbon;
use Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
// use Image;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    const blog = 'App\Models\Blog';

    public function list()
    {
        $data['getRecord'] = Blog::where('blogs.is_delete', '=', 0)->where('blogs.status', '=', 1)->orderBy('blogs.title', direction: 'asc')->get();
        return view('admin.blog.list', $data);
    }

    public function add()
    {
        $blogs = Blog::orderBy('id', 'asc')->get();
        return view('admin.blog.add',compact('blogs'));
    }

    // public function insert(Request $request)
    // {
    //     $request->validate([
    //         'title' => 'required',
    //     ]);

    //     $blog = new Blog;
    //     $blog->title = trim($request->title);
    //     $blog->description = trim($request->description);
    //     $blog->short_description = trim($request->short_description);
    //     $blog->status = 1;
    //     $blog->slug = $this->create_slug_title($blog->title);
    //     $blog->save();

    //     if (!empty($request->file('image_name')))
    //     {
    //         $file = $request->file('image_name');
    //         $imageType = $file->getClientOriginalExtension();
    //         $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
    //         $path = 'public/blog/' . $blog->id . '/';

    //         Storage::makeDirectory($path);

    //         // Save image
    //         $image = Image::make($file);
    //         Storage::put($path . $imageName, (string) $image->encode('jpg', 100));

    //         $blog->image_name = $imageName;
    //         $blog->image_type = $imageType;
    //         $blog->save();
    //     }

    //     if ($request->similar_blogs) {
    //         $blog->similar_blogs()->attach($request->similar_blogs);
    //     }

    //     if ($request->seo) {
    //         $this->createSeo($request->seo, $blog);
    //     }
    //     return redirect('admin/blog')->with('success', 'Blog Created Successfully');
    // } 


     
    public function insert(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'image_name' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $blog = new Blog;
        $blog->title = trim($request->title);
        $blog->description = trim($request->description);
        $blog->short_description = trim($request->short_description);
        $blog->status = 1;
        $blog->slug = $this->create_slug_title($blog->title);
        $blog->save();

        if (!empty($request->file('image_name')))
        {
            $file = $request->file('image_name');
            $imageType = $file->getClientOriginalExtension();
            $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
            $path = 'public/blog/' . $blog->id . '/';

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
            $thumbImage = Image::make($file)->fit(200, 100)->encode('jpg', 90);
            Storage::put($path . 'thumb_' . $imageName, (string) $thumbImage);

            // Save image name in database
            $blog->image_name = $imageName;
            $blog->image_type = $imageType;
            $blog->save();
        }

        if ($request->similar_blogs) {
            $blog->similar_blogs()->attach($request->similar_blogs);
        }

        if ($request->seo) {
            $this->createSeo($request->seo, $blog);
        }

        $subscribers = EmailSubscriber::all();

        foreach ($subscribers as $subscriber) {
            Mail::to($subscriber->email)->send(new LatestBlog($blog, $subscriber->name));
        }

        return redirect('admin/blog')->with('success', 'Blog Created Successfully');
    } 

    
    public function edit($id)
    {
        // $data['getRecord'] = Blog::find($id);
        $getRecords = Blog::with(['seo','similar_blogs'])->find($id);
        $data['blogs'] = Blog::orderBy('title', 'ASC')->where('id', '!=', $id)->get();
        $data['header_title'] = 'Edit Blog';
        $data['getRecord'] = $getRecords;
        $data['similar_blog_ids'] = $getRecords->similar_blogs->pluck('id')->toArray();
        return view('admin.blog.edit', $data);
    }

    // public function update($id, Request $request)
    // {
    //     $request->validate([
    //         'title' => 'required',
    //     ]);

    //     $blog = Blog::find($id);

    //     if (!$blog) {
    //         return redirect('admin/blog/list')->with('error', 'Blog not found');
    //     }

    //     $blog->title = trim($request->title);
    //     $blog->description = trim($request->description);
    //     $blog->short_description = trim($request->short_description);
    //     $blog->slug = $this->create_slug_title($blog->title);
    //     $blog->status = 1;
    //     $blog->save();

    //     // image
    //     if ($request->hasFile('image_name')) {
    //         $file = $request->file('image_name');
    //         $imageType = $file->getClientOriginalExtension();
    //         $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
    //         $path = 'public/blog/';
            
    //         if (!Storage::exists($path . $blog->id)) {
    //             Storage::makeDirectory($path . $blog->id);
    //         }

    //         $oldImagePath = $path . $blog->id . '/' . $blog->image_name;
    //         if (!empty($blog->image_name) && Storage::exists($oldImagePath)) {
    //             Storage::delete($oldImagePath);
    //         }

    //         $image = Image::make($file);
    //         Storage::put($path . $blog->id . '/' . $imageName, (string) $image->encode('jpg', 100));

    //         $blog->image_name = $imageName;
    //         $blog->image_type = $imageType;
    //         $blog->save();
    //     }

    //     // save similar trips to the similar_trips table
    //     if ($request->similar_blogs) {
    //         $blog->similar_blogs()->detach();
    //         $blog->similar_blogs()->attach($request->similar_blogs);
    //     }

    //     // update seo
    //     if ($blog->save()) {
    //         $this->updateSeo($request->seo, $blog);
    //     }

    //     return redirect('admin/blog')->with('success', 'Blog Updated Successfully');
    // }

    public function update($id, Request $request)
    {
        $blog = Blog::find($id);

        if (!$blog) {
            return redirect('admin/blog/list')->with('error', 'Blog not found');
        }

        $blog->title = trim($request->title);
        $blog->description = trim($request->description);
        $blog->short_description = trim($request->short_description);
        $blog->slug = $this->create_slug_title($blog->title);
        $blog->status = 1;
        $blog->save();

        // image
        if ($request->hasFile('image_name')) {
            $path = 'public/blog/' . $blog->id . '/';
    
            Storage::delete([
                $path . $blog->image_name, // Original
                $path . 'large_' . $blog->image_name, // Large
                $path . 'medium_' . $blog->image_name, // Medium
                $path . 'thumb_' . $blog->image_name // Thumbnail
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
    
            $thumbImage = Image::make($file)->fit(200, 100)->encode('jpg', 90);
            Storage::put($path . 'thumb_' . $imageName, (string) $thumbImage);
    
            $blog->image_name = $imageName;
        }

        // save similar trips to the similar_trips table
        if ($request->similar_blogs) {
            $blog->similar_blogs()->detach();
            $blog->similar_blogs()->attach($request->similar_blogs);
        }

        // update seo
        if ($blog->save()) {
            $this->updateSeo($request->seo, $blog);
        }

        return redirect('admin/blog')->with('success', 'Blog Updated Successfully');
    }

    public function delete($id)
    {
        $blog = Blog::with('seo')->find($id);
        $path = 'public/blog/';
        $seoPath = 'public/seo/';

        if ($blog) {
            Storage::deleteDirectory($path . $id);
            
            if ($blog->seo) {
                Storage::deleteDirectory($seoPath . $blog->seo->id);
                $blog->seo->delete();
            }
            
            $blog->is_delete = 1;
            $blog->save();

            $blog->delete();

            return redirect()->back()->with('success', 'Blog Deleted Successfully');
        }

        return redirect()->back()->with('error', 'Blog ID not found');
    }


    public function createSeo($request,Blog $blog)
    {
        $seo = new Seo;
        $seo->meta_title = $request['meta_title'];
        $seo->meta_keywords = $request['meta_keywords'];
        $seo->canonical_url = $request['canonical_url'];
        $seo->meta_description = $request['meta_description'];
        $seo->status = 1;
        $seo->seoable_id = $blog->id;
        $seo->seoable_type = 'Blog';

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

    public function updateSeo($request, $blog)
    {
        if ($blog->seo) {
            $seo = $blog->seo;
        } else {
            $seo = new Seo;
            $seo->seoable_id = $blog->id;
            $seo->seoable_type = 'Blog';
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
