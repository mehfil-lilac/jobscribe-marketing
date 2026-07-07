<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class StaffController extends Controller
{
    public function index()
    {
        $staffs = User::with(['roles', 'designation', 'region'])->get();
        return response()->json(['staffs' => $staffs]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'designation_id' => 'nullable|exists:designations,id',
            'region_id' => 'nullable|exists:regions,id',
            'franchise_id' => 'nullable|exists:franchises,id',
            'password' => 'required|string|min:8',
            'roles' => 'array'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'designation_id' => $request->designation_id,
            'region_id' => $request->region_id,
            'franchise_id' => $request->franchise_id,
            'password' => Hash::make($request->password),
        ]);

        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        }

        return response()->json(['message' => 'Staff created successfully', 'staff' => $user->load(['roles', 'designation'])]);
    }

    public function update(Request $request, User $staff)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $staff->id,
            'phone' => 'nullable|string|max:20',
            'designation_id' => 'nullable|exists:designations,id',
            'region_id' => 'nullable|exists:regions,id',
            'franchise_id' => 'nullable|exists:franchises,id',
            'password' => 'nullable|string|min:8',
            'roles' => 'array'
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'designation_id' => $request->designation_id,
            'region_id' => $request->region_id,
            'franchise_id' => $request->franchise_id,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $staff->update($data);

        if ($request->has('roles')) {
            if ($staff->email === 'admin@jobscribe.com') {
                $staff->syncRoles(array_unique(array_merge($request->roles, ['superadmin'])));
            } else {
                $staff->syncRoles($request->roles);
            }
        }

        return response()->json(['message' => 'Staff updated successfully', 'staff' => $staff->load(['roles', 'designation'])]);
    }

    public function destroy(User $staff)
    {
        if ($staff->email === 'admin@jobscribe.com') {
            return response()->json(['message' => 'Cannot delete superadmin'], 403);
        }
        
        $staff->delete();
        
        return response()->json(['message' => 'Staff deleted successfully']);
    }
}
