<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Auth;
use Image;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;


class AdminUserController extends Controller
{
    public function AllAdminRole(){
        $adminuser= Admin::where('type','!=','Admin')->latest()->get();
        return view('backend.userManagment.index',compact('adminuser'));
    }
    public function AddAdminUser(){
        return view('backend.userManagment.add_user');
    }
    public function UserRoleStore(Request $request){

        //code...
       // dd($request->all());

       try {
        //code...
        // dd($request->all());
        $request->validate([
            'name'               => 'required',
            'email'              => 'required',
            'Designation'        => 'required',
            'gender'             => 'required',
            'email'              => 'required|unique:admins',
            'office_location'    => 'required',
            'profile_photo_path' => 'required',// Social Media Links
            'facebook_links'     => 'required',
            'instagram_links'    => 'required',
            'twitter_links'      => 'required',
            'linkedin_links'     => 'required',
            'Designation'        => 'required',


        ],[
            'name.required'            =>  'please enter user name ',
            'user_type.required' => 'User Type Required',
            'gender.required' => 'Please Select Your Gender',
            'email.required' => 'Please Enter Your Email Address',
            'email.required' => 'Email Already Taken',
            'offcie_location'=> 'Please Enter Office location',
            'Designation'               => 'Please select your job designation',
            'facebook_links.required'  =>'Please provide your facebook profile links',
            'instagram_links.required' =>'Please provide your instagram profile links',
            'twitter_links.required'   =>'Please provide your twitter profile links',
            'linkedin_links.required'  =>'Please provide your linkedin profile links',
            'profile_photo_path'       =>'Profile Photo required' ,
        ]);

            // $image_path = $filename;
            ini_set('max_execution_time', 300);
            $image = $request->file('profile_photo_path');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            Image::make($image)->resize(400,400)->save('uplaods/AdminUser/'.$name_gen);
            $save_url ='uplaods/AdminUser/'.$name_gen;

        Admin::insert([
                'name'               => 'Mr.' .$request->name,
                'email'              => $request->email,
                'password'           => Hash::make($request->password),
                'profile_photo_path' => $save_url,
                'type'               => $request->user_type,
                'gender'             => $request->gender,
                'desgination'        => $request->Designation,
                'office_location'    => $request->office_location,
                'facebook_link'      => 'https://www.facebook.com/'.$request->facebook_links,
                'twiiter_link'       => 'https://twitter.com/'.$request->twitter_links,
                'instagram_link'     => 'https://www.instagram.com/'.$request->instagram_links,
                'linkedln_link'      => 'https://www.linkedin.com/in/'.$request->linkedin_links,
                'created_at'         => Carbon::now(),
        ]);
        $notification = array(
            'message'    => 'New User Created With Admin Roles & Permission SuccessfullY!',
            'alert-type' => 'success',
        );
        return redirect()->route('all.admin.user')->with($notification);
    } catch (Exception $e) {
                dd($e->getMessage());
       }

    }

    public function AdminUserEdit($id){
            $user = Admin::find($id);
            return view('backend.userManagment.add_user',compact('user'));
    }
    public function UserRoleUpdate(Request $request){

        // dd($request->all());
        $save_url="";
        $au = Admin::find($request->id);
        if(!empty($request->file('profile_photo_path'))){
             unlink($au->profile_photo_path);

            $image = $request->file('profile_photo_path');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
            Image::make($image)->resize(400,400)->save('uplaods/AdminUser/'.$name_gen);
            $save_url ='uplaods/AdminUser/'.$name_gen;



        }


        Admin::findOrFail($request->id)->update([
            'name'               => ($request->name==$au->name)? $au->name:$request->name,
            'email'              => ($request->email==$au->email)? $au->email:$request->email,
            'password'           => isset($request->password) ? Hash::make($request->password):$au->password,
            'profile_photo_path' => isset($save_url)?$save_url:$au->profile_photo_path,
            'type'               => $au->user_type==$request->user_type?$au->user_type:$request->user_type,
            'gender'             => $au->gender==$request->gender?$au->gender:$request->gender,
            'desgination'        => $au->desgination==$request->Designation?$au->desgination:$request->desgination,
            'office_location'    => $au->office_Location==$request->office_location?$au->office_location:$request->office_location,
            'facebook_link'      => $request->facebook_links==$au->facebook_link?$au->facebook_link:'https://www.facebook.com/'.$request->facebook_links,
            'twiiter_link'       => $request->twitter_links==$au->twiiter_link?$au->twiiter_link:'https://twitter.com/'.$request->twitter_links,
            'instagram_link'     => $request->instagram_links==$au->instagram_link?$au->instagram_link:'https://www.instagram.com/'.$request->instagram_links,
            'linkedln_link'      => $request->linkedin_links==$au->linkedln_link?$au->linkedln_link:'https://www.linkedin.com/in/'.$request->linkedin_links,
            'created_at'         => Carbon::now(),
        ]);
        $notification = array(
            'message'    => 'Updated Admin Roles & Permission SuccessfullY!',
            'alert-type' => 'success',
        );
        return redirect()->route('all.admin.user')->with($notification);
    }

}
