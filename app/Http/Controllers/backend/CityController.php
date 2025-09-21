<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\City;
use Auth;
class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('backend.city.index',['cities' => City::orderBy('id','desc')->get()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.city.create');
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
            'city_name' => 'required|unique:cities',
            'province' =>   'required',

        ],[
            'city_name.required' => ' please enter City ',
            'province.required'  => 'Please Enter the Province Name',
        ]);

        City::insert([
            'admin_user_id' => Auth::user()->id,
            'city_name'     => $request->city_name,
            'province_state'=> $request->province,
        ]);
        $notification = array(
            'message'    => 'City Name save  successfully!',
            'alert-type' => 'success',
        );

        return redirect()->route('City.index')->with($notification);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        return view('backend.city.create',['city'=>City::find($id)]);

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
       //dd($request->all());
        $request->validate([
            'city_name' => 'required',
            'province' =>   'required',

        ],[
            'city_name.required' => ' please enter City ',
            'province.required'  => 'Please Enter the Province Name',
        ]);

        City::findOrFail($id)->update([
            'admin_user_id'     => Auth::user()->id,
            'city_name'         => $request->city_name,
            'province_state'    => $request->province,
        ]);
        $notification = array(
            'message'    => 'City Name Updated  successfully!',
            'alert-type' => 'success',
        );

        return redirect()->route('City.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
           City::findOrFail($id)->delete();

           $notification = array(
            'message'    => 'City Record deleted  successfully!',
            'alert-type' => 'success',
        );
           return redirect()->route('City.index');
    }
}
