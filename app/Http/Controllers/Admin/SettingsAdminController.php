<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SettingsService;
use Illuminate\Http\Request;

class SettingsAdminController extends Controller {
    public function __construct(private SettingsService $settings) {}
    public function index() {
        $groups = Setting::select('group')->distinct()->pluck('group');
        $settings = Setting::orderBy('group')->orderBy('label')->get()->groupBy('group');
        return view('admin.settings.index', compact('settings', 'groups'));
    }
    public function group(string $group) {
        $settings = Setting::where('group', $group)->orderBy('label')->get();
        return view('admin.settings.group', compact('settings', 'group'));
    }
    public function update(Request $request) {
        foreach ($request->except(['_token','_method']) as $key => $value) {
            Setting::set($key, $value);
        }
        return back()->with('success', 'Settings saved.');
    }
}
