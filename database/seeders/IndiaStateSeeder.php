<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\{
    Country,
    State
};
use Illuminate\Support\Facades\File;
use Exception;

class IndiaStateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $country = Country::where('code_alpha_3', 'IND')->first();
        State::where('country_id', $country->getKey())->delete();
        $path = public_path() . "/seeders/india_states.json";
        if (!File::exists($path)) {
            throw new Exception("Invalid File");
        }
        $json = File::get($path); // string
        $countries = json_decode($json);        
        
        foreach ($countries as $key => $value) {
            State::create([
                'country_id' => $country->getKey(),
                'state_name' => $value->name,
                'code_alpha_2' => $value->code,
                'capital' => $value->capital,
            ]);
        }
    }
}
