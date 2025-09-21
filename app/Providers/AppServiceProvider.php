<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use App\Models\Skill;
use App\Models\Admin;
use App\Models\CampgainImage;
use App\Models\City;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {

    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

       Paginator::useBootstrap();
       View::share(['skills' => Skill::all(),
                   'vmt'    => Admin::where('type','Volunteer-Team')->get(),
                   'campgainImages' => CampgainImage::orderBy('id','desc')->get(),
                   'camp_images' => CampgainImage::latest()->where('status','Active')->first(),
                   'cities'  => City::distinct('province_state')->value('province_state')]);


    }
}
