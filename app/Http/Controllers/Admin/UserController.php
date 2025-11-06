<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Team;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    private function authorizeAdmin()
    {
        if (Auth::user()->utype !== 'Admin') {
            abort(403);
        }
    }

    // List users
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = User::query();

        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        $admins = $query->latest('id')->paginate(20);

        return view('admin.user.list', compact('admins'));
    }

    // Show form to add new user
    public function create_account()
    {
        $this->authorizeAdmin();
        return view('admin.user.add');
    }

    // Store new user
    public function account_store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'utype'    => 'required|string|in:Admin,User',
            'status'   => 'required|string|in:active,inactive',
        ]);

        // ✅ Save created user into $user
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'utype'    => $request->utype,
            'status'   => $request->status,
        ]);

       if ($user->utype === 'Admin') {
         $this->createTeam($user);
        }

        return redirect()->route('admin.users.list')->with('status', 'User added successfully.');
    }

    // Create personal team for user
    protected function createTeam(User $user)
    {
        $team = Team::forceCreate([
            'user_id' => $user->id,
            'name' => explode(' ', $user->name, 2)[0] . "'s Team",
            'personal_team' => true,
        ]);

        $user->ownedTeams()->save($team);
        $user->current_team_id = $team->id;
        $user->save();
    }

    // Show edit form
    public function edit($id)
    {
        $this->authorizeAdmin();

        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    // Update user info
    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|max:255|unique:users,email,' . $id,
            'status' => 'required|string|in:active,inactive',
            'utype'  => 'required|string|in:Admin,User',
        ]);

        $user = User::findOrFail($id);

        $user->name   = $request->name;
        $user->email  = $request->email;
        $user->status = $request->status;
        $user->utype  = $request->utype;
        $user->save();

        return redirect()->route('admin.users.list')->with('status', 'User updated successfully.');
    }
}
