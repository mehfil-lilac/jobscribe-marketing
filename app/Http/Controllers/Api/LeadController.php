<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\Industry;
use App\Models\Location;
use App\Models\LeadSource;
use App\Models\LeadStatusLog;

class LeadController extends Controller
{
    public function masterData()
    {
        return response()->json([
            'industries' => Industry::all(),
            'locations' => Location::all(),
            'lead_sources' => LeadSource::all(),
            'lead_statuses' => \App\Models\LeadStatus::all(),
            'franchises' => \App\Models\Franchise::all(),
            'executives' => \App\Models\User::whereDoesntHave('roles', function($q) {
                $q->whereIn('name', ['Super Admin', 'superadmin', 'Franchise Partner']);
            })->get(),
        ]);
    }

    public function index(Request $request)
    {
        $query = Lead::with(['addedBy', 'franchise'])->orderBy('created_at', 'desc');

        if (!\Illuminate\Support\Facades\Auth::user()->hasAnyRole(['Super Admin', 'superadmin'])) {
            if (\Illuminate\Support\Facades\Auth::user()->hasRole('Franchise Partner')) {
                $query->where('franchise_id', \Illuminate\Support\Facades\Auth::user()->franchise_id);
            } else {
                $query->where('added_by', \Illuminate\Support\Facades\Auth::id());
            }
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('franchise_id') && \Illuminate\Support\Facades\Auth::user()->hasAnyRole(['Super Admin', 'superadmin'])) {
            $query->where('franchise_id', $request->franchise_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        }

        $leads = $query->paginate(10);
        return response()->json($leads);
    }

    public function exportExcel(Request $request)
    {
        $query = Lead::query()->orderBy('created_at', 'desc');

        if (!\Illuminate\Support\Facades\Auth::user()->hasAnyRole(['Super Admin', 'superadmin'])) {
            $query->where('added_by', \Illuminate\Support\Facades\Auth::id());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        }

        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\LeadsExport($query), 'leads.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = Lead::query()->orderBy('created_at', 'desc');

        if (!\Illuminate\Support\Facades\Auth::user()->hasAnyRole(['Super Admin', 'superadmin'])) {
            $query->where('added_by', \Illuminate\Support\Facades\Auth::id());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        }

        $leads = $query->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.leads_pdf', compact('leads'))->setPaper('a4', 'landscape');
        return $pdf->download('leads.pdf');
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
            'lead_source' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'website' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'contact_person_name' => 'nullable|string|max:255',
            'contact_person_phone' => 'nullable|string|max:20',
            'contact_person_address' => 'nullable|string',
            'status' => 'required|string|max:50',
            // removed added_by from validation, will inject it
        ]);

        $data = $request->all();
        $user = \Illuminate\Support\Facades\Auth::user();
        $assignedUserId = $user->id;
        
        $matchedRegionId = null;
        
        if (!empty($request->location)) {
            // 1. First attempt to geocode and check polygons
            $point = $this->geocodeLocation($request->location);

            if ($point) {
                // Fetch all regions with coordinates
                $regions = \App\Models\Region::whereNotNull('coordinates')->get();
                foreach ($regions as $region) {
                    $feature = $region->coordinates;
                    if (isset($feature['geometry']['type']) && $feature['geometry']['type'] === 'Polygon') {
                        $polygon = $feature['geometry']['coordinates'];
                        if ($this->pointInPolygon($point, $polygon)) {
                            $matchedRegionId = $region->id;
                            break;
                        }
                    }
                }
            }

            // 2. Fallback to legacy exact-match location mapping
            if (!$matchedRegionId) {
                $locationRecord = \App\Models\Location::where('name', $request->location)->first();
                if ($locationRecord && $locationRecord->region_id) {
                    $matchedRegionId = $locationRecord->region_id;
                }
            }
        }
        
        if ($user->hasRole('Franchise Partner')) {
            // Franchise is creating it: Always assign to them
            $data['franchise_id'] = $user->franchise_id;
            $data['is_out_of_region'] = false;
            
            // Check if out of region: If they provided a location, and it doesn't match THEIR region
            if (!empty($request->location) && $user->franchise && $user->franchise->region_id !== $matchedRegionId) {
                $data['is_out_of_region'] = true;
            }
        } elseif ($user->hasAnyRole(['Super Admin', 'superadmin'])) {
            // Super Admin auto-assign based on location
            if ($matchedRegionId) {
                $franchise = \App\Models\Franchise::where('region_id', $matchedRegionId)->where('is_active', true)->first();
                if ($franchise) {
                    $assignedUserId = null;
                    $data['franchise_id'] = $franchise->id;
                } else {
                    $execUser = \App\Models\User::where('region_id', $matchedRegionId)->inRandomOrder()->first();
                    if ($execUser) {
                        $assignedUserId = $execUser->id;
                    }
                }
            }
            
            // Leave unassigned if super admin and no match
            if ($assignedUserId === $user->id) {
                $assignedUserId = null;
            }
        }

        $data['added_by'] = $assignedUserId;

        $lead = Lead::create($data);

        LeadStatusLog::create([
            'lead_id' => $lead->id,
            'new_status' => $lead->status,
            'comment' => 'Initial lead creation',
            'changed_by' => \Illuminate\Support\Facades\Auth::id(),
        ]);

        return response()->json(['message' => 'Lead created successfully', 'lead' => $lead->load('addedBy')]);
    }

    public function storePublic(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'industry' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'location' => 'nullable|string|max:255',
            'message' => 'nullable|string',
            'source' => 'nullable|string|max:255'
        ]);

        $assignedUserId = null;
        
        // 1. First attempt to geocode and check polygons
        $point = $this->geocodeLocation($request->location);
        $matchedRegionId = null;

        if ($point) {
            $regions = \App\Models\Region::whereNotNull('coordinates')->get();
            foreach ($regions as $region) {
                $feature = $region->coordinates;
                if (isset($feature['geometry']['type']) && $feature['geometry']['type'] === 'Polygon') {
                    $polygon = $feature['geometry']['coordinates'];
                    if ($this->pointInPolygon($point, $polygon)) {
                        $matchedRegionId = $region->id;
                        break;
                    }
                }
            }
        }

        // 2. Fallback to legacy exact-match location mapping
        if (!$matchedRegionId && !empty($request->location)) {
            $locationRecord = \App\Models\Location::where('name', $request->location)->first();
            if ($locationRecord && $locationRecord->region_id) {
                $matchedRegionId = $locationRecord->region_id;
            }
        }

        $assignedFranchiseId = null;
        // 3. If a region is matched, find a franchise or user
        if ($matchedRegionId) {
            $franchise = \App\Models\Franchise::where('region_id', $matchedRegionId)->where('is_active', true)->first();
            if ($franchise) {
                $assignedFranchiseId = $franchise->id;
            } else {
                $user = \App\Models\User::where('region_id', $matchedRegionId)->inRandomOrder()->first();
                if ($user) {
                    $assignedUserId = $user->id;
                }
            }
        }
        
        // Removed final fallback to super admin so it stays unassigned

        $lead = Lead::create([
            'company_name' => $request->company_name,
            'phone' => $request->phone,
            'industry' => $request->industry,
            'location' => $request->location,
            'contact_person_name' => $request->email,
            'address' => $request->message,
            'lead_source' => $request->source ?? 'API Web Form',
            'status' => 'New',
            'added_by' => $assignedUserId,
            'franchise_id' => $assignedFranchiseId,
        ]);

        LeadStatusLog::create([
            'lead_id' => $lead->id,
            'new_status' => 'New',
            'comment' => 'Lead received via public API',
            'changed_by' => null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Lead submitted successfully',
            'data' => [
                'id' => $lead->id,
                'reference_id' => 'L-' . str_pad($lead->id, 5, '0', STR_PAD_LEFT)
            ]
        ], 201);
    }

    public function update(Request $request, Lead $lead)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        if (!$user->hasAnyRole(['Super Admin', 'superadmin'])) {
            if ($user->hasRole('Franchise Partner') && $lead->franchise_id !== $user->franchise_id) {
                return response()->json(['message' => 'Unauthorized access.'], 403);
            } elseif (!$user->hasRole('Franchise Partner') && $lead->added_by !== $user->id) {
                return response()->json(['message' => 'Unauthorized access.'], 403);
            }
        }

        $request->validate([
            'company_name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
            'lead_source' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'whatsapp' => 'nullable|string|max:20',
            'website' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'contact_person_name' => 'nullable|string|max:255',
            'contact_person_phone' => 'nullable|string|max:20',
            'contact_person_address' => 'nullable|string',
            'status' => 'required|string|max:50',
            'comment' => 'nullable|string',
            'franchise_id' => 'nullable|exists:franchises,id',
            'added_by' => 'nullable|exists:users,id',
        ]);

        $oldStatus = $lead->status;
        $oldFranchiseId = $lead->franchise_id;
        $oldAddedBy = $lead->added_by;
        
        $updateData = $request->except(['changed_by', 'comment']);
        
        if (!$user->hasAnyRole(['Super Admin', 'superadmin'])) {
            unset($updateData['franchise_id']);
            unset($updateData['added_by']);
        }
        
        // Re-calculate is_out_of_region if location changed
        if (array_key_exists('location', $updateData) && $updateData['location'] !== $lead->location) {
            $matchedRegionId = null;
            if (!empty($updateData['location'])) {
                $point = $this->geocodeLocation($updateData['location']);
                if ($point) {
                    $regions = \App\Models\Region::whereNotNull('coordinates')->get();
                    foreach ($regions as $region) {
                        $feature = $region->coordinates;
                        if (isset($feature['geometry']['type']) && $feature['geometry']['type'] === 'Polygon') {
                            $polygon = $feature['geometry']['coordinates'];
                            if ($this->pointInPolygon($point, $polygon)) {
                                $matchedRegionId = $region->id;
                                break;
                            }
                        }
                    }
                }
                if (!$matchedRegionId) {
                    $locationRecord = \App\Models\Location::where('name', $updateData['location'])->first();
                    if ($locationRecord && $locationRecord->region_id) {
                        $matchedRegionId = $locationRecord->region_id;
                    }
                }
            }

            // Determine effective franchise_id
            $effectiveFranchiseId = $updateData['franchise_id'] ?? $lead->franchise_id;
            
            if ($effectiveFranchiseId) {
                $franchise = \App\Models\Franchise::find($effectiveFranchiseId);
                if ($franchise && $franchise->region_id !== $matchedRegionId) {
                    $updateData['is_out_of_region'] = true;
                } else {
                    $updateData['is_out_of_region'] = false;
                }
            } else {
                $updateData['is_out_of_region'] = false;
            }
        }
        
        $lead->update($updateData);

        if ($oldStatus !== $lead->status) {
            LeadStatusLog::create([
                'lead_id' => $lead->id,
                'old_status' => $oldStatus,
                'new_status' => $lead->status,
                'comment' => $request->comment,
                'changed_by' => \Illuminate\Support\Facades\Auth::id(),
            ]);
        } elseif ($oldFranchiseId !== $lead->franchise_id) {
            $franchiseName = $lead->franchise_id ? \App\Models\Franchise::find($lead->franchise_id)->name : 'Internal Team';
            LeadStatusLog::create([
                'lead_id' => $lead->id,
                'old_status' => $lead->status,
                'new_status' => $lead->status,
                'comment' => 'Assigned lead to ' . $franchiseName,
                'changed_by' => \Illuminate\Support\Facades\Auth::id(),
            ]);
        } elseif ($oldAddedBy !== $lead->added_by) {
            $execName = $lead->added_by ? \App\Models\User::find($lead->added_by)->name : 'Unassigned';
            LeadStatusLog::create([
                'lead_id' => $lead->id,
                'old_status' => $lead->status,
                'new_status' => $lead->status,
                'comment' => 'Assigned lead to Executive: ' . $execName,
                'changed_by' => \Illuminate\Support\Facades\Auth::id(),
            ]);
        }

        return response()->json(['message' => 'Lead updated successfully', 'lead' => $lead->load(['addedBy', 'franchise'])]);
    }

    public function show(Lead $lead)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        if (!$user->hasAnyRole(['Super Admin', 'superadmin'])) {
            if ($user->hasRole('Franchise Partner') && $lead->franchise_id !== $user->franchise_id) {
                return response()->json(['message' => 'Unauthorized access.'], 403);
            } elseif (!$user->hasRole('Franchise Partner') && $lead->added_by !== $user->id) {
                return response()->json(['message' => 'Unauthorized access.'], 403);
            }
        }

        $lead->load(['addedBy', 'franchise', 'statusLogs.changedBy']);
        return response()->json(['lead' => $lead]);
    }

    public function destroy(Lead $lead)
    {
        if (!\Illuminate\Support\Facades\Auth::user()->hasAnyRole(['Super Admin', 'superadmin'])) {
            return response()->json(['message' => 'Only administrators can delete leads.'], 403);
        }

        $lead->delete();
        return response()->json(['message' => 'Lead deleted successfully']);
    }

    private function geocodeLocation($locationStr)
    {
        if (empty($locationStr)) return null;

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'User-Agent' => 'JobscribeMarketingCRM/1.0'
            ])->get('https://nominatim.openstreetmap.org/search', [
                'q' => $locationStr,
                'format' => 'json',
                'limit' => 1
            ]);

            if ($response->successful() && !empty($response->json())) {
                $data = $response->json()[0];
                return [floatval($data['lon']), floatval($data['lat'])];
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Geocoding failed: ' . $e->getMessage());
        }
        
        return null;
    }

    private function pointInPolygon($point, $polygon)
    {
        $x = $point[0];
        $y = $point[1];
        $inside = false;
        
        $ring = $polygon[0] ?? []; // Assume single ring GeoJSON
        
        for ($i = 0, $j = count($ring) - 1; $i < count($ring); $j = $i++) {
            $xi = $ring[$i][0];
            $yi = $ring[$i][1];
            $xj = $ring[$j][0];
            $yj = $ring[$j][1];
            
            $intersect = (($yi > $y) != ($yj > $y))
                && ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi);
            if ($intersect) {
                $inside = !$inside;
            }
        }
        
        return $inside;
    }
}
