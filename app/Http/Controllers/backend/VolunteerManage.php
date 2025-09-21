<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
// use Maatwebsite\Excel\Excel;
use App\Exports\ExportUser;
use App\Models\VolunteerExperiance;
use App\Models\VolunteerEducation;
use Carbon\Carbon;
use App\Mail\ApprovedVolunteerMail;
use Illuminate\Support\Facades\Mail;
// use Maatwebsite\Excel\Facades\Excel;



class VolunteerManage extends Controller
{
    public function index(User $user){
        $users= User::orderBy('id','desc')->get();
        return view('backend.volunteerManage.all_volunteer_view',compact('users'));

    }
    public function ApprovedVolunteer(User $user){
        $users= User::orderBy('id','desc')->where('Status','Approved')->get();
        return view('backend.volunteerManage.all_volunteer_view',compact('users'));

    }

    public function PendingVolunteer(User $user){
        $users= User::orderBy('id','desc')->where('Status','Pending')->get();
        return view('backend.volunteerManage.all_volunteer_view',compact('users'));

    }

    public function BlockedVolunteer(User $user){
        $users= User::orderBy('id','desc')->where('Status','Blocked')->get();
        return view('backend.volunteerManage.all_volunteer_view',compact('users'));

    }

    public function ApprovedStatus($id){

        // date format


        $users=User::find($id);
        $users->status ='Approved';
        $users->approved_date = Carbon::now();
        $users->save();

             $user=([
                'name'  => $users->name,
                'email' => $users->email,
             ]);

             Mail::to($users->email)->send(new ApprovedVolunteerMail($user));

            $notification = array(
                'message'    => 'Volunteer Approved successfully!',
                'alert-type' => 'success',
            );

           return redirect()->route('approved.volunteer_list')->with($notification);
    }
    public function PendingStatus($id){

        User::findOrFail($id)->update(['status'=>'Pending']);

        $notification = array(
            'message'    => 'Volunteer satus pending successfully!',
            'alert-type' => 'success',
        );
        return redirect()->route('pending.volunteer_list')->with($notification);
    }
    public function BlockedStatus($id){
        $date = Carbon::now();
        User::findOrFail($id)->update(['status'=>'Blocked','blocked_date'=> $date->format("Y-M-D") ]);
        $notification = array(
            'message'    => 'Volunteer blocked successfully!',
            'alert-type' => 'success',
        );

     return redirect()->route('blocked.volunteer_list')->with($notification);
    }
    public function deleteVolunteer($id){

        // delete volunteer experiance
       if(VolunteerExperiance::where('user_id',$id)->exists()){
                VolunteerExperiance::where('user_id',$id)->delete();
       }

       //delete volunteer education
       if(VolunteerEducation::where('user_id',$id)->exists()){
                VolunteerEducation::where('user_id',$id)->delete();
       }


        $user= User::find($id);

       // delete skills
        if($user->skills()->wherePivot('user_id',$id)->exists()){
                $user->skills()->wherePivot('user_id',$id)->detach();
        }

        // delete image form storage


         unlink('public/'.$user->profile_photo_path);

        // delete volunteer recored
        $user->delete();
        $notification = array(
            'message'    => 'Volunteer deleted successfully!',
            'alert-type' => 'success',
        );
          return redirect()->back()->with($notification);


    }

    public function detailVolunteer($id){

        $volunteer= User::find($id);
        $ve = isset($volunteer->volunteerEducation->degree_name)?$volunteer->volunteerEducation->degree_name: '';
        $vpf = isset($volunteer->volunteerExperiance->job_field)?$volunteer->volunteerExperiance->job_field:'No Expericance';
        $je = isset($volunteer->volunteerExperiance->experiance)?$volunteer->volunteerExperiance->experiance:'No Expericance';
        $html="<tbody><tr>
           <td width='30%'><b>User Id:</b></td>
           <td width='70%'> ".$volunteer->username_id."</td>
        </tr>
        <tr>
           <td width='30%'><b>Name:</b></td>
           <td width='70%'> ".$volunteer->volunteer_name."</td>
        </tr>

        <tr>
           <td width='30%'><b>Email:</b></td>
           <td width='70%'> ".$volunteer->email."</td>
        </tr>
        <tr>
           <td width='30%'><b>Father Name:</b></td>
           <td width='70%'> ".$volunteer->father_name."</td>
        </tr>
        <tr>
           <td width='30%'><b>Date Of Birth:</b></td>
           <td width='70%'> ".$volunteer->dob."</td>
        </tr>
        <tr>
           <td width='30%'><b>Volunteer Type:</b></td>
           <td width='70%'> ".$volunteer->volunteer_type."</td>
        </tr>
        <tr>
           <td width='30%'><b>Blood Group:</b></td>
           <td width='70%'> ".$volunteer->blood_group."</td>
        </tr>
        <tr>
           <td width='30%'><b>Gender:</b></td>
           <td width='70%'> ".$volunteer->gender."</td>
        </tr>
        <tr>
           <td width='30%'><b>Cnic No:</b></td>
           <td width='70%'> ".$volunteer->cnic_no."</td>
        </tr>
        <tr>
           <td width='30%'><b>Mobile No:</b></td>
           <td width='70%'> ".$volunteer->mobile_no."</td>
        </tr>
        <tr>
           <td width='30%'><b>Country Name:</b></td>
           <td width='70%'> ".$volunteer->country_name."</td>
        </tr>
        <tr>
           <td width='30%'><b>City:</b></td>
           <td width='70%'> ".$volunteer->city_name."</td>
        </tr>
        <tr>
           <td width='30%'><b>Registered Date:</b></td>
           <td width='70%'> ".$volunteer->created_at."</td>
        </tr>
        <tr>
           <td width='30%'><b>Education :</b></td>
           <td width='70%'> ".$ve."</td>
        </tr>
        <tr>
           <td width='30%'><b>Professional Field:</b></td>
           <td width='70%'> ".$vpf."</td>
        </tr>
        <tr>
           <td width='30%'><b>Job Experiance:</b></td>
           <td width='70%'> ".$je."</td>
        </tr>
        <tr>
           <td width='30%'><b>Status:</b></td>
           <td width='70%'> ".$volunteer->status."</td>
        </tr><tbody>
       ";

       $response['html'] = $html;

       return response()->json($response);
    }
    public function exportUsersExcel(Request $request){
        //return (new ExportUser)->download();
        // return (new ExportUser)->download('users.xlsx');
        return (new ExportUser)->download('Volunteer_list'.Carbon::now().'.xlsx', \Maatwebsite\Excel\Excel::XLSX);
        // return Excel::download(
        //     new ExportUser(),
        //     'users.xlsx'
        // );
    }

    public function exportUsersCsv(){
        return (new ExportUser)->download('Volunteer_list'.Carbon::now().'.csv', \Maatwebsite\Excel\Excel::CSV);
    }

}
