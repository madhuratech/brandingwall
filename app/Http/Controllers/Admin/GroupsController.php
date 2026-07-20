<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use App\Models\Groups;
use App\Http\Requests\Admin\StoreGroupRequest;
use App\Http\Requests\Admin\UpdateGroupRequest;

class GroupsController extends Controller
{
    public function index() 
    {
        $groups = Groups::latest()->paginate(10);
        
       return view('admin.groups.index', compact('groups'));
    }
   public function create()
    {
        return view('admin.groups.create');
    }

    public function store(StoreGroupRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('group_logo')) {
            $validated['group_logo'] = ImageUploadService::upload($request->file('group_logo'), 'group_logos');
        }

        Groups::create($validated);
        return redirect()->route('admin.groups.index')
                         ->with('success', 'Group created successfully.');
    }

    public function show(Groups $group)
    {
        return view('admin.groups.show', compact('group'));
    }

    public function edit(Groups $group)
    {
        return view('admin.groups.edit', compact('group'));
    }

    public function update(UpdateGroupRequest $request, Groups $group)
    {
        $validated = $request->validated();

        if ($request->hasFile('group_logo')) {
            $validated['group_logo'] = ImageUploadService::upload($request->file('group_logo'), 'group_logos', $group->group_logo);
        }

        $group->update($validated);
        return redirect()->route('admin.groups.index')
                         ->with('success', 'Group updated.');
    }

    public function destroy(Groups $group)
    {
        ImageUploadService::delete($group->group_logo);
        $group->delete();
        return redirect()->route('admin.groups.index')
                         ->with('success', 'Group deleted.');
    }
    
}
    
