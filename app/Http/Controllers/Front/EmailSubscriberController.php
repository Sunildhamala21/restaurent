<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\EmailSubscriber;
use Illuminate\Http\Request;

class EmailSubscriberController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|unique:email_subscribers,email'
        ], [
            'email.unique' => 'You are already subscribed.'
        ]);

        $subscriber = new EmailSubscriber;
        $subscriber->name = trim($request->name);
        $subscriber->email = trim($request->email);
        $subscriber->status = 1;

        $subscriber->save();

        return back()->with('success', 'You have been subscribed.');
    }
}
