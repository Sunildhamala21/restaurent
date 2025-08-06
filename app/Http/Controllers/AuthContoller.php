<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Auth;
use Hash;
use Mail;
use App\Mail\RegisterMail;
use App\Mail\ForgotPasswordMail;
use Str;

class AuthContoller extends Controller
{
    public function login_admin()
    {

        if(!empty(Auth::check()) && Auth::user()->is_admin == 1)
        {
            return redirect('admin/dashboard');
        }
        return view('admin.auth.login');
    }

    public function auth_login_admin(Request $request)
    {

        $remember = !empty($request->remember) ? true : false;
        if(Auth::attempt(['email' => $request->email,'password' => $request->password, 'is_admin' => 1, 'status' => 1, 'is_delete' => 0], $remember))
        {
            return redirect('admin/dashboard');
        } 
        else
        {
            return redirect()->back()->with('error', 'Please enter correct email and password');
        }
    }

    public function logout_admin()
    {
        Auth::logout();
        return redirect(url(''));
    }
    

    public function auth_login(Request $request)
    {
        $remember = !empty($request->is_remember) ? true : false;
        if(Auth::attempt(['email' => $request->email,'password' => $request->password, 'status' => 1, 'is_delete' => 0], $remember))
        {
            if(!empty(Auth::user()->email_verified_at))
            {
                $json['status'] = true;
                $json['message'] = "Successfully Login";
            }
            else
            {
                $save = User::find(Auth::user()->id);

                try{
                    Mail::to($save->email)->send(new RegisterMail($save));
                } catch(\Exception $e){

                }

                Auth::logout();

                $json['status'] = false;
                $json['message'] = "Your account email not verified. Please check your email inbox and verified";
            }
        } 
        else
        {
            $json['status'] = false;
            $json['message'] = "Please enter correct email and password";
        }
        echo json_encode($json);

    }

    public function auth_register(Request $request)
    {
        $checkemail = User::checkEmail($request->email);
        if(empty($checkemail))
        {
            $save = new User;
            $save->name = trim($request->name);
            $save->email = trim($request->email);
            $save->password = Hash::make($request->password);
            $save->save();

            try{
                Mail::to($save->email)->send(new RegisterMail($save));
            } catch(\Exception $e){

            }
            $json['status'] = true;
            $json['message'] = "Your account successfully created. Please verify your email address";
        }
        else 
        {
            $json['status'] = false;
            $json['message'] = "This email already register please choose another email";
        }
        echo json_encode($json);
    }

    public function activate_email($id)
    {
        $id = base64_decode($id);
        $user = User::find($id);
        $user->email_verified_at = date('Y-m-d H:i:s');
        $user->status = 1;
        $user->save();

        return redirect(url(''))->with('success',"Email Successfully Verified");
    }

    public function forgot_password(Request $request)
    {
        $data['meta_title'] = 'Forgot Password';
        $data['meta_keywords'] = 'Forgot Password';
        $data['meta_description'] = 'Forgot Password';
        $data['canonical_url'] = 'http://';
        return view('auth.forgot_password', $data);
    }

    public function auth_forgot_password(Request $request)
    {
        $user = User::where('email', '=', $request->email)->first();
        if(!empty($user))
        {
            $user->remember_token = Str::random(30);
            $user->save;

            try{
                Mail::to($user->email)->send(new ForgotPasswordMail($user));
            } catch (\Exception $e){

            }
            return redirect()->back()->with('success', "Please check your email inbox and reset your password.");

        }
        else
        {
            return redirect()->back()->with('error', "Email not found in the system.");
        }
    }

    public function reset($token)
    {
        $user = User::where('remember_token', '=', $token)->first();
        if(!empty($user))
        {
            $data['user'] = $user;
            $data['meta_title'] = 'Reset Password';
            $data['meta_keywords'] = 'Reset Password';
            $data['meta_description'] = 'Reset Password';
            return view('auth.reset', $data);
        }
        else
        {
            abort(404);
        }
    }

    public function auth_reset($token, Request $request)
    {
        if($request->password == $request->cpassword)
        {
            $user = User::where('remember_token', '=', $token)->first();
            $user->password = Hash::make($request->password);
            $user->remember_token = Str::random(30);
            $user->email_verified_at = date('Y-m-d H:i:s');
            $user->save();

            return redirect(url('/'))->with('success', "Password Successfully Reset");
        }
        else{
            return redirect()->back()->with('error', "Password and Confirm Password does not match");
        }
    }

}
