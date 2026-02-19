<?php
namespace App\Http\Controllers\Public;
use App\Http\Controllers\Controller;
use App\Models\TeamMember;
class TeamController extends Controller {
    public function about() { $team = TeamMember::active()->visible()->ordered()->get(); return view('public.about.index', compact('team')); }
}
