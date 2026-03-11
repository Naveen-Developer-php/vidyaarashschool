<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Mail\Emailmanager;
use Illuminate\Support\Facades\Hash;
use Mail;

class AuthenticateController extends Controller
{
    public function admin_page()
    {
        return view('admin.login');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|unique:users',
            'password' => 'required|min:8',
        ]);

        $user = new User();
        $user->name ="admin";
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->user_type = "ADM";
        $user->decrypt = $request->password;
        $user->created_at = now();
        $user->save();
        return redirect()->back()->with('success', 'Register Account Successfull');
    }

    public function login(Request $request)
    {
        $request->validate([
            "email" => "required",
            "password" => "required|min:8"
        ]);

     
        $user_check = User::where('email',$request->email)->first();
        if($user_check){
            if (Auth::attempt($request->only('email', 'password'))) {
                $user = Auth::user();
                $user_chcek = User::where('email',$user->email)->first();
                $token = $user->createToken('AuthToken')->plainTextToken;
                $user->remember_token = $token;
                $user->save();
                switch($user->user_type){
                    case('ADM'):
                        if($user){
                            if (!$user || !Hash::check($request->input('password'), $user->password)) {
                                return redirect()->back()->with('error','Username & Password Didn\'t Match');
                            }
                        
                            return redirect()->route('dashboard')->with('success', 'Admin Login Success. Welcome to the dashboard!');
                        }else{
                            return redirect()->back()->with('error','Username & Password Didn\'t Match');
                        }
                }
            }else{
                return redirect()->back()->with('error','Invalid User Please Check');
            }
        }else{
            return redirect()->back()->with('error','User Invalid! Please Create Your Account');
        }
    }

    public function forgot_password()
    {
        $user_details = User::find(1);
        $user_password = $user_details->decrypt;
 
        $content="<p>Welcome " .$user_details->name. "</p>";
        $div="<br><br><div style='border: 3px outset red;background-color: white;text-align: center;'>";
        $div.="<table style='align:center;border:1px;margin: 0px auto;text-align: left;'><tr><td> Password--></td>   <td>".$user_password. "</td></tr></table>";
        $div.="</div><br>";
 
        $regards="Thanks,"."<br>";
        $regards.="Imperialinfosystem Teams"."<br>";
        $regards.="Do not reply this mail";
        
        $array['view'] = 'admin.emails.email';
        $array['subject'] = "user forgot password";
        $array['from'] = env('MAIL_USERNAME');
        $array['content'] = $content.$div.$regards;
        $email="naveengunalangn@gmail.com";
     //    $email="info@retentiatechnology.com";
        $emailmangaer = new Emailmanager($array);
 
        Mail::to($email)->send($emailmangaer);
        return redirect()->back()->with('success','Mail sended sucessfully');
    }

    public function logout_admin(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin')->with('success', 'Successfully logged out');
    }

    public function change_password()
    {
        $user = Auth::user();
        return view('admin.change_password',compact('user'));
    }

    public function update_password(Request $request)
    {
        $request->validate([
            'current_password' => 'required|min:8',
            'new_password' => 'required|min:8',
            'confirm_password' => 'required|min:8|same:new_password',
        ]);
        $current_password = $request->current_password;
        $new_password = $request->new_password;
        $confirm_password = $request->confirm_password;
        $user = Auth::user();
            if ($user->user_type == "ADM") {
                // Check if the current password is correct
                if (Hash::check($current_password, $user->password)) {
                    // Update the password
                    $user->password = Hash::make($new_password);
                    $user->decrypt = $new_password;
                    $user->save();
            
                    return redirect()->back()->with('success', 'Password changed successfully.');
                } else {
                    return redirect()->back()->with('error', 'Current password is incorrect! Please Check   ');
                }
            } else {
                return redirect()->back()->with('error', 'Invalid User');
            }
    }
}
