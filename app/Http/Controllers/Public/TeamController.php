<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;

class TeamController extends Controller
{
    public function show(TeamMember $member)
    {
        $others = TeamMember::whereKeyNot($member->id)->orderBy('order')->take(4)->get();
        return view('public.team-member', compact('member', 'others'));
    }
}
