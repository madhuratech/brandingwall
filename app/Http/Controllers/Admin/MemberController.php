<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Member;
use App\Models\Groups;
use App\Models\Company;
use App\Models\FlashSaleBooking;
use App\Models\ScorecardResetLog;
use App\Http\Requests\Admin\StoreMemberRequest;
use App\Http\Requests\Admin\UpdateMemberRequest;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::with([
            'group',
            'company' => function($query) {
                $query->select('id', 'company_name', 'phone_number');
            }
        ])->latest()->paginate(10);
        
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        $groups = Groups::pluck('name', 'id');
        $company = Company::whereNotNull('company_name')
               ->get(['id', 'company_name', 'phone_number']);
       
        return view('admin.members.create', compact('groups','company'));
    }

    public function store(StoreMemberRequest $request)
    {
        Member::create($request->validated());
        return redirect()->route('admin.members.index')->with('success', 'Member created.');
    }


    public function edit(Member $member)
    {
        $groups = Groups::pluck('name', 'id');
       $company = Company::whereNotNull('company_name')
               ->get(['id', 'company_name', 'phone_number']);
        return view('admin.members.edit', compact('member', 'groups','company'));
    }

    public function update(UpdateMemberRequest $request, Member $member)
    {
        $member->update($request->validated());
        return redirect()->route('admin.members.index')->with('success', 'Member updated.');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('admin.members.index')->with('success', 'Member deleted.');
    }

    public function resetScorecard(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        DB::transaction(function () use ($admin) {
            FlashSaleBooking::query()->update(['points' => 0]);

            ScorecardResetLog::create([
                'admin_name' => $admin->name,
                'action' => 'Scorecard Reset',
                'reset_date' => now(),
            ]);
        });

        return redirect()->route('admin.members.index')
                         ->with('success', 'Scorecard has been reset successfully.');
    }
}
