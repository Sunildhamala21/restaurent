<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Http\Request;
use Image;
use Illuminate\Support\Facades\Storage;
class FaqController extends Controller
{

    public function list()
    {
        $data['getRecord'] = Faq::with('category')->orderBy('faqs.id', 'desc')->where('faqs.status', '=', 1)->get();
        $data['categories'] = FaqCategory::where('status','=',1)->orderBy('name')->get();
        return view('admin.faqs.list', $data);
    }

    public function add()
    {
        $data['categories'] = FaqCategory::where('status','=',1)->orderBy('name')->get();
        return view('admin.faqs.add', $data);
    }

    public function insert(Request $request)
    {

        $request->validate([
            'title' => 'required|max:255',
        ]);

        $faq = new Faq;
        $faq->title = trim($request->title);
        $faq->status = 1;
        $faq->content = trim($request->content);
        $faq->faq_category_id = trim($request->faq_category_id);
        $faq->save();

        return redirect('admin/faqs')->with('success', 'Faqs Created Successfully');
    }

    public function edit($id)
    {
        $faq = Faq::find($id);
    
        if(!empty($faq)) {
            $data['faq'] = $faq;
            $data['categories'] = FaqCategory::where('status','=',1)->orderBy('name')->get();
            return view('admin.faqs.edit', $data);
        }
        return redirect()->back()->with('error', 'Faqs not found.');
    }
    

    public function update(Request $request,$id)
    {
        $faq = Faq::find($id);

        if(!empty($faq))
        {
          
            $faq->title = trim($request->title);
            $faq->status = 1;
            $faq->content = trim($request->content);
            $faq->faq_category_id = trim($request->faq_category_id);
            $faq->save();

            return redirect('admin/faqs')->with('success','Faqs Updated Successfully');
        }
        else 
        {
            abort(404);
        }
    }

    public function delete($id)
    {
        $faq  = Faq::find($id);

        if($faq)
        {
            $faq->delete();
            return redirect()->back()->with('success','Faqs Deleted Successfully');
        }
        return redirect()->back()->with('error', 'Faqs Id not found');
    }

    public function updateCategory(Request $request, $id)
    {
        $success = false;
        $message = "";

        $faq = Faq::find($id);
        $faq->faq_category_id = $request->faq_category_id;
        if ($faq->save()) {
            $success = true;
            $message = "Category updated successfully.";
        }

        return response()->json([
            'data' => (object) [],
            'success' => $success,
            'message' => $message
        ]);
    }
}
