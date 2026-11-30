<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $countries_en = ['UK', 'USD', 'SYRIA'];
        $countries_ar = ['بريطانيا', 'امريكا', 'سوريا'];
        $natinalities_en = ['american', 'british', 'syrian'];
        $natinalities_ar = ['امريكي', 'بريطاني', 'سوري'];

        for ($i = 0; $i < 3; $i++) {
            Country::create([
                'name_en' =>$countries_en[$i],
                'name_ar' => $countries_ar[$i],
                'nationality_en' =>$natinalities_en[$i],
                'nationality_ar' =>$natinalities_ar[$i] ,
            ]);
        }
    }
}
