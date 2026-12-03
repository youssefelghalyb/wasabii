<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Core\Enums\UserRole;
use Modules\Core\Services\TeamService;

class TeamController extends Controller
{
    public function __construct(private TeamService $team) {}

    public function index()
    {
        return view('admin::team.index', ['members' => User::staff()->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin::team.form', ['member' => new User(['role' => UserRole::Team, 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        $this->team->create($this->data($request));

        return redirect()->route('admin.team.index')->with('success', 'Team member added and invited by email.');
    }

    public function edit(User $member)
    {
        abort_unless($member->isStaff(), 404);

        return view('admin::team.form', compact('member'));
    }

    public function update(Request $request, User $member)
    {
        abort_unless($member->isStaff(), 404);
        $data = $this->data($request, $member);
        abort_if($member->is($request->user()) && ($data['role'] !== 'admin' || ! $data['is_active']), 422, 'You cannot demote or deactivate yourself.');
        $this->team->update($member, $data);

        return redirect()->route('admin.team.index')->with('success', 'Team member updated.');
    }

    public function destroy(Request $request, User $member)
    {
        abort_unless($member->isStaff() && ! $member->is($request->user()), 422, 'You cannot remove this account.');
        $member->delete();

        return back()->with('success', 'Team member removed.');
    }

    private function data(Request $request, ?User $member = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'max:120'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($member?->id)],
            'role' => ['required', Rule::in(['admin', 'team'])],
            'job_title' => ['nullable', 'max:120'], 'phone' => ['nullable', 'max:40'],
        ]);
        $data['is_active'] = $request->boolean('is_active', true);

        return $data;
    }
}
