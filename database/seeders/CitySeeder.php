<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;
use DB;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         $citis_list =DB::table('list_of_most_populous_cities_of`')->get();
        foreach ($citis_list  as $list) {
            City::Create([
                'city_name'       => $list->C,
                'province_state'  => $list->B,
            ]);
        }
    }
}
