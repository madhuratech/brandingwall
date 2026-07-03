<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;
use App\Models\{
    Article,
    Company,
    Zone,FlashSale
};

use Carbon\Carbon;
class NewsFeedController extends Controller
{
    public function index(Request $request)
    {
        $articles = Article::with(['user', 'company', 'media'])
        ->select('articles.*','companies.company_name')
        ->leftJoin('article_zones', 'articles.id', '=', 'article_zones.article_id')
        ->leftJoin('companies', 'companies.id', '=', 'articles.company_id')
        ->leftJoin('zones', 'article_zones.zone_id', '=', 'zones.id')
        ->when(session('zone_id'), function($query) {
            return $query->where('zones.zone_id',session('zone_id'));
        })
        ->where('articles.status', ITEM_STATUS_ACTIVE)
        ->where('articles.is_live', 1)
        ->when($request->article_type, function($query) use($request) {
            return $query->where('article_type', $request->article_type);
        })    
        ->when($request->keyword, function($query) use($request) {
            return $query->whereRaw('FIND_IN_SET(?, keywords)', [$request->keyword]);
        })
        ->when($request->article_title, function($query) use($request) {
            return $query->where('article_title', 'like', "%$request->article_title%");
        })
        ->orderBy('articles.id', 'desc')
        ->paginate(10);
        
        $htmlRes = view('user.news-feed.result', ['articles' => $articles])->render();
        
        if($request->ajax()) {
            $htmlRes = view('user.news-feed.result', ['articles' => $articles])->render();
            return response()->json(['html' => $htmlRes]);
        }
        // dd($articles);
        return view('user.news-feed.index', ['articles' => $articles]);
    }

    public function brandProfile(Request $request)
    {       
       
        //Update View Count
        $existingCount = DB::table('brand_views')->where('brand_id',$request->company_id)->first();
        
        if($existingCount){
            DB::table('brand_views')->where('brand_id',$request->company_id)->update(['profile_views_count' => $existingCount->profile_views_count + 1]);
        }else{
           
            DB::table('brand_views')->insert(['profile_views_count' => 1 ,'brand_id' =>$request->company_id]);
        }
        $company = Company::where('user_id',$request->company_id)->first();
        
        $flashSales = FlashSale::whereIn('id', function ($query) use($request){
            $query->select(DB::raw('MIN(id)'))
                  ->from('flash_sales')
                  ->where('status', 1)
                  ->where('user_id', $request->company_id)
                  ->groupBy('level_id');
        })->orderBy('id', 'asc')->get();

       
        foreach ($flashSales as $key => $value) {
            $booked = DB::table('flash_sale_booked')->where('sale_id', $value->id)->count();
            $level_id = $value->level_id;
        
            if ($booked >= $value->usage_limit) {
                DB::table('flash_sales')->where('id', $value->id)->update([
                    'status' => 0,
                    'is_live' => 0,
                ]);
        
                // Activate the next available flash sale
                $nextFlashSale = FlashSale::where('level_id', $level_id)
                                          ->where('id', '>', $value->id)
                                          ->orderBy('id', 'asc')
                                          ->first();
        
                if ($nextFlashSale) {
                    DB::table('flash_sales')->where('id', $nextFlashSale->id)->update([
                        'status' => 1,
                        'is_live' => 1,
                    ]);
                }
            } else {
                // Deactivate other flash sales of the same level
                DB::table('flash_sales')->where('level_id', $level_id)->where('id', '!=', $value->id)->update([
                    'status' => 0,
                    'is_live' => 0,
                ]);
            }
        
            // Update based on expiry date
            $expiryDate = Carbon::createFromFormat('Y-m-d H:i:s', $value->expiry_date);
            $now = Carbon::now();
        
            if ($expiryDate->lessThanOrEqualTo($now)) {
                DB::table('flash_sales')->where('id', $value->id)->update([
                    'status' => 0,
                    'is_live' => 0,
                ]);
                
                $nextFlashSale = FlashSale::where('level_id', $level_id)
                                          ->where('id', '>', $value->id)
                                          ->orderBy('id', 'asc')
                                          ->first();
        
                if ($nextFlashSale) {
                    DB::table('flash_sales')->where('id', $nextFlashSale->id)->update([
                        'status' => 1,
                        'is_live' => 1,
                    ]);
                } 
            }
        }
        
        
        return view('user.brand.profile', ['model' => $company,'flashSales' => $flashSales]);

    }

    public function keyword(Request $request)
    {
        $results = Article::select('keywords')->where('keywords', 'LIKE', '%'.$request->q.'%')->get();
        $keywords = [];
        foreach($results as $value) {
            $splitKeywords = explode(",",$value->keywords);
            foreach ($splitKeywords as $word) {
                $keywords[] = $word;
            }
        }        
        $keywords = array_unique($keywords);
        return response()->json($keywords);
    }
}

