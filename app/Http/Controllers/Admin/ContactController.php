<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactUs;
use App\Models\Notifications;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function contactus(Request $request)
    {
        if(!empty($request->noti_id))
        {
            Notifications::updateReadNotification($request->noti_id);
        }
        $data['getRecord'] = ContactUs::getRecord();
        return view('admin.contact.list', $data);
    }

    public function delete_contact($id)
    {
        ContactUs::where('id','=',$id)->delete();
        return redirect()->back()->with('success','Contact Deleted Successfully');
    }

}
