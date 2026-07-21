<?php

namespace App\Http\Controllers;
use DB;
use Illuminate\Http\Request;
use App\Models\{
    Article,
    Company,
    Zone,FlashSale,Groups,Member
};
use App\Services\BannerService;
use Carbon\Carbon;
use Illuminate\Support\Str;
class NewsFeedController extends Controller
{
    public function scorecard()
    {
        $groups = Groups::select(
            'groups.id',
            'groups.name',
            'groups.group_logo',
            'groups.area',
            'groups.pincode',
            DB::raw('COALESCE(SUM(flash_sale_bookings.points), 0) as total_points'),
            DB::raw('MAX(cities.city_name) as district_name'),
            DB::raw('GROUP_CONCAT(DISTINCT companies.company_name) as all_company_names'),
            DB::raw('GROUP_CONCAT(DISTINCT users.name) as all_user_names')
        )
        ->leftJoin('members', 'members.group_id', '=', 'groups.id')
        ->leftJoin('companies', 'companies.id', '=', 'members.company_id')
        ->leftJoin('cities', 'cities.id', '=', 'companies.city_id')
        ->leftJoin('users', 'users.id', '=', 'companies.user_id')
        ->leftJoin('flash_sale_bookings', function($join) {
            $join->on('flash_sale_bookings.company_user_id', '=', 'companies.user_id')
                ->whereNotNull('flash_sale_bookings.company_user_id')
                ->whereIn('flash_sale_bookings.status', ['pending', 'confirmed']);
        })
        ->groupBy('groups.id', 'groups.name', 'groups.group_logo', 'groups.area', 'groups.pincode')
        ->orderBy('total_points', 'desc')
        ->orderBy('groups.name')
        ->get();
        //dd($groups);
        //$groups = Groups::get();
        $banner = app(BannerService::class)->getDisplayBanner(request()->path());
        return view('user.scorecard',compact('groups','banner'));
    }
   public function points_table($id)
    {
        // Get members belonging to the group with their company info
        $membersWithCompanies = Member::where('group_id', $id)
            ->with(['company' => function($query) {
                $query->select('id', 'company_name', 'company_logo','user_id');
            }])
            //->orderBy('points', 'desc')
            ->get();

        // Alternative: Get companies that have members in this group
        $companies = Company::whereHas('members', function($query) use ($id) {
                $query->where('group_id', $id);
            })
            ->select('id', 'company_name', 'company_logo','user_id')
            ->withCount(['members' => function($query) use ($id) {
                $query->where('group_id', $id);
            }])
            ->get();

        $banner = app(BannerService::class)->getDisplayBanner(request()->path());

        return view('user.points_table', [
            'members' => $membersWithCompanies,
            'companies' => $companies,
            'banner' => $banner
        ]);
    }
   public function index(Request $request)
    {
        try {
            // First, get the base query with all necessary joins
            $query = Article::query()
                ->with(['user', 'company', 'media'])
                ->select([
                    'articles.id',
                    'articles.article_title',
                    'articles.content',
                    'articles.keywords',
                    'articles.article_type',
                    'articles.status',
                    'articles.is_live',
                    'articles.created_at',
                    'articles.updated_at',
                    'companies.company_name'
                ])
                ->leftJoin('companies', 'companies.id', '=', 'articles.company_id')
                ->leftJoin('article_zones', 'articles.id', '=', 'article_zones.article_id')
                ->leftJoin('zones', 'article_zones.zone_id', '=', 'zones.id')
                ->where('articles.status', ITEM_STATUS_ACTIVE)
                ->where('articles.is_live', 1)
                ->whereNull('articles.deleted_at')
                ->distinct(); // Add this to remove duplicates

            // Apply zone filter if session has zone_id
            if (session('zone_id')) {
                $query->where('zones.zone_id', session('zone_id'));
            }       

            // Keyword search (for briyani)
            if ($request->filled('keyword')) {
                $keyword = $request->keyword;
                $location = $request->location;
               
                $query->where(function($q) use ($keyword,$location) {
                    $q->where('articles.keywords', 'like', "%{$keyword}%")
                    ->orWhere('articles.article_title', 'like', "%{$keyword}%")
                     ->orWhere('articles.tags', 'like', "%{$location}%");
                    // ->orWhere('articles.content', 'like', "%{$location}%")
                    // ->orWhere('articles.content', 'like', "%{$keyword}%");
                });
            }

            // Get the results
            $articles = $query->orderBy('articles.id', 'desc')
                ->paginate(12);

            if ($request->ajax()) {
                $htmlRes = view('user.news-feed.result', ['articles' => $articles])->render();
                return response()->json(['html' => $htmlRes]);
            }

            return view('user.news-feed.index', ['articles' => $articles]);

        } catch (\Exception $e) {
            \Log::error('Article search error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());
            
            if ($request->ajax()) {
                return response()->json([
                    'error' => 'An error occurred while searching articles',
                    'debug' => config('app.debug') ? $e->getMessage() : null
                ], 500);
            }
            
            return back()->with('error', 'An error occurred while searching articles');
        }
    }

    public function brandProfile(Request $request)
    {       
        // Resolve company by user_id or id
        $company = Company::where('user_id', $request->company_id)->first();
        if (!$company) {
            $company = Company::find($request->company_id);
        }

        if (!$company) {
            return redirect('/')->with('error', 'Brand not found.');
        }

        $brandUserId = $company->user_id;
        $companyId = $company->id;

        // Update View Count
        $isOwner = auth()->check() && auth()->id() == $brandUserId;
        if (!$isOwner) {
            $existingCount = DB::table('brand_views')->where('brand_id', $brandUserId)->first();
            if ($existingCount) {
                DB::table('brand_views')->where('brand_id', $brandUserId)->update(['profile_views_count' => $existingCount->profile_views_count + 1]);
            } else {
                DB::table('brand_views')->insert(['profile_views_count' => 1, 'brand_id' => $brandUserId]);
            }
        }

        $banner = app(BannerService::class)->getDisplayBanner(request()->path());
        $flashSales = FlashSale::with([
            'levels' => function($query) {
                $query->where('is_active', 1)->orderBy('level_order');
            },
            'company'
        ])->when($request->keyword, function ($query) use ($request) {
            return $query->where(function ($subQuery) use ($request) {
                $subQuery->where('title', 'like', "%{$request->keyword}%")
                         ->orWhere('offer_id', 'like', "%{$request->keyword}%");
            });
        })
        ->where('user_id', $companyId)
        ->where('start_date', '<=', now())
        ->where('end_date', '>=', now())
        ->latest()
        ->paginate(10);
         
        return view('user.brand.profile', ['model' => $company, 'flashSales' => $flashSales, 'banner' => $banner]);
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
    public function show($id, $slug = null)
    {
        
        try {
            $article = Article::with([
                'user', 
                'company', 
                'media'
                // Remove 'zones' since the relationship doesn't exist
            ])
            ->where('id', $id)
            ->where('status', ITEM_STATUS_ACTIVE)
            ->where('is_live', 1)
            ->whereNull('deleted_at')
            ->first();

            if (!$article) {
               
                abort(404, 'Article not found');
            }

           
            $expectedSlug = Str::slug($article->article_title);
            if ($slug && $slug !== $expectedSlug) {
                return redirect()->route('news-feed.show', ['id' => $id, 'slug' => $expectedSlug]);
            }

            $relatedArticles = Article::with(['company', 'media'])
                ->where('id', '!=', $article->id)
                ->where('status', ITEM_STATUS_ACTIVE)
                ->where('is_live', 1)
                ->whereNull('deleted_at')
                ->where(function($query) use ($article) {
                    $query->where('keywords', 'like', '%' . $article->keywords . '%')
                        ->orWhere('article_type', $article->article_type)
                        ->orWhere('company_id', $article->company_id);
                })
                ->orderBy('created_at', 'desc')
                ->limit(3)
                ->get();

            return view('user.news-feed.show', compact('article', 'relatedArticles'));

        } catch (\Exception $e) {
            
            abort(404, 'Article not found');
        }
    }
}

