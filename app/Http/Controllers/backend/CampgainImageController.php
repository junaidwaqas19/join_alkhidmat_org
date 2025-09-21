<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CampgainImage;
use Illuminate\Support\Facades\Storage;
use Image;
use Auth;
use Carbon\Carbon;
class CampgainImageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('backend.campgainImage.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.campgainImage.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'campgain_title'        => 'required',
            'campgain_image_frame'  => 'required',


        ],[
            'campgain_title.required' => ' Please Fill Campaign Sample',
            'campgain_image_frame' => 'Please upload your image',
        ]);

        // $image_path = $request->campgain_image_frame->store('public/campgain_image_frame');
        ini_set('max_execution_time', 300);
        $image = $request->file('campgain_image_frame');
        $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
        Image::make($image)->resize('400,400')->save('uplaods/campgian_image/'.$name_gen);
        $save_url ='uplaods/campgian_image/'.$name_gen;


        CampgainImage::insert([
            'admin_user_id'         => Auth::user()->id,
            'campgain_title'        => $request->campgain_title,
            'campagin_Image_frame'  => $save_url ,
            'status'                => 'In-Active',
            'created_at'            => Carbon::now(),
        ]);

        $notification = array(
            'message'    => 'Campaign Image inserted successfully!',
            'alert-type' => 'success',
        );

        return redirect()->route('CampgainImage.index')->with($notification);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return view('backend.campgainImage.create')
        ->with('campgain_image',CampgainImage::find($id));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'campgain_title'        => 'required',
            'campgain_image_frame'  => 'required'

        ],[
            'campgain_title.required' => ' please enter your Title',
            'campgain_image_frame.required'    => 'Please Upload image',
        ]);

       $ci = CampgainImage::find($id);



       if($request->file('campgain_image_frame')){
        unlink($ci->campagin_Image_frame);

        $image = $request->file('campgain_image_frame');
        $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();
        Image::make($image)->resize('400,400')->save('uplaods/campgian_image/'.$name_gen);
        $save_url ='uplaods/campgian_image/'.$name_gen;


      }



        $ci->update([
            'admin_user_id'         => Auth::user()->id,
            'campgain_title'        => $request->campgain_title,
            'campagin_Image_frame'  => isset($save_url)?$save_url:$ci->campagin_Image_frame,
            'status'                => 'In-Active',
            'updated_at'            => Carbon::now(),
        ]);

        $notification = array(
            'message'    => 'Campaign Image updated successfully!',
            'alert-type' => 'info',
        );

        return redirect()->route('CampgainImage.index')->with($notification);



    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $ci=CampgainImage::find($id);
        unlink($ci->campagin_Image_frame);
        $ci->delete();
        $notification = array(
            'message'    => 'Campaign Image deleted successfully!',
            'alert-type' => 'success',
        );


        return redirect()->route('CampgainImage.index')->with($notification);


    }

    public function ActiveImage($id){

        CampgainImage::findOrfail($id)->update(['status'=>'Active']);

        $notification = array(
            'message'    => 'Campaign Image Activate  successfully!',
            'alert-type' => 'success',
        );


        return redirect()->route('CampgainImage.index')->with($notification);

    }
    public function InActiveImage($id){

        CampgainImage::findOrfail($id)->update(['status'=>'In-Active']);

        $notification = array(
            'message'    => 'Campaign Image In Activate  successfully!',
            'alert-type' => 'success',
        );


        return redirect()->route('CampgainImage.index')->with($notification);

    }

    public function CountDownloads(Request $request){

       $image_count = CampgainImage::find($request->id);


        if($request->counts !=""){

            $image_count ->update(['downloads'=> $request->counts+1]);

        } else{

            $image_count ->update(['downloads'=> $request->counts+1]);
        }

        return response()->json(['downloads_counts'=> $image_count->downloads]);



    }
}
