<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Services\MediaService;
use Illuminate\Http\Request;

class TeamMemberAdminController extends Controller {
    public function __construct(private MediaService $media) {}
    public function index() {
        $members = TeamMember::with('photo')->orderBy('sort_order')->paginate(20);
        return view('admin.team.index', compact('members'));
    }
    public function create() { return view('admin.team.create'); }
    public function store(Request $request) {
        $data = $request->validate([
            'name'=>'required|max:255','position'=>'required|max:255','department'=>'nullable|max:255',
            'bio'=>'nullable|string','email'=>'nullable|email','phone'=>'nullable|max:30',
            'linkedin'=>'nullable|url','twitter'=>'nullable|url',
            'is_active'=>'boolean','show_on_website'=>'boolean','sort_order'=>'integer',
            'photo'=>'nullable|image|max:3072',
        ]);
        if ($request->hasFile('photo')) {
            $data['photo_id'] = $this->media->upload($request->file('photo'), 'team')->id;
        }
        $data['is_active'] = $request->boolean('is_active', true);
        $data['show_on_website'] = $request->boolean('show_on_website', true);
        unset($data['photo']);
        TeamMember::create($data);
        return redirect()->route('admin.team.index')->with('success', 'Team member added.');
    }
    public function edit(TeamMember $team) { return view('admin.team.edit', compact('team')); }
    public function update(Request $request, TeamMember $team) {
        $data = $request->validate([
            'name'=>'required|max:255','position'=>'required|max:255','department'=>'nullable|max:255',
            'bio'=>'nullable|string','email'=>'nullable|email','phone'=>'nullable|max:30',
            'linkedin'=>'nullable|url','twitter'=>'nullable|url',
            'is_active'=>'boolean','show_on_website'=>'boolean','sort_order'=>'integer',
            'photo'=>'nullable|image|max:3072',
        ]);
        if ($request->hasFile('photo')) {
            $data['photo_id'] = $this->media->upload($request->file('photo'), 'team')->id;
        }
        $data['is_active'] = $request->boolean('is_active', true);
        $data['show_on_website'] = $request->boolean('show_on_website', true);
        unset($data['photo']);
        $team->update($data);
        return redirect()->route('admin.team.index')->with('success', 'Team member updated.');
    }
    public function destroy(TeamMember $team) {
        $team->delete();
        return redirect()->route('admin.team.index')->with('success', 'Team member removed.');
    }
    public function reorder(Request $request) {
        foreach ($request->order as $i => $id) TeamMember::where('id', $id)->update(['sort_order' => $i]);
        return response()->json(['ok' => true]);
    }
}
