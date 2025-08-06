<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Hash;
Use App\Models\User;

class AdminController extends Controller
{
    public function list()
    {
        $data['getRecord'] = User::where('is_admin', '=',1)->where('is_delete', '=',0)->orderBy('id', 'desc')->get();
        return view('admin.admin.list', $data);
    }

    public function add()
    {
        return view('admin.admin.add');
    }

    public function insert(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users',
        ]);

        $user = New User;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->status = 1;
        $user->is_admin = 1;
        $user->save();

        return redirect('admin/admin')->with('success','Admin Created Successfully');
    }

    public function edit($id)
    {
        $data['getRecord'] = User::find($id);
        return view('admin.admin.edit', $data);
    }

    public function update($id, Request $request)
    {

        $request->validate([
            'email' => 'required|email|unique:users,email,'.$id,
        ]);

        $user = User::find($id);
        $user->name = $request->name;
        $user->email = $request->email;

        if(!empty($request->password))
        {
            $user->password = Hash::make($request->password);
        }

        $user->status = 1;
        $user->is_admin = 1;
        $user->save();

        return redirect('admin/admin')->with('success','Admin Updated Successfully');
    }

    public function delete($id)
    {
        $user = User::find($id);
        if($user)
        {
            $user->is_delete = 1;
            $user->save();
            $user->delete();
            return redirect()->back()->with('success','Record Deleted Successfully');
        }
        return redirect()->back()->with('error', 'User not found');
    }

    public function update_admin()
    {
        $data['getRecord'] = User::where('is_admin', '=',1)->where('status', '=',1)->find(1);;
        return view('admin.admin.index', $data);
    }

    public function update_admin_store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'name' => 'required',
        ]);

        $user = User::where('is_admin', '=',1)->where('status', '=',1)->find(1);;
        $user->name = $request->name;
        $user->email = $request->email;

        if(Hash::check($request->old_password, $user->password))
        {
            if($request->password == $request->cpassword)
            {
                $user->password = Hash::make($request->password);
                $user->status = 1;
                $user->is_admin = 1;
                $user->save();
                return redirect('admin/update-admin')->with('success',"Password successfully updated");
            }
            else
            {
                return redirect('admin/update-admin')->with('error',"New Password and confirm Password are not match");
            }
        }
        else
        {
            return redirect('admin/update-admin')->with('success','Old Pasword is not Matching!');
        }
    
    }
    
}
