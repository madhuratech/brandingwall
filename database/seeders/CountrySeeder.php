<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Exception;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Country::truncate();
        $path = public_path() . "/seeders/countries.json";        
        if (!File::exists($path)) {
            throw new Exception("Invalid File");
        }
        $json = File::get($path); // string
        $countries = json_decode($json);        
        foreach ($countries as $key => $value) {
            Country::create([
                'country_name' => $value->name,
                'code_alpha_2' => $value->alpha_2,
                'code_alpha_3' => $value->alpha_3,
                'phone_code' => $value->phone,
                'capital' => $value->capital,
                'currency' => $value->currency,
                'currency_symbol' => $value->symbol,
                'continent' => $value->continent,
                'continent_code' => $value->continent_code,
            ]);
        }
    }
}
