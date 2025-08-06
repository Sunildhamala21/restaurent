<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;

class GalleryCategoryController extends Controller
{
    public function list()
    {

        $data['getRecord'] = GalleryCategory::with('galleries')->orderBy('gallery_categories.id', 'desc')->where('gallery_categories.status', '=', 1)->get();
        return view('admin.gallery_cat.list', $data);
    }

    public function add()
    {
        return view('admin.gallery_cat.add');
    }

    public function insert(Request $request)
    {

        $request->validate([
			'name' => 'required|unique:gallery_categories,name',
		], [
			'name.unique' => 'The name has already been taken.'
		]);

        $category  = new GalleryCategory;
        $category->name = trim($request->name);
        $category->status = 1;
        $category->save();

        return redirect('admin/gallery-categories')->with('success','Gallery Category Created Successfully');

    }

    public function delete($id)
    {
        $category  = GalleryCategory::find($id);

        if ($category) {
            $category->save();
            $category->delete();
            return redirect()->back()->with('success', 'Gallery Category Deleted Successfully');
        }

        return redirect()->back()->with('error', 'Gallery Category ID not found');
   }
}
