<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FranchiseOnboardingController extends Controller
{
    public function submitAgreement(Request $request)
    {
        $user = Auth::user()->load('franchise');
        
        if (!$user->franchise || $user->franchise->onboarding_status !== 'Agreement Pending') {
            return response()->json(['message' => 'Unauthorized or invalid status.'], 403);
        }

        $request->validate([
            'agreement_document_file' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:10240'
        ]);

        $file = $request->file('agreement_document_file');
        $path = $file->store('public/agreements');

        $user->franchise->agreement_document = \Illuminate\Support\Facades\Storage::url($path);
        $user->franchise->onboarding_status = 'Agreement Signed';
        $user->franchise->save();

        return response()->json(['message' => 'Agreement submitted.']);
    }

    public function completeTraining(Request $request)
    {
        $user = Auth::user()->load('franchise');
        
        if (!$user->franchise || $user->franchise->onboarding_status !== 'Training') {
            return response()->json(['message' => 'Unauthorized or invalid status.'], 403);
        }

        $user->franchise->onboarding_status = 'Active';
        $user->franchise->is_active = true;
        $user->franchise->save();

        return response()->json(['message' => 'Training completed and account active.']);
    }
}
