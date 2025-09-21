<?php

namespace App\Http\Controllers\RegVolunteer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\VolunteerEducation;
use App\Models\VolunteerExperiance;


use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class VolunteerRegistration extends Controller

{


    public function registration(Request $request){

           dd($request->all());


      try {

        //code...
        $validator = \Validator::make($request->all(),[

            //personal information
            'name'                      => 'required',
            'fathername'                => 'required',
            'dob'                       => 'required',
            'dob'                       => 'required|date_dob|before:18 years ago',
            'volunteer_type'            => 'required',
            'bloodgroup'                => 'required',
            'gender'                    => 'required',
            'email'                     => 'required|unique:users',
            'cnic_no'                   => 'required|unique:users',
            'mobile_no'                 => 'required|unique:users',
            'emergencycontact'          => 'required',
            'volunteer_profile_image'   => 'required',
            'country_name'             => 'required',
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

            'facebook_links'                =>'required',
            'instagram_links'               =>'required',
            'twitter_links'                 =>'required',
            'linkedin_links'                =>'required',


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
            return response()->json(['code'=>0,'error'=>$validator->errors()->toArray(),"redirect_url"=>url('login')]);

        }else{

        // Save Volunteer Record

        //--> Personal Information


            // profile_image_save

            $image_path = $request->volunteer_profile_image->store('public/volunteer_profile');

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
            'country_name  '            => $request->country_name,
            'city_name'                 => $request->city_name,
            'profile_photo_path'        => $image_path,
            'facebook_link'             => 'https://www.facebook.com/'.$request->facebook_links,
            'twiiter_link'              => 'https://twitter.com/'.$request->twitter_links,
            'instagram_link'            => 'https://www.instagram.com/'.$request->instagram_links,
            'linkedln_link'             => 'https://www.linkedin.com/in/'.$request->linkedin_links,
            'working_shift'             => $request->work_type,
            'working_days'              => json_encode($request->workings_day),
            'status'                    => 'Pending',
            'description'               => $request->volunteer_description,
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
                    'user_id'=> $volunteer->id,
                    'job_field'=> $request->job_field,
                    'organization_name'=> $request->organization,
                    'designation'=> $request->Designation,
                    'experiance'=> $request->job_experiance
                ]);

            }


             return redirect()->back();


        }

      } catch (\Exception $e) {
        dd($e->getMessage());
      }


    }





  }
