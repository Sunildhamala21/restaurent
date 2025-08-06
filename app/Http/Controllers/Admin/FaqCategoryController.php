<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FaqCategory;
use Illuminate\Http\Request;

class FaqCategoryController extends Controller
{
    public function list()
    {

        $data['getRecord'] = FaqCategory::all();
        return view('admin.faq_categories.list', $data);
    }

    public function insert(Request $request)
    {

        $request->validate([
			'name' => 'required|unique:faq_categories,name',
		], [
			'name.unique' => 'The name has already been taken.'
		]);

        $category  = new FaqCategory;
        $category->name = trim($request->name);
        $category->status = 1;
        $category->save();

        return redirect('admin/faq-categories')->with('success','Faq Category Created Successfully');

    }

    public function delete($id)
    {
        $category  = FaqCategory::find($id);

        if ($category) {
            $category->save();
            $category->delete();
            return redirect()->back()->with('success', 'Faq Category Deleted Successfully');
        }

        return redirect()->back()->with('error', 'Faq Category ID not found');
   }
}
