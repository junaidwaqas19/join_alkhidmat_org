<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Skill;
use App\Mail\RegisterVolunteerMail;
use Illuminate\Support\Facades\Mail;
use App\Models\VolunteerEducation;
use App\Models\VolunteerExperiance;
use Image;



use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
class PublicVolunteerController extends Controller
{
    public function index(){
        return view('frontend.public_volunteer');

    }

    // public function autoList(Request $request){
    //       if($request->value){
    //             $list_name = User::select('volunteer_name')
    //                             ->where('volunteer_name', 'LIKE', "%{$request->value}%")
    //                             ->get();

    //             $output = '<ul class="dropdown-menu" style="display:block; position:relative">';

    //             foreach ($list_name as  $row) {
    //                   $output .= '<li ><a href="'.$row->volunteer_name.'" id="#vname">'.$row->volunteer_name.'</a></li>';

    //             }
    //             $output .='</ul>';
    //             echo $output;
    //         }
    //         else{
    //             $output ='<ul class="dropdown-menu" style="display:block; position:relative">
    //                         <li><span href=".$row->name."> Result Not Found</span></li></ul>';
    //             echo $output;
    //         }
    // }

    // public function showVolunteer(Request $request){


    //          $users = User::orderBy('id','desc')
    //                     ->where('Status','Approved')
    //                     ->where('volunteer_name','like','%'.$request->search_name.'%')
    //                     ->limit(9)->get();

    //          $search_name = $request->search_name;
    //     return view('frontend.volunteer_searchby_name',compact('users','search_name'));



    // }


    public function searchResult($value){
        $output ='';
        $order=is_numeric($value)?'id':'volunteer_name';
        // query for load more data
             $load_volunteer = User::orderBy($order,'desc')
                                     ->where('Status','Approved')
                                     ->where('id' ,'<',$value)
                                     ->limit(8)
                                     ->get();



        // check condition if load is not empty
        if($load_volunteer->isEmpty()){

            $message="";

            return $message;


        }

         else{
            foreach ($load_volunteer as $data) {

                    // ASSET_URL=http://example.com/assets

                     $url = url('public/'.$data->profile_photo_path); // http://example.com/assets/img/photo.jpg


                    $output.="  <div class='col-lg-3'>";
                    // $profile_path = 'uploads/volunteer_profile/'.$data->volunteer_profile_path;
                    // $avatar_img ='uploads/admin/202202131548avatar-7.png';
                    $output.="<div class='card mt-5 border-0'>";
                        $output.="<div class='card-body d-flex justify-content-around' style='background-color: #eeeeee;'>";
                            $output.="<div class='text-left overflow-hidden'>";
                            $output.=" <img src='". $url."'   alt='Volunteer Photo' style='border-radius:50%; width: 150px; height:150px;'>";
                            $output.=" </div>";
                        $output.="</div>";
                        $output.="<div class='card-footer text-white' style='background-color:#003c73;'>";
                        $output.=" <div class='text-left ml-2'>";
                            $output.=" <h6 class='card-title text-center'>". $data->volunteer_name."</h6>";
                        $output.="</div>";

                                foreach (Skill::all() as $skill){
                                    if($data->hasUser($skill->id)){
                                        $output.="<span class='p-1 card-text badge rounded-pill bg-warning text-dark'>".$skill->skills_name."</span>";
                                }

                            }

                         $output.="</div> </div></div>";



                  }


                        $output.= "<div id='remove-row' class='text-center col-lg-12 mt-4' style='text-align:center;'>
                        <button id='btn-more' class='btn btn-success text-white' data-id='".$load_volunteer->min()->id."' class='loadmore-btn'>Load More</button>
                        </div>";

                return  $output;




         }





    }



    public function searchByName(Request $request){

        $output ='';

        if($request->value){
                $load_volunteer = User::orderBy('id','desc')
                                ->where('volunteer_name', 'LIKE', "%{$request->value}%")
                                ->where('Status','Approved')->get();

                                foreach ($load_volunteer as $data) {

                                    // ASSET_URL=http://example.com/assets


                                  //  dd($url);
                                    //dd($url);
                                    $output.="  <div class='col-lg-3'>";
                                    $url = url('public/'.$data->profile_photo_path);
                                    // $avatar_img ='uploads/admin/202202131548avatar-7.png';
                                    // dd($data->profile_photo_path);
                                    $output.="<div class='card mt-5'>";
                                        $output.="<div class='card-body d-flex justify-content-around'>";
                                            $output.="<div class='text-left overflow-hidden'>";
                                            $output.=" <img src='".$url."'   alt='Volunteer Photo' style='border-radius:50%; width: 150px; height:150px;'>";
                                            $output.=" </div>";
                                        $output.="</div>";
                                            $output.="<div class='card-footer text-white' style='background-color:#003c73;'>";
                                                $output.=" <div class='text-left ml-2'>";
                                                    $output.=" <h6 class='card-title text-center'>". $data->volunteer_name."</h6>";
                                                $output.="</div>";

                                                        foreach (Skill::all() as $skill){
                                                            if($data->hasUser($skill->id)){
                                                                $output.="<span class='p-1 card-text badge rounded-pill bg-warning text-dark'>".$skill->skills_name."</span>";
                                                        }

                                                    }

                                            $output.="</div> </div></div>";




                                  }




                                    return  response()->json($output);





            }
            else{
                $output ='<div class="col-lg-12" style="display:block; position:relative">
                            <li><span > Result Not Found</span></li></div>';
                echo $output;
            }


    }

    public function loadMoreData(Request $request){

        return $this->searchResult($request->value);

    }

   public function registration(Request $request){

     //dd($request->all());


        try {

        //code...
        $validator = \Validator::make($request->all(),[

            //personal information
            'name'                      => 'required',
            'fathername'                => 'required',
            'dob'                       => 'required',
            'volunteer_type'            => 'required',
            'bloodgroup'                => 'required',
            'gender'                    => 'required',
            'email'                     => 'required|unique:users',
            'cnic_no'                   => 'required|unique:users',
            'mobile_no'                 => 'required|unique:users',
            'emergencycontact'          => 'required',
            'volunteer_profile_image'   => 'required|image|mimes:jpg,jpeg,png,svg|max:2048',
            'country_name'              => 'required',
            'city_name'                 => 'required',

            'education_degree'          => 'required',
            'education_smester'         =>'required',
            'education_institute'       => 'required',

            'job_field'                 => 'required_if:volunteer_type,Job Holder',
            'organization'              => 'required_if:volunteer_type,Job Holder',
            'Designation'               => 'required_if:volunteer_type,Job Holder',
            'job_experiance'            => 'required_if:volunteer_type,Job Holder',

            //Skills
            'skills'                    =>'required',

            // Social Media Links

            'facebook_links'           =>'required',
            'instagram_links'          =>'required',
            'twitter_links'            =>'required',
            'linkedin_links'           =>'required',


            // Working Area
            'work_type'                     =>'required',
            'workings_day'              => 'required_without_all',
            'volunteer_description'     => 'required',

        ],[
            'name.required'       => 'Your name is required',
            'fathername.required' => 'Your Father name is required',
            'dob.required' => 'Date Of Birth is Required',
            'bloodgroup.required'=> 'Please Select Your Blood Group',
            'volunteer_type' => 'Please mention your type',
            'gender.required' => 'Please Select Your Gender',

            'email.required' => 'Please Enter Your Email Address',
            'email.required' => 'Email Already Taken',
            'mobile_no.required' => 'Please Enter Your Mobile No',
            'mobile_no.required' => 'Mobile number already taken',
            'cnicno.required' => 'Please Enter Your cnicnumber',

            'emergencycontat.required' => 'Please Enter Your Emergecy Contact number',
            'country_name.required' => 'Please Select Province name',
            'city_name.required'=> 'Please enter your city name',

            'education_degree' => 'Please Enter Your Latest Education',
            'education_smester.required' => 'Please Select Your Smester Or Degree',
            'education_institute.required' =>' Please Enter Your Education Institute',

            'job_field'                 => 'Please select your job field',
            'organization'              => 'Please select your organization',
            'Designation'               => 'Please select your job designation',
            'job_experiance'            => 'Please select your job experiance',

            'skills.required' => 'Please Select Your Skills',

            'facebook_links.required'  =>'Please provide your facebook profile links',
            'instagram_links.required' =>'Please provide your facebook profile links',
            'twitter_links.required'   =>'Please provide your facebook profile links',
            'linkedin_links.required'  =>'Please provide your facebook profile links',



            'work_type.required' => 'Please Choose Your Working Shift',
            'workings_day.required' => 'Please Select Your Working Days',


            'volunteer_description'   => 'Please Write Description',
            'volunteer_profile_image' => 'Please upload the image',


        ]);

        if(!$validator->passes()){
            return response()->json(['code'=>0,'error'=>$validator->errors()->toArray(),"redirect_url"=>url('publicVolunteer')]);

        }else{

        // Save Volunteer Record

     //--> Personal Information


         // profile_image_save
        // $photo =$request->volunteer_profile_image;




                // $file       = $request->file('volunteer_profile_image');
                // $extension  = $file->getClientOriginalExtension();
                // $filename   = time().'.'.$extension;
                // $file->move('uplaods/volunteer_profile/', $filename);
                // $image_path = $filename;
                    ini_set('max_execution_time', 300);
                    $image = $request->file('volunteer_profile_image');
                    $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
                    Image::make($image)->resize(400,400)->save('uplaods/volunteer_profile/'.$name_gen);
                    $save_url ='uplaods/volunteer_profile/'.$name_gen;


        //  $image_path = $request->volunteer_profile_image->store('public/volunteer_profile');

         //dd($request->all());
         //save the user personal information
       $volunteer=User::create([
         'volunteer_name'            => $request->name,
         'username_id'               => Str::slug($request->name) . (User::max('id') + random_int(99, 99999)),
         'father_name'               => $request->fathername,
         'dob'                       => Carbon::now(),
         'volunteer_type'            => $request->volunteer_type,
         'blood_group'               => $request->bloodgroup,
         'gender'                    => $request->gender,
         'email'                     => $request->email,
         'cnic_no'                   => $request->cnic_no,
         'mobile_no'                 => $request->mobile_no,
         'emergency_contact_no'      => $request->emergencycontact,
         'country_name'              => $request->country_name,
         'city_name'                 => $request->city_name,
         'profile_photo_path'        => $save_url,
         'facebook_link'             => 'https://www.facebook.com/'.$request->facebook_links,
         'twiiter_link'              => 'https://twitter.com/'.$request->twitter_links,
         'instagram_link'            => 'https://www.instagram.com/'.$request->instagram_links,
         'linkedln_link'             => 'https://www.linkedin.com/in/'.$request->linkedin_links,
         'working_shift'             => $request->work_type,
         'working_days'              => json_encode($request->workings_day),
         'status'                    => 'Pending',
         'description'               => $request->volunteer_description,
         'IP_Address'                => $request->ip(),
       ]);

      // dd($volunteer->id);




         // save the user education detail
         VolunteerEducation::insert([
             'user_id' => $volunteer->id,
             'degree_name' => $request->education_degree,
             'smester_status'=> $request->education_smester,
             'institute_name'=> $request->education_institute,

         ]);

         // save the user skill
         $volunteer->skills()->attach($request->skills);


         if( $request->volunteer_type=='Job Holder'){




             // save the user Job experiance
             VolunteerExperiance::insert([
                 'user_id'             => $volunteer->id,
                 'job_field'           => $request->job_field,
                 'organization_name'   => $request->organization,
                 'designation'         => $request->Designation,
                 'experiance'          => $request->job_experiance
             ]);



         }
         $user=([
            'name'  => $request->name,
            'email' => $request->email,
         ]);

        Mail::to($request->email)->send(new RegisterVolunteerMail($user));

         return response()->json(['code'=>1,'message'=> 'For Approval Updated We send Email Soon!',"redirect_url"=>url('publicVolunteer')]);



     }

   } catch (\Exception $e) {
     dd($e->getMessage());
   }


  }
}



