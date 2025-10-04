<?php

namespace App\Http\Controllers\Backend\UserAdd;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class UserAddController extends Controller
{
    //* INDEX
    public function index()
    {

        return view('backend.users.index');
    }


    //* STORE USER
    public function storeUser(Request $request)
    {

        // Validation
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        try {
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->auth_status = 1;

            // Image Upload
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/users'), $filename);
                $user->profile_image = 'uploads/users/' . $filename;
            }
            $user->save();
            return redirect()->route('dashboard.user.add.show')->with('success', 'User created successfully ');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    //* SHOW USER 
    public function show(Request $request)
    {
        $query = User::where('auth_status', 1);

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%')
                ->orWhere('email', 'like', '%' . $request->search . '%');
        }

        $users = $query->latest()->paginate(10); 
        return view('backend.users.show', compact('users'));
    }


    //* EDIT FORM
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('backend.users.edit', compact('user'));
    }

    //* UPDATE USER
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Validation
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'old_password' => 'nullable|required_with:password',
            'password' => 'nullable|min:6|confirmed',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        try {
            $user->name = $request->name;
            $user->email = $request->email;

            // Handle password change
            if ($request->filled('password')) {
                if (!$request->filled('old_password')) {
                    return back()->withErrors(['old_password' => 'Old password is required to change password']);
                }
                if (!Hash::check($request->old_password, $user->password)) {
                    return back()->withErrors(['old_password' => 'Old password is incorrect']);
                }
                $user->password = Hash::make($request->password);
            }

            // Handle profile image
            if ($request->hasFile('image')) {
                if ($user->profile_image && file_exists(public_path($user->profile_image))) {
                    unlink(public_path($user->profile_image));
                }
                $file = $request->file('image');
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/users'), $filename);
                $user->profile_image = 'uploads/users/' . $filename;
            }

            $user->save();

            return redirect()->route('dashboard.user.add.show')->with('success', 'User updated successfully ✅');
        } catch (\Exception $e) {
            return back()->with('error', 'Update failed: ' . $e->getMessage());
        }
    }


    //* DELETE USER
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        try {
            // delete profile image if exists
            if ($user->profile_image && file_exists(public_path($user->profile_image))) {
                unlink(public_path($user->profile_image));
            }

            $user->delete();
            return back()->with('success', 'User deleted successfully ❌');
        } catch (\Exception $e) {
            return back()->with('error', 'Delete failed: ' . $e->getMessage());
        }
    }
}
