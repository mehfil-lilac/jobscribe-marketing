<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Region;

class RegionController extends Controller
{
    public function index()
    {
        return response()->json([
            'regions' => Region::with('locations')->get(),
            'locations' => \App\Models\Location::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:regions,name|max:255',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'exists:locations,id',
            'coordinates' => 'nullable|array'
        ]);
        $region = Region::create([
            'name' => $request->name,
            'coordinates' => $request->coordinates
        ]);
        
        if ($request->has('location_ids')) {
            \App\Models\Location::whereIn('id', $request->location_ids)->update(['region_id' => $region->id]);
        }
        
        return response()->json(['message' => 'Region created successfully', 'region' => $region->load('locations')]);
    }

    public function show(Region $region)
    {
        return response()->json(['region' => $region->load('locations')]);
    }

    public function update(Request $request, Region $region)
    {
        $request->validate([
            'name' => 'required|string|unique:regions,name,'.$region->id.'|max:255',
            'location_ids' => 'nullable|array',
            'location_ids.*' => 'exists:locations,id',
            'coordinates' => 'nullable|array'
        ]);
        
        $region->update([
            'name' => $request->name,
            'coordinates' => $request->coordinates
        ]);
        
        if ($request->has('location_ids')) {
            // First detach any existing locations
            \App\Models\Location::where('region_id', $region->id)->update(['region_id' => null]);
            // Then attach new ones
            if (count($request->location_ids) > 0) {
                \App\Models\Location::whereIn('id', $request->location_ids)->update(['region_id' => $region->id]);
            }
        }
        
        return response()->json(['message' => 'Region updated successfully', 'region' => $region->load('locations')]);
    }

    public function destroy(Region $region)
    {
        $region->delete();
        return response()->json(['message' => 'Region deleted successfully']);
    }
}
