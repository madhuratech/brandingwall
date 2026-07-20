<?php
namespace App\Http\Controllers\Admin;

use App\Models\Banner;
use App\Models\Company;
use App\Models\Zone;
use App\Services\ImageUploadService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Admin\StoreBannerRequest;
use App\Http\Requests\Admin\UpdateBannerRequest;
use Illuminate\Http\Request;
use DB;
class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->paginate(10);
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        $companyList = Company::dropdownuserId();
        $areas = Zone::where('status', ITEM_STATUS_ACTIVE)->select('id','zone_name','zone_id')->get();
        return view('admin.banners.create',compact('areas','companyList'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:pagewise,locationwise',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'locations' => 'required_if:type,locationwise|array',
            'user_id' => 'nullable',
            'redirect_url' => 'nullable',
            'status' => 'boolean'
        ]);

        $data['image'] = ImageUploadService::upload($request->file('image'), 'banners');

        // Convert locations to JSON if present
        if (isset($data['locations'])) {
            $data['locations'] = json_encode($data['locations']);
        }

        Banner::create($data);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner created successfully');
    }

    public function show(Banner $banner)
    {
        return view('admin.banners.show', compact('banner'));
    }

    public function edit(Banner $banner)
    {
        $companyList = Company::dropdownuserId();
        $areas = Zone::where('status', ITEM_STATUS_ACTIVE)->select('id','zone_name','zone_id')->get();
        return view('admin.banners.edit', compact('banner','areas','companyList'));
    }

   public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:pagewise,locationwise',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'locations' => 'required_if:type,locationwise|array',
            'user_id' => 'nullable',
            'redirect_url' => 'nullable',
            'status' => 'boolean'
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = ImageUploadService::upload($request->file('image'), 'banners', $banner->image);
        }

        // Convert locations to JSON if present
        if (isset($data['locations'])) {
            $data['locations'] = json_encode($data['locations']);
        }

        $banner->update($data);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner updated successfully');
    }
    public function destroy(Banner $banner)
    {
        ImageUploadService::delete($banner->image);
        $banner->delete();
        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted.');
    }

    public function activate(Banner $banner)
    {
        $banner->update(['status' => 1]);
        return back()->with('success', 'Banner activated successfully');
    }

    public function deactivate(Banner $banner)
    {
        $banner->update(['status' => 0]);
        return back()->with('success', 'Banner deactivated successfully');
    }
}