<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Admin;
use App\Models\PasswordReset;

use App\Mail\EmailVerifyLink;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use DateTime;
use DB;

class AdminPasswordResetLink extends Controller
{

    public function VerifyEmail(Request $request){


        if(Admin::where('email',$request->email)->exists()){
            $email = $request->email;

            $tokens =Str::random(10);

            $admin = Admin::where('email',$request->email)->first();
            $user=([
                'name'    => $admin->name,
                'token'   => $tokens,

             ]);

            PasswordReset::insert([
                'email'=>$admin->email,
                'token'=>$tokens,
                'created_at'=> Carbon::now()]);

            Mail::to($request->email)->send(new EmailVerifyLink($user));

            $notification = array(
                'message'    => 'Your Email Verify Successfully! Please Check Your Email Address',
                'alert-type' => 'success',
            );

            return redirect()->route('password.request')->with($notification);
        }
        else{
            $notification = array(
                'message'    => 'Your Email Cannot Verify! Please Check Your Web Administrtor',
                'alert-type' => 'error',
            );

            return redirect()->route('password.request')->with($notification);
        }

    }
    public function passwordChange($token){

         //******delete process equal to one hour *

       // date and time format
    //   $date = new DateTime;
    //   $date->modify('-60 minutes');
    //   $formatted = $date->format('Y-m-d H:i:s');
    //     //delete record
      $date  = Carbon::now()->subMinutes( 60);
      PasswordReset::where('created_at', '<=', $date)->delete();
    
    // DB::table('password_resets')->whereRaw('created_at >= now() - interval 1 hour');

       if(PasswordReset::where('token',$token)->exists()){
           
        return view('auth.reset-password')->with('admin',PasswordReset::where('token',$token)->first());

       }else{

            $notification = array(
                'message'    => 'Your Reset Password link Expired! Please again verify your email address',
                'alert-type' => 'error',
            );

             return redirect()->route('password.request')->with($notification);

        }



    }

    public function newPassword(Request $request){
        
        //  dd($request->all());
         $admin=Admin::where('email',$request->email)
          ->first();
          
        //   dd($admin);
            
        $admin->password=Hash::make( $request->password);
        $admin->Save();
            

            $notification = array(
                'message'    => 'Your Password Successfully Changed!',
                'alert-type' => 'success',
            );
            return redirect()->route('adminlogin')->with($notification);




    }
}
