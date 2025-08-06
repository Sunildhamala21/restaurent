<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
// use Image;
use Intervention\Image\Facades\Image;

class DescriptionImageController extends Controller
{
    public function saveDescImage(Request $request)
    {
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $imageType = $file->getClientOriginalExtension();
            $imageName = md5($file->getClientOriginalName() . microtime()) . '.' . $imageType;
            $path = 'public/description-images/';

            Storage::makeDirectory($path);

            $image = Image::make($file);
            Storage::put($path . $imageName, (string) $image->encode('jpg', 100));

            return response()->json([
                'data' => asset('storage/description-images/' . $imageName), // Public URL
                'status' => 1,
                'message' => 'Image saved successfully.'
            ]);
        }

        return response()->json([
            'status' => 0,
            'message' => 'No image uploaded.'
        ]);
    }

    public function deleteDescImage(Request $request)
    {
        // $image_name = array_slice(explode('/', $request->src), -1)[0];
        // Storage::delete('/public/description-images/' . $image_name);
        // return response()->json([
        //     'status' => 1,
        //     'message' => 'image deleted.'
        // ]);

        $image_name = array_slice(explode('/', $request->src), -1)[0];

        if (Storage::exists('public/description-images/' . $image_name)) {
            Storage::delete('public/description-images/' . $image_name);
            return response()->json([
                'status' => 1,
                'message' => 'Image deleted successfully.'
            ]);
        }

        return response()->json([
            'status' => 0,
            'message' => 'Image not found.'
        ]);
    }
}
