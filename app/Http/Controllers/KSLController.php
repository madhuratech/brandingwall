<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Validation\{
    Rules,
    Rule
};
use Mail;
use Illuminate\Support\Facades\Crypt;
use DB;
class KSLController extends Controller
{
   public function ksl_registration()
    {
        // Get all categories
        $categories = DB::table('categories')->pluck('name');
        
        // Get all areas initially
        $allAreas = DB::table('groups')->pluck('area');
        
        // Special categories that allow multiple registrations per area
        $multiRegistrationCategories = ['Cafes', 'Coffee shops'];
        
        // Get count of registrations per area
        $areaCounts = DB::table('ksl_registrations')
            ->select('location', DB::raw('count(*) as count'))
            ->groupBy('location')
            ->pluck('count', 'location');
        
        // Filter areas that are fully booked (20+ registrations) for regular categories
        $availableAreas = $allAreas->reject(function ($area) use ($areaCounts) {
            $count = $areaCounts[$area] ?? 0;
            return $count >= 20; // Hide areas with 20+ registrations
        });
        
        return response()
            ->view('user.auth.landing', [
                'areas' => $availableAreas->values(),
                'categories' => $categories,
                'multiRegistrationCategories' => $multiRegistrationCategories
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0');
    }
    public function getAvailableAreas(Request $request) 
    {
        $category = $request->input('category');
        $allAreas = DB::table('groups')->pluck('area');
        
        // Special categories that allow multiple registrations per area
        $multiRegistrationCategories = ['Cafes', 'Coffee shops'];
        
        // Get count of registrations per area
        $areaCounts = DB::table('ksl_registrations')
            ->select('location', DB::raw('count(*) as count'))
            ->groupBy('location')
            ->pluck('count', 'location');
        
        // Get booked areas for this specific category (except for multi-registration categories)
        $bookedAreas = [];
        if (!in_array($category, $multiRegistrationCategories)) {
            $bookedAreas = DB::table('ksl_registrations')
                ->where('category', $category)
                ->pluck('location')
                ->toArray();
        }
        
        // Filter available areas
        $availableAreas = $allAreas->reject(function ($area) use ($bookedAreas, $areaCounts, $multiRegistrationCategories, $category) {
            // Hide area if it's already booked for this category (except for special categories)
            if (in_array($area, $bookedAreas)) {
                return true;
            }
            
            // Hide area if it has 20+ registrations (except for special categories)
            $count = $areaCounts[$area] ?? 0;
            if ($count >= 20 && !in_array($category, $multiRegistrationCategories)) {
                return true;
            }
            
            return false;
        });
        
        return response()->json($availableAreas->values());
    }
    public function getAllAreas()
    {
        try {
            // Get all distinct areas from groups table
            $areas = DB::table('groups')
                    ->select('area')
                    ->distinct()
                    ->pluck('area');
            
            return response()->json($areas);
            
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch areas',
                'message' => $e->getMessage()
            ], 500);
        }
    }

   public function storeBooking(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'category' => 'required',
            'location' => 'required',
        ]);

        try {
            DB::table('ksl_registrations')->insert([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'location' => $request->location,
                'category' => $request->category,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Your booking was successful!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'This category is already booked for the selected location.'
            ], 422);
        }
    }

}