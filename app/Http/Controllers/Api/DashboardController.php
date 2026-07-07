<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Lead;

class DashboardController extends Controller
{
    public function index()
    {
        $query = Lead::query();
        
        if (!\Illuminate\Support\Facades\Auth::user()->hasAnyRole(['Super Admin', 'superadmin'])) {
            if (\Illuminate\Support\Facades\Auth::user()->hasRole('Franchise Partner')) {
                $query->where('franchise_id', \Illuminate\Support\Facades\Auth::user()->franchise_id);
            } else {
                $query->where('added_by', \Illuminate\Support\Facades\Auth::id());
            }
        }

        $totalLeads = (clone $query)->count();
        $purchasedLeads = (clone $query)->whereIn('status', ['Purchased', 'Won'])->count();
        
        $activeLeads = (clone $query)->whereNotIn('status', ['Purchased', 'Won', 'Rejected', 'Not Interested', 'Lost'])->count();
        $rejectedLeads = (clone $query)->whereIn('status', ['Rejected', 'Not Interested', 'Lost'])->count();

        $recentLeads = (clone $query)->with('addedBy')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        $franchisePerformance = [];
        if (\Illuminate\Support\Facades\Auth::user()->hasAnyRole(['Super Admin', 'superadmin'])) {
            $franchisePerformance = \App\Models\Franchise::withCount([
                'leads',
                'leads as won_leads' => function ($q) {
                    $q->whereIn('status', ['Purchased', 'Won']);
                },
                'leads as active_leads' => function ($q) {
                    $q->whereNotIn('status', ['Purchased', 'Won', 'Rejected', 'Not Interested', 'Lost']);
                }
            ])->get();
        }

        // Data for charts
        $leadsByStatus = (clone $query)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->get();

        $leadsByDate = (clone $query)
            ->where('created_at', '>=', now()->subDays(14))
            ->selectRaw('DATE(created_at) as date, count(*) as count')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return response()->json([
            'total_leads' => $totalLeads,
            'purchased_leads' => $purchasedLeads,
            'active_leads' => $activeLeads,
            'rejected_leads' => $rejectedLeads,
            'recent_leads' => $recentLeads,
            'franchise_performance' => $franchisePerformance,
            'leads_by_status' => $leadsByStatus,
            'leads_by_date' => $leadsByDate,
        ]);
    }
}
