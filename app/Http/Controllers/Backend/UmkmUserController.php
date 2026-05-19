<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\UmkmUser;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

class UmkmUserController extends Controller
{
    public function index()
    {
        $users = User::forUmkm()->where('type', 'umkm')->with('umkm')->orderBy('umkm_id')->paginate(20);

        $title = 'Delete user!';
        $text = "Are you sure you want to delete?";
        confirmDelete($title, $text);

        return beView('umkm.users.index', compact('users'));
    }

    public function create()
    {
        $umkms = Umkm::select('id', 'name')->orderBy('name')->where("status", 'Active')->get();

        return beView('umkm.users.create', compact('umkms'));
    }

    public function store(Request $request)
    {
        $user = Auth::guard('web')->user();

        $rules = [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:umkm_users,email',
            'username' => 'required|string|max:50|unique:umkm_users,username',
            'password' => 'required|string|min:6|confirmed',
            'image'    => 'nullable|image|max:2048',
            'status'   => 'required|in:Active,Inactive',
        ];

        if ($user->type === 'admin') {
            $rules['umkm_id'] = 'required|exists:umkms,id';
        }

        $validated = $request->validate($rules);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('umkm_users', 'public');
        }

        $validated['password'] = Hash::make($validated['password']);
        $validated['type'] = 'umkm';
        $validated['umkm_id'] = $request->umkm_id ?? $user->umkm_id;
        
        $user = User::create($validated);

        $role = Role::find(4);
        $user->assignRole($role);

        return redirectTo('umkm-users.index', 'saved');
    }

    public function show(UmkmUser $umkmUser)
    {
        return beView('umkm.users.show', compact('umkmUser'));
    }

    public function edit(string $id)
    {
        $umkmUser = User::where('type', 'umkm')->where('id', $id)->first();
        $umkms = Umkm::select('id', 'name')->orderBy('name')->get();

        return beView('umkm.users.edit', compact('umkmUser', 'umkms'));
    }

    public function update(Request $request, string $id)
    {
        $umkmUser = User::where('type', 'umkm')->where('id', $id)->first();

        $validated = $request->validate([
            // 'umkm_id'  => 'required|exists:umkms,id',
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:umkm_users,email,' . $umkmUser->id,
            'username' => 'required|string|max:50|unique:umkm_users,username,' . $umkmUser->id,
            'password' => 'nullable|string|min:6|confirmed',
            'image'    => 'nullable|image|max:2048',
            'status'   => 'required|in:Active,Inactive',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        if ($request->hasFile('image')) {
            // hapus file lama jika ada
            if ($umkmUser->image && Storage::disk('public')->exists($umkmUser->image)) {
                Storage::disk('public')->delete($umkmUser->image);
            }
            $validated['image'] = $request->file('image')->store('umkm_users', 'public');
        }

        $umkmUser->update($validated);

        return redirectTo('umkm-users.index', 'updated');
    }

    public function destroy(UmkmUser $umkmUser)
    {
        try {
            if ($umkmUser->image && Storage::disk('public')->exists($umkmUser->image)) {
                Storage::disk('public')->delete($umkmUser->image);
            }

            $umkmUser->delete();
        } catch (Exception $e) {
            return redirectTo('umkm-users.index', 'error', tr('set_to_inactive_desc'));
        }

        return redirectTo('umkm-users.index', 'deleted');
    }
}
