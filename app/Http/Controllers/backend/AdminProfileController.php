<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validate;
class AdminProfileController extends Controller
{
    public function AdminProfile(){
        $adminData = Admin::find(Auth::user()->id);
        return view('admin.adminProfile_view',compact('adminData'));

    }
    public function AdminProfileEdit(){
        $editData = Admin::find(Auth::user()->id);
        return view('admin.admin_profile_edit',compact('editData'));
    }
    public function AdminProfileStore(Request $request){
        $storeData = Admin::find(Auth::user()->id);
        $storeData->name =$request->username;
        $storeData->email =$request->email;

        if($request->file('profile_photo_path')){
            $file = $request->file('profile_photo_path');
            @unlink(public_path('upload/admin_images/'.$storeData->profile_photo_path));
            $fileName = date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/admin_images/'),$fileName);
            $storeData['profile_photo_path']=$fileName;
        }
        $storeData->save();

        $notification = array(
            'message'    => 'Admin profile updated successfully!',
            'alert-type' => 'success',
        );
        return redirect()->route('admin.profile')->with($notification);
    }


    public function AdminChangePassword(){
           $data = Admin::find(Auth::user()->id);
           return view('admin.admin_change_password',compact($data));
    }

    public function AdminUpdateChangePassword(Request $request){

          $valideData = $request->validate([
               'oldpassword' => 'required',
               'password' => 'required',
           ]);
          $hashedPassword=Admin::find(Auth::user()->id)->password;
          if(Hash::check($request->oldpassword,$hashedPassword)){
              $admin = Admin::find(Auth::user()->id);
              $admin->password = Hash::make($request->password);
              $admin->save();
              Auth::logout();

              return redirect()->route('admin.logout');

          }else{
              return redirect()->back();
          }

    }
}
