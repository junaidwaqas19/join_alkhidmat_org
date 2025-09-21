<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Skill;
use Auth;
class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('backend.Skill.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.Skill.create');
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
            'skills_name' => 'required|unique:skills',

        ],[
            'skills_name.required' => ' please enter your skills'
        ]);

        Skill::insert([
            'admin_user_id' => Auth::user()->id,
            'skills_name'   => $request->skills_name,
        ]);
        $notification = array(
            'message'    => 'skills inserted successfully!',
            'alert-type' => 'success',
        );

        return redirect()->route('Skill.index')->with($notification);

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
        return view('backend.Skill.create')->with('skill',Skill::find($id));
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
            'skills_name' => 'required',

        ],[
            'skills_name.required' => ' please enter your skills'
        ]);

        Skill::findOrFail($id)->update([
            'admin_user_id' => Auth::user()->id,
            'skills_name'   =>  $request->skills_name,
        ]);

        $notification = array(
            'message'    => 'skills updated successfully!',
            'alert-type' => 'success',
        );

        return redirect()->route('Skill.index')->with($notification);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy( $id)
    {
        //dd($id);
        Skill::findOrfail($id)->delete();

        $notification = array(
            'message'    => 'skills deleted successfully!',
            'alert-type' => 'success',
        );

        return redirect()->route('Skill.index')->with($notification);
    }
}
