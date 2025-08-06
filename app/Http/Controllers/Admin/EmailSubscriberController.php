<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmailSubscriber;
use App\Exports\SubscriberExport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelFormat; // Use alias to avoid conflicts
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;

class EmailSubscriberController extends Controller
{
    public function list()
    {

        $data['getRecord'] = EmailSubscriber::orderBy('email_subscribers.id', 'desc')->where('email_subscribers.status', '=', 1)->get();
        return view('admin.emailSubscribers.list', $data);
    }


    public function delete($id)
    {
        $subscribers  = EmailSubscriber::find($id);

        if ($subscribers) {
            $subscribers->save();
            $subscribers->delete();
            return redirect()->back()->with('success', 'Subscriber Deleted Successfully');
        }

        return redirect()->back()->with('error', 'Subscriber ID not found');
    }

    public function exportToExcel()
    {
        if (EmailSubscriber::count() == 0) {
            return redirect()->back()->with('error', 'No subscribers found.');
        }
    
        return Excel::download(new SubscriberExport, 'subscribers.xlsx');
    }
    
}
