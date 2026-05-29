<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    public function index()
    {
        $members = TeamMember::orderBy('order')->paginate(20);
        return view('admin.team.index', compact('members'));
    }

    public function create()
    {
        return view('admin.team.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'role'  => 'required|string|max:100',
            'bio'   => 'nullable|string',
            'photo' => 'nullable|image|max:5120',
        ]);

        $data          = $request->only(['name', 'role', 'bio']);
        $data['order'] = TeamMember::max('order') + 1;

        $data['social_links'] = array_filter([
            'linkedin' => $request->linkedin,
            'twitter'  => $request->twitter,
            'github'   => $request->github,
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('team', 'public');
        }

        TeamMember::create($data);
        return redirect()->route('admin.team.index')->with('success', 'Team member added.');
    }

    public function edit(TeamMember $team)
    {
        return view('admin.team.edit', compact('team'));
    }

    public function update(Request $request, TeamMember $team)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'role'  => 'required|string|max:100',
            'bio'   => 'nullable|string',
            'photo' => 'nullable|image|max:5120',
        ]);

        $data = $request->only(['name', 'role', 'bio']);
        $data['social_links'] = array_filter([
            'linkedin' => $request->linkedin,
            'twitter'  => $request->twitter,
            'github'   => $request->github,
        ]);

        if ($request->hasFile('photo')) {
            if ($team->photo) Storage::disk('public')->delete($team->photo);
            $data['photo'] = $request->file('photo')->store('team', 'public');
        }

        $team->update($data);
        return back()->with('success', 'Team member updated.');
    }

    public function destroy(TeamMember $team)
    {
        if ($team->photo) Storage::disk('public')->delete($team->photo);
        $team->delete();
        return redirect()->route('admin.team.index')->with('success', 'Team member deleted.');
    }
}
