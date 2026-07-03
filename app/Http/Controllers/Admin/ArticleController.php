<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\DataTables\Admin\ArticleDataTable;
use Illuminate\Http\Request;
use DB;
use App\Models\{
    Article,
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
    public function index(ArticleDataTable $dataTable)
    {
        return $dataTable->render("admin.article.index");
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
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
        $htmlContent =  view('admin.article.view', ['targetedLocation' => $targetedLocation, 'model' => $model])->render();
        return response()->json(['htmlContent' => $htmlContent, 'title' => "Article Info"]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
