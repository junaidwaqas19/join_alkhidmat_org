<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class VolunteerTeam extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
         return view('backend.VolunteerTeam.all_volunteerTeam')
                    ->with('users',
                     User::Where('volunteer_type','vtm')
                     ->get());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
         return view('backend.VolunteerTeam.createOrUpdate');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {


            //code...
            $request->validate([

                //personal information
                'name'                      => 'required',
                'volunteer_type'            => 'required',
                'gender'                    => 'required',
                'email'                     => 'required|unique:users',
                'mobile_no'                 => 'required|unique:users',
                'volunteer_profile_image'   => 'required|image|mimes:jpg,jpeg,png,svg|max:2048',
                'Designation'               => 'required_if:volunteer_type,Job Holder',
                // Social Media Links

                'facebook_links'           =>'required',
                'instagram_links'          =>'required',
                'twitter_links'            =>'required',
                'linkedin_links'           =>'required',

            ],[
                'name.required'       => 'Your name is required',
                'volunteer_type' => 'Please mention your type',
                'gender.required' => 'Please Select Your Gender',
                'email.required' => 'Please Enter Your Email Address',
                'email.required' => 'Email Already Taken',
                'mobile_no.required' => 'Please Enter Your Mobile No',
                'mobile_no.required' => 'Mobile number already taken',
                'Designation'               => 'Please select your job designation',

                'facebook_links.required'  =>'Please provide your facebook profile links',
                'instagram_links.required' =>'Please provide your facebook profile links',
                'twitter_links.required'   =>'Please provide your facebook profile links',
                'linkedin_links.required'  =>'Please provide your facebook profile links',

                'volunteer_profile_image' => 'Please upload the image',


            ]);

             // $image_path = $filename;
             ini_set('max_execution_time', 300);
             $image = $request->file('volunteer_profile_image');
             $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
             Image::make($image)->resize(400,400)->save('uplaods/volunteer_profile/'.$name_gen);
             $save_url ='uplaods/volunteer_profile/'.$name_gen;

        $volunteer=User::create([
            'volunteer_name'            => $request->name,
            'username_id'               => Str::slug('vtm-'.$request->name.'-'). (User::max('id') + random_int(99, 99999)),
            'volunteer_type'            => 'vtm',
            'gender'                    => $request->gender,
            'email'                     => $request->email,
            'mobile_no'                 => $request->mobile_no,
            'country_name  '            => 'Pakistan',
            'city_name'                 => $request->city_name,
            'office_Location'           => $request->office_location,
            'profile_photo_path'        => $image_path,
            'facebook_link'             => 'https://www.facebook.com/'.$request->facebook_links,
            'twiiter_link'              => 'https://twitter.com/'.$request->twitter_links,
            'instagram_link'            => 'https://www.instagram.com/'.$request->instagram_links,
            'linkedln_link'             => 'https://www.linkedin.com/in/'.$request->linkedin_links,

          ]);





        VolunteerExperiance::insert([
            'user_id'=> $volunteer->id,
            'job_field'=> 'no required',
            'organization_name'=> 'Al-khidmat',
            'designation'=> $request->Designation,
            'experiance'=> 'no required'
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        //
    }
}
