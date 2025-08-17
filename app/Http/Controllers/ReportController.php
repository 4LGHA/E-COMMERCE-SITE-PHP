<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Admin Reports landing page.
     */
    public function adminReports(Request $request)
    {
        // You can populate $summary with real metrics later
        $summary = [
            'generated_at' => now(),
        ];

        return view('admin.reports.index', compact('summary'));
    }

    /**
     * Revenue report for admins.
     */
    public function revenueReport(Request $request)
    {
        // Placeholder data structure; hook to real data later
        $data = [
            'range' => [$request->get('from'), $request->get('to')],
        ];

        return view('admin.reports.revenue', compact('data'));
    }

    /**
     * Vendor performance report for admins.
     */
    public function vendorReport(Request $request)
    {
        // Placeholder; provide real aggregations later
        $vendors = collect();

        return view('admin.reports.vendors', compact('vendors'));
    }
}

