<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $users = User::forUmkm()->where('type', 'admin')->where('name', 'like', "%{$search}%")->paginate(20);

        // toast('Test', 'success');

        $title = 'Delete User!';
        $text = "Are you sure you want to delete?";
        confirmDelete($title, $text);

        return beView('users.index', [
            'users' => $users,
            'search' => $search
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();

        return beView('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => ($user ?? false) ? 'nullable|min:8|confirmed' : 'required|min:8|confirmed',
            'role' => 'required|exists:roles,id',
        ]);

        $data = $request->except('role');
        $data['password'] = bcrypt($request->password);
        $data['type'] = 'admin';
        $user = User::create($data);
        $role = Role::find($request->role);
        $user->assignRole($role);

        return redirectTo('users.index', 'saved');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $roles = Role::all();

        return beView('users.edit', compact('roles', 'user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . ($user->id ?? 'NULL'),
            'email' => 'required|email|unique:users,email,' . ($user->id ?? 'NULL'),
            'password' => ($user ?? false) ? 'nullable|min:8|confirmed' : 'required|min:8|confirmed',
            'role' => 'required|exists:roles,id',
        ]);

        $data = $request->except('role');

        if (isset($request->password)) {
            $data['password'] = bcrypt($request->password);
        } else {
            unset($data['password']);
        }

        $user->update($data);
        $role = Role::find($request->role);

        $user->removeRole($user->getRoleId());
        $user->assignRole($role);

        return redirectTo('users.index', 'updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirectTo('users.index', 'deleted');
    }

    public function updateProfile(Request $request)
    {
        $user = User::find(auth()->id());

        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . ($user->id ?? 'NULL'),
            'email' => 'required|email|unique:users,email,' . ($user->id ?? 'NULL'),
            'password' => 'nullable|min:8|confirmed'
        ]);

        $validator = Validator::make($request->all(), [
            'password' => 'nullable|min:8|confirmed'
        ]);

        if ($validator->fails()) {
            toast($validator->messages(), 'error');
            return redirect()->back();
        }

        $data = $request->except('role');
        if (isset($request->password)) {
            $data['password'] = bcrypt($request->password);
        } else {
            unset($data['password']);
        }
        $user->update($data);

        toast('Profile successfully!', 'success');
        return redirect()->back();
    }
}
