<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Storage;

class SystemSettingController extends Controller
{
    public function getSettings()
    {
        $settings = SystemSetting::pluck('value', 'key');
        return response()->json($settings);
    }

    public function updateSettings(Request $request)
    {
        $data = $request->except(['franchise_blank_agreement_pdf_file']);

        // Handle File upload if present
        if ($request->hasFile('franchise_blank_agreement_pdf_file')) {
            $file = $request->file('franchise_blank_agreement_pdf_file');
            $path = $file->store('public/documents');
            $data['franchise_blank_agreement_pdf'] = Storage::url($path);
        }

        foreach ($data as $key => $value) {
            SystemSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return response()->json(['message' => 'Settings updated successfully']);
    }
}
