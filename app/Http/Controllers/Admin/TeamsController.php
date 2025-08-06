<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teams;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
// use Image;
use Intervention\Image\Facades\Image;

class TeamsController extends Controller
{
    public function list()
    {
        $data['getRecord'] = Teams::orderBy('teams.id', 'desc')->get();
        return view('admin.team.list', $data);
    }

    public function add()
    {
        return view('admin.team.add');
    }

    public function insert(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $team  = new Teams;
        $team->name = trim($request->name);
        $team->description = trim($request->description);
        $team->position = trim($request->position);
        $team->type = trim($request->type);
        $team->status = 1;
        $team->sort_order = 0;
        $team->slug = $this->create_slug_title($team->name);
        $team->save();

        if (!empty($request->file('image_name')))
         {
             $file = $request->file('image_name');
             $imageType = $file->getClientOriginalExtension();
             $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
             $path = 'public/teams/' . $team->id . '/';
 
             Storage::makeDirectory($path);
 
             // Save image
             $image = Image::make($file);
             Storage::put($path . $imageName, (string) $image->encode('jpg', 100));
 
             // Large Image (800x400)
            $largeImage = Image::make($file)->fit(1600, 1000)->encode('jpg', 90);
            Storage::put($path . 'large_' . $imageName, (string) $largeImage);

            // Medium Image (600x300)
            $mediumImage = Image::make($file)->fit(480, 480)->encode('jpg', 90);
            Storage::put($path . 'medium_' . $imageName, (string) $mediumImage);

            // Thumbnail (200x100)
            $thumbImage = Image::make($file)->fit(100, 100)->encode('jpg', 90);
            Storage::put($path . 'thumb_' . $imageName, (string) $thumbImage);

            
             $team->image_name = $imageName;
             $team->image_type = $imageType;
             $team->save();
        }

        return redirect('admin/teams')->with('success','Team Created Successfully');

    }

    public function edit($id)
    {
        $data['getRecord'] = Teams::find($id);
        return view('admin.team.edit', $data);
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $team  = Teams::find($id);
        $team->name = trim($request->name);
        $team->description = trim($request->description);
        $team->position = trim($request->position);
        $team->type = trim($request->type);
        $team->status = 1;
        $team->sort_order = 0;
        $team->slug = $this->create_slug_title($team->name);
        $team->save();

        // image
        if ($request->hasFile('image_name')) {
            $file = $request->file('image_name');
            $imageType = $file->getClientOriginalExtension();
            $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
            
            $path = 'public/teams/' . $team->id . '/';
    
            Storage::delete([
                $path . $team->image_name, // Original
                $path . 'large_' . $team->image_name, // Large
                $path . 'medium_' . $team->image_name, // Medium
                $path . 'thumb_' . $team->image_name // Thumbnail
            ]);

            $path = 'public/teams/';

            $image = Image::make($file);
            Storage::put($path . $team->id . '/' . $imageName, (string) $image->encode('jpg', 100));

            $largeImage = Image::make($file)->fit(1600, 1000)->encode('jpg', 90);
            Storage::put($path . $team->id . '/' . 'large_' . $imageName, (string) $largeImage);
    
            $mediumImage = Image::make($file)->fit(420, 420)->encode('jpg', 90);
            Storage::put($path . $team->id . '/' . 'medium_' . $imageName, (string) $mediumImage);
    
            $thumbImage = Image::make($file)->fit(100, 100)->encode('jpg', 90);
            Storage::put($path . $team->id . '/' . 'thumb_' . $imageName, (string) $thumbImage);
    

            $team->image_name = $imageName;
            $team->image_type = $imageType;
            $team->save();
        }
  

        return redirect('admin/teams')->with('success','Team Updated Successfully');

    }

    public function delete($id)
    {
        $team  = Teams::find($id);
        $path = 'public/teams/';

        if ($team) {
            Storage::deleteDirectory($path . $id);
            $team->save();

            $team->delete();

            return redirect()->back()->with('success', 'Team Deleted Successfully');
        }

        return redirect()->back()->with('error', 'Team ID not found');
   }
}