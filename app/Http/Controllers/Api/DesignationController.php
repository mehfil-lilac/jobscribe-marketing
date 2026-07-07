<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Designation;

class DesignationController extends Controller
{
    public function index()
    {
        return response()->json(['designations' => Designation::all()]);
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|unique:designations,name']);
        $designation = Designation::create(['name' => $request->name]);
        return response()->json(['message' => 'Designation created successfully', 'designation' => $designation]);
    }

    public function update(Request $request, Designation $designation)
    {
        $request->validate(['name' => 'required|string|unique:designations,name,' . $designation->id]);
        $designation->update(['name' => $request->name]);
        return response()->json(['message' => 'Designation updated successfully', 'designation' => $designation]);
    }

    public function destroy(Designation $designation)
    {
        $designation->delete();
        return response()->json(['message' => 'Designation deleted successfully']);
    }
}
