<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Role; use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserAdminController extends Controller {
    public function index() {
        $users = User::with('role')->latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }
    public function create() {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }
    public function store(Request $request) {
        $request->validate([
            'name'=>'required|max:255','email'=>'required|email|unique:users',
            'password'=>'required|min:8|confirmed','role_id'=>'required|exists:roles,id',
        ]);
        User::create([
            'name'=>$request->name,'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role_id'=>$request->role_id,'is_active'=>$request->boolean('is_active',true),
            'email_verified_at'=>now(),
        ]);
        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }
    public function edit(User $user) {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }
    public function update(Request $request, User $user) {
        $request->validate([
            'name'=>'required|max:255','email'=>'required|email|unique:users,email,'.$user->id,
            'password'=>'nullable|min:8|confirmed','role_id'=>'required|exists:roles,id',
        ]);
        $data = ['name'=>$request->name,'email'=>$request->email,
                 'role_id'=>$request->role_id,'is_active'=>$request->boolean('is_active',true)];
        if ($request->filled('password')) $data['password'] = Hash::make($request->password);
        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }
    public function destroy(User $user) {
        if ($user->id === auth()->id()) return back()->with('error', 'You cannot delete yourself.');
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }
}
