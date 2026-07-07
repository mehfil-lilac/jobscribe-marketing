<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Franchise;
use App\Models\Region;
use App\Models\User;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\FranchiseApprovedMail;

class FranchiseController extends Controller
{
    public function index()
    {
        return response()->json(Franchise::with('region')->orderBy('created_at', 'desc')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:franchises,email',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'region_id' => 'nullable|exists:regions,id',
            'is_active' => 'boolean',
            'onboarding_status' => 'nullable|string|max:255',
            'photo' => 'nullable|string',
            'agreement_document' => 'nullable|string'
        ]);

        $franchise = Franchise::create($validated);
        return response()->json(['message' => 'Franchise created successfully', 'franchise' => $franchise->load('region')]);
    }

    public function show(Franchise $franchise)
    {
        return response()->json(['franchise' => $franchise->load('region', 'users')]);
    }

    public function update(Request $request, Franchise $franchise)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['nullable', 'email', 'max:255', Rule::unique('franchises')->ignore($franchise->id)],
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'region_id' => 'nullable|exists:regions,id',
            'is_active' => 'boolean',
            'onboarding_status' => 'nullable|string|max:255',
            'photo' => 'nullable|string',
            'agreement_document' => 'nullable|string'
        ]);

        $franchise->update($validated);
        return response()->json(['message' => 'Franchise updated successfully', 'franchise' => $franchise->load('region')]);
    }

    public function destroy(Franchise $franchise)
    {
        $franchise->delete();
        return response()->json(['message' => 'Franchise deleted successfully']);
    }

    public function requestFranchise(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:franchises,email',
            'phone' => 'required|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'desired_region' => 'nullable|string|max:255',
        ]);

        $franchise = Franchise::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'whatsapp' => $validated['whatsapp'] ?? null,
            'address' => $validated['address'] ?? null,
            'desired_region' => $validated['desired_region'] ?? null,
            'is_active' => false,
            'onboarding_status' => 'Approval Pending'
        ]);

        return response()->json(['message' => 'Franchise request submitted successfully', 'franchise' => $franchise]);
    }

    public function approve(Request $request, Franchise $franchise)
    {
        $request->validate([
            'region_id' => 'required|exists:regions,id'
        ]);

        if ($franchise->onboarding_status !== 'Approval Pending') {
            return response()->json(['message' => 'Franchise is not pending approval.'], 400);
        }

        // Assign Region
        $franchise->region_id = $request->region_id;
        $franchise->onboarding_status = 'Agreement Pending';
        $franchise->save();

        // Create User Account
        $password = 'password';
        $user = User::create([
            'name' => $franchise->name,
            'email' => $franchise->email,
            'password' => Hash::make($password),
            'franchise_id' => $franchise->id,
        ]);

        $user->assignRole('Franchise Partner');

        // Send Email
        Mail::to($franchise->email)->send(new FranchiseApprovedMail($franchise, $password));

        return response()->json([
            'message' => 'Franchise approved and user account created.',
            'franchise' => $franchise->load('region')
        ]);
    }
}
