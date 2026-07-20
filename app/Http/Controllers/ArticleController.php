<?php

namespace App\Http\Controllers;

use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use App\Http\Requests\User\ArticleRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\{
    Article,
    ArticleMedia,
    ArticleZone,
    Zone
};

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $articles = Article::with(['user', 'company', 'media'])
        ->when($request->article_type, function($query) use($request) {
            return $query->where('article_type', $request->article_type);
        })
        ->when($request->status, function($query) use($request) {
            return $query->where('status', $request->status);
        })
        ->when(auth()->guard('web')->check(), function($query) {
            return $query->where('user_id', auth()->guard('web')->user()->id);
        })
        ->when($request->is_live, function($query) use($request) {
            return $query->where('is_live', $request->is_live);
        })
        ->orderBy('id', 'desc')
        ->paginate(10);
        // dd('hi');
        return view('user.dashboard.article.index', ['articles' => $articles]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $zones = Zone::dropdown();
        return view('user.dashboard.article.create', ['zones' => $zones]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ArticleRequest $request)
    {
        $model = $this->save($request);
        return redirect()->route('user.dashboard.article.index')->with('success', 'Article has been created');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $model = Article::where('article_id', $id)->first();
        $zoneIds = ArticleZone::where('article_id', $model->getKey())->pluck('zone_id')->toArray();
        $targetedLocation = Zone::select(DB::raw("CONCAT(zone_name, ' - ', cities.city_name) AS zone_name"))->join('cities', 'zones.city_id', '=', 'cities.id')->whereIn('zones.id', $zoneIds)->get();
        return view('user.dashboard.article.show', ['targetedLocation' => $targetedLocation, 'model' => $model]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $zones = Zone::dropdown();
        $model = Article::where('article_id', $id)->first();
        $model->target_location = ArticleZone::where('article_id', $model->getKey())->pluck('zone_id')->toArray();
        return view('user.dashboard.article.edit', ['zones' => $zones, 'model' => $model]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(ArticleRequest $request, $id)
    {
        $model = $this->save($request, $id);
        return redirect()->route('user.dashboard.article.index')->with('success', 'Article has been updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $article = Article::where('article_id', $id)->first();
        if ($article) {
            foreach ($article->media as $media) {
                if ($media->media_path) {
                    ImageUploadService::delete($media->media_path);
                }
                $media->delete();
            }
            $article->delete();
        }
        return redirect()->route('user.dashboard.article.index')->with('success', 'Article has been deleted');
    }

    public function save($request, $id = null)
    {
        
        $article = new Article;
        if ($id) {
            $article = Article::where('article_id', $id)->first();
        }
        $article = $article->fill($request->all());
        $article->user_id = Auth::guard('web')->user()->id;
        $article->company_id = Auth::guard('web')->user()->company->id;
        $article->save();
        $articleId = $article->getKey();

        /** Save Zones */
        $existingZones = ArticleZone::where('article_id', $articleId)->pluck('zone_id')->toArray();
        foreach ($request->target_location as $key => $value) {
            $aZone = ArticleZone::where('article_id', $articleId)->where('zone_id', $value)->first();
            if ($aZone) {
                $articleZone = ArticleZone::where('article_id', $articleId)->where('zone_id', $value)->update(['status' => ITEM_STATUS_ACTIVE]);
            } else {
                $articleZone = new ArticleZone();
                $articleZone = $articleZone->fill([
                    'article_id' => $articleId,
                    'zone_id' => $value
                ]);
                $articleZone->save();
            }
        }
        $deleteZones = array_diff($existingZones, $request->target_location);
        ArticleZone::where('article_id', $articleId)->whereIn('zone_id', $deleteZones)->update(['status' => ITEM_STATUS_INACTIVE]);

        if((int)$request->article_format === 2 && $request->media !== null) {
            foreach ($request->media as $file) {
                $mime = $file->getMimeType();
                if (strstr($mime, "video/")) {
                    $filetype = 2;
                } else if (strstr($mime, "image/")) {
                    $filetype = 1;
                } else if (strstr($mime, "audio/")) {
                    $filetype = 3;
                } else {
                    $filetype = 4;
                }  
                $filename = ImageUploadService::upload($file, 'article-media');
                
              
                $aMedia = new ArticleMedia();
                $aMedia = $aMedia->fill([
                    'article_id' => $articleId,
                    'media_type' => $filetype,
                    'media_path' => $filename,
                    'status' => ITEM_STATUS_ACTIVE
                ]);
                $aMedia->save();
            }
        }

        if((int)$request->article_format === 3) {
            ArticleMedia::where('article_id', $articleId)->delete();
            foreach ($request->media_link as $key => $media) {                
                $aMedia = new ArticleMedia();
                $aMedia = $aMedia->fill([
                    'article_id' => $articleId,
                    'media_type' => $request->media_type[$key],
                    'media_path' => $media,
                    'status' => ITEM_STATUS_ACTIVE
                ]);
                $aMedia->save();
            }
        }
        return $article;
    }

    public function status(Request $request)
    {
        $article = Article::where('article_id', $request->article_id)->first();
        $article->status = $request->status;
        $article->save();
        return redirect()->back()->with('success', 'Article status has been updated');
    }

    public function liveMode(Request $request)
    {
        $article = Article::where('article_id', $request->article_id)->first();
        $article->is_live = $request->is_live;
        $article->save();
        return redirect()->back()->with('success', 'Article live mode has been updated');
    }
}