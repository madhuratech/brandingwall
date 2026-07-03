<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Display the search results.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $brand = $request->input('brand');
        $location = $request->input('location');

        // Implement your search logic here
        // Example: Fetch data from the database based on brand and location
        // $results = Model::where('brand', 'like', "%$brand%")
        //                 ->where('location', 'like', "%$location%")
        //                 ->get();

        return view('search.results', compact('brand', 'location')); // Adjust view as needed
    }
}
