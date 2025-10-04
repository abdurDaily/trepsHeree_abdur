<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Support\Str;

use App\Models\User;
use App\Models\Blog\Blog;
use App\Models\Order\Order;
use Illuminate\Http\Request;
use App\Models\Message\Message;
use App\Models\Visitor\Visitor;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use App\Models\ApplicantDocuments\ApplicantDocument;

class HomeController extends Controller
{
    // Dashboard page


    public function index()
    {
        $user = Auth::user();
        $documents = ApplicantDocument::firstOrCreate(['user_id' => $user->id]);

        $stats = [
            'blogs'          => Blog::count(),
            'messages'       => Message::count(),
            'orders'         => Order::count(),
            'visaApplicants' => User::where('status', 0)
                ->whereNull('remark')
                ->count(),
            'visitors'       => Visitor::count(), // Total visitors
        ];

        // Prepare monthly chart data
        $ordersData = [];
        $blogsData = [];
        $messagesData = [];
        $visaApplicantsData = [];
        $visitorsData = [];

        for ($month = 1; $month <= 12; $month++) {
            $ordersData[] = Order::whereMonth('created_at', $month)->count();
            $blogsData[] = Blog::whereMonth('created_at', $month)->count();
            $messagesData[] = Message::whereMonth('created_at', $month)->count();
            $visaApplicantsData[] = User::where('status', 0)
                ->whereNull('remark')
                ->whereMonth('created_at', $month)
                ->count();
            $visitorsData[] = Visitor::whereMonth('created_at', $month)->count();
        }

        return view('backend.index', compact(
            'user',
            'documents',
            'stats',
            'ordersData',
            'blogsData',
            'messagesData',
            'visaApplicantsData',
            'visitorsData' // pass to view
        ));
    }


    //* User Live Search
    //* User Live Search
    public function userLiveSearch(Request $request)
    {
        $query = $request->get('q');
        $roleId = $request->get('role_id');

        $usersQuery = User::query();

        // Only active/authenticated users
        $usersQuery->where('auth_status', 1);

        // Search by name or email
        if ($query) {
            $usersQuery->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                    ->orWhere('email', 'LIKE', "%{$query}%");
            });
        }

        // Exclude users who already have this role
        if ($roleId) {
            $usersQuery->whereDoesntHave('roles', function ($q) use ($roleId) {
                $q->where('id', $roleId);
            });
        }

        // Order by name
        $usersQuery->orderBy('name', 'asc');

        // Limit results
        $users = $usersQuery->take(30)->get();

        // Format for Select2
        $results = $users->map(function ($user) {
            return [
                'id' => $user->id,
                'text' => $user->name . ' (' . $user->email . ')',
                'name' => $user->name,
                'email' => $user->email,
            ];
        });

        return response()->json(['results' => $results]);
    }


    //* Assign User Role
    public function assignUsers(Request $request, Role $role)
    {
        $request->validate([
            'users' => 'required|array|min:1',
            'users.*' => 'exists:users,id'
        ]);

        try {
            DB::beginTransaction();

            $userIds = $request->input('users');
            $users = User::whereIn('id', $userIds)->get();

            $assignedCount = 0;
            $alreadyAssigned = [];
            $assignedUsers = [];

            foreach ($users as $user) {
                if (!$user->hasRole($role->name)) {
                    $user->assignRole($role->name);
                    $assignedCount++;
                    $assignedUsers[] = $user->name;
                } else {
                    $alreadyAssigned[] = $user->name;
                }
            }

            DB::commit();

            $message = $assignedCount . ' user(s) successfully assigned to ' . $role->name . ' role.';

            if (!empty($assignedUsers)) {
                $message .= ' Assigned users: ' . implode(', ', $assignedUsers) . '.';
            }

            if (!empty($alreadyAssigned)) {
                $message .= ' ' . count($alreadyAssigned) . ' user(s) already had this role: ' . implode(', ', $alreadyAssigned) . '.';
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'assigned_count' => $assignedCount,
                'already_assigned_count' => count($alreadyAssigned)
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('User assignment failed', [
                'role_id' => $role->id,
                'user_ids' => $userIds ?? [],
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to assign users: ' . $e->getMessage()
            ], 500);
        }
    }
    /**
     * Show role permissions page.
     */
    public function rolePermissions(Role $role)
    {
        $permissions = Permission::orderBy('name', 'asc')->get();
        $role->load('permissions');

        return view('backend.role_permission.roles.userPermission', compact('role', 'permissions'));
    }

    /**
     * Update role permissions.
     */
    public function updateRolePermissions(Request $request, Role $role)
    {
        if ($role->name == 'admin') {
            $message = "Can't update Admin permissions";
            return redirect()->back()->with('error', $message);
        }
        $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        try {
            DB::beginTransaction();

            $selectedPermissions = $request->input('permissions', []);

            if (!empty($selectedPermissions)) {
                $permissions = Permission::whereIn('id', $selectedPermissions)->pluck('name')->toArray();
                $role->syncPermissions($permissions);
                $grantedCount = count($permissions);
            } else {
                $role->syncPermissions([]);
                $grantedCount = 0;
            }

            $totalPermissions = Permission::count();

            Log::info('Role permissions updated', [
                'role' => $role->name,
                'permissions_granted' => $grantedCount,
                'total_permissions' => $totalPermissions,
                'admin_user' => auth()->user()->email
            ]);

            DB::commit();

            $message = "Permissions updated successfully. {$grantedCount} out of {$totalPermissions} permissions granted to {$role->name} role.";

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'granted_count' => $grantedCount,
                    'total_count' => $totalPermissions
                ]);
            }

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollback();



            $errorMessage = 'Failed to update permissions: ' . $e->getMessage();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }

            return redirect()->back()->with('error', $errorMessage);
        }
    }


    /**
     * Remove a user from a role.
     */
    public function removeUser(Role $role, User $user)
    {
        try {
            if (!$user->hasRole($role->name)) {
                return redirect()->back()
                    ->with('error', $user->name . ' does not have the ' . $role->name . ' role.');
            }

            // Prevent removing the last admin user
            if ($role->name === 'admin') {
                $adminCount = User::role('admin')->count();
                if ($adminCount <= 1) {
                    return redirect()->back()
                        ->with('error', 'Cannot remove the last admin user. There must be at least one admin.');
                }
            }

            // Prevent user from removing their own admin role
            if ($role->name === 'admin' && $user->id === auth()->id()) {
                return redirect()->back()
                    ->with('error', 'You cannot remove your own admin role.');
            }

            DB::beginTransaction();

            $user->removeRole($role->name);



            DB::commit();

            return redirect()->back()
                ->with('success', $user->name . ' has been removed from the ' . $role->name . ' role.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Failed to remove user: ' . $e->getMessage());
        }
    }

    //* User Roles

    function userRoles()
    {
        $roles = Role::all();
        return view('backend.role_permission.roles.index',  compact('roles'));
    }


    function assignUser($id)
    {
        $role = Role::find($id);
        return view('backend.role_permission.roles.userAssigned',  compact('role'));
    }



    // Profile + Image + Documents update
    public function updateProfileAndDocuments(Request $request)
    {
        $user = Auth::user();
        $documents = ApplicantDocument::firstOrCreate(['user_id' => $user->id]);

        $request->validate([
            'name'                 => 'required|string|max:255',
            'email'                => "required|email|unique:users,email,{$user->id}",
            'applicant_surname'    => 'nullable|string|max:255',
            'applicant_phone'      => 'nullable|string|max:20',
            'applicant_phone_alter' => 'nullable|string|max:20',
            'applicant_address'    => 'nullable|string|max:500',
            'remark'               => 'nullable|string|max:500',
            'profile_image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Update profile
        $user->update($request->only([
            'name',
            'email',
            'applicant_surname',
            'applicant_phone',
            'applicant_phone_alter',
            'applicant_address',
            'remark'
        ]));

        // Profile Image
        if ($request->hasFile('profile_image')) {
            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }
            $user->update([
                'profile_image' => $request->file('profile_image')->store('profile_images', 'public')
            ]);
        }

        // Documents
        $fileFields = [
            'passport_scanned_copy',
            'bank_statement',
            'bank_solvency_certificate',
            'hotel_booking_copy',
            'air_ticket_booking_copy',
            'previous_visa_copy',
            'marriage_certificate',
        ];

        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                if ($documents->$field) {
                    Storage::disk('public')->delete($documents->$field);
                }
                $documents->$field = $request->file($field)->store('applicant_documents', 'public');
            }
        }

        $documents->save();

        return back()->with('success', 'Profile and documents updated successfully!');
    }

    // Profile only
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => "required|email|unique:users,email,{$user->id}",
            'applicant_surname' => 'nullable|string|max:255',
            'applicant_phone'   => 'nullable|string|max:20',
            'applicant_phone_alter' => 'nullable|string|max:20',
            'applicant_address' => 'nullable|string|max:500',
            'remark'            => 'nullable|string|max:500',
        ]);

        $user->update($request->only([
            'name',
            'email',
            'applicant_surname',
            'applicant_phone',
            'applicant_phone_alter',
            'applicant_address',
            'remark'
        ]));

        return back()->with('success', 'Profile updated successfully!');
    }

    // Documents only
    public function updateDocuments(Request $request)
    {
        $fields = [
            'passport_scanned_copy',
            'bank_statement',
            'bank_solvency_certificate',
            'hotel_booking_copy',
            'air_ticket_booking_copy',
            'previous_visa_copy',
            'marriage_certificate',
        ];

        // Validate each file (max size 1 MB = 1024 KB)
        $rules = [];
        foreach ($fields as $field) {
            $rules[$field] = 'nullable|file|max:1024'; // max:1024 means 1024 KB
        }

        $request->validate($rules);

        $documents = ApplicantDocument::firstOrCreate(['user_id' => Auth::id()]);

        foreach ($fields as $field) {
            if ($request->hasFile($field)) {
                // Delete old file if exists
                if ($documents->$field) {
                    Storage::disk('public')->delete($documents->$field);
                }

                // Store new file
                $documents->$field = $request->file($field)->store('applicant_documents', 'public');
            }
        }

        $documents->save();

        return back()->with('success', 'Documents updated successfully!');
    }


    // Password update
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password'      => 'required',
            'new_password'          => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password does not match.']);
        }

        $user->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success', 'Password updated successfully!');
    }

    // Users management
    public function usersIndex()
    {
        return view('backend.role_permission.index', [
            'users' => User::where('status', 1)->get(),
            'roles' => Role::all(),
            'permissions' => Permission::all(),
        ]);
    }

    public function updateRolesPermissions(Request $request, User $user)
    {
        $user->syncRoles($request->roles ?? []);
        $user->syncPermissions($request->permissions ?? []);

        return redirect()->route('dashboard.users.index')->with('success', 'Roles & Permissions updated successfully!');
    }

    // Edit profile page
    public function editProfile()
    {
        return view('backend.profile.index', [
            'user' => Auth::user(),
            'documents' => ApplicantDocument::firstOrCreate(['user_id' => Auth::id()])
        ]);
    }



    //* STORE ROLE
    public function storeRole(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name|max:255',
        ]);

        Role::create([
            'name' => Str::slug($request->name, '_'), // store in slug format
            'guard_name' => 'web',
        ]);

        return redirect()->back()->with('success', 'Role added successfully!');
    }
}
