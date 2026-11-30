<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Country;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $city = ['LA', 'Kalifornia', 'London', 'Manchester', 'damascus', 'lattakia'];
        $city_ar = ['لوس انجلوس', 'كاليفورنيا', 'لندن', 'مانشستر', 'دمشق', 'اللاذقية'];

        $countries =Country::select('id')->get();
        $countries->toArray();
        $j = 0;
        for ($i = 0; $i < 6; $i++) {
            if( $i % 2 ==0 && $i<6 && $i!==0){
                $j++;
            }
            City::create([
                'name_en' => $city[$i],
                'name_ar' => $city_ar[$i],
                'country_id' => $countries[$j]->id,
            ]);

        }

    }
}
