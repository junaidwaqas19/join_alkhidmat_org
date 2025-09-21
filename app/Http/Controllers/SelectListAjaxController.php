<?php

namespace App\Http\Controllers;
use App\Models\City;
use Illuminate\Http\Request;

class SelectListAjaxController extends Controller
{

    Public function citylist($province){

        return response()->json(
            ['citis_list' => City::orderBy('city_name','asc')
                            ->where('province_state',$province)
                            ->get(),
            ]);
    }
}
