<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\User;
class DashboardController extends Controller
{
    public function index(){

        return view('admin.index')
                ->with('total_volunteer',DB::table('users')->count())
                ->with('approved_volunteer',User::where('status','Approved')->count('id'))
                ->with('pending_volunteer',User::where('status','Pending')->count('id'))
                ->with('blocked_volunteer',User::where('status','Blocked')->count('id'));


    }
}
