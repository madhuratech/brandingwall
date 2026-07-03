<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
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
            $directory = public_path('group_logos');
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
            $filename = uniqid() . '.' . $request->file('group_logo')->getClientOriginalExtension();
            $request->file('group_logo')->move($directory, $filename);
            $validated['group_logo'] = 'group_logos/' . $filename;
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
            if ($group->group_logo && File::exists(public_path($group->group_logo))) {
                File::delete(public_path($group->group_logo));
            }
            $directory = public_path('group_logos');
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }
            $filename = uniqid() . '.' . $request->file('group_logo')->getClientOriginalExtension();
            $request->file('group_logo')->move($directory, $filename);
            $validated['group_logo'] = 'group_logos/' . $filename;
        }

        $group->update($validated);
        return redirect()->route('admin.groups.index')
                         ->with('success', 'Group updated.');
    }

    public function destroy(Groups $group)
    {
        if ($group->group_logo && File::exists(public_path($group->group_logo))) {
            File::delete(public_path($group->group_logo));
        }
        $group->delete();
        return redirect()->route('admin.groups.index')
                         ->with('success', 'Group deleted.');
    }
    
}
    
