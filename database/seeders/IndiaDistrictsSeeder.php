<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\{
    City,
    Country,
    State
};
use Exception;

class IndiaDistrictsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $country = Country::where('code_alpha_3', 'IND')->first();
        City::where('country_id', $country->getKey())->delete();
        $path = public_path() . "/seeders/india_districts.json";
        if (!File::exists($path)) {
            throw new Exception("Invalid File");
        }
        $json = File::get($path); // string
        $cities = json_decode($json);
        foreach ($cities as $key => $value) {
            $state = State::where('state_name', $value->State)->first();
            City::create([                
                'country_id' => $state->country_id,
                'state_id' => $state->getKey(),
                'city_name' => $value->District,
            ]);
        }
    }
}
