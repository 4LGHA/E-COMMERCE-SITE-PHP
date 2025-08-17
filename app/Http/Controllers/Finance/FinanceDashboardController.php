<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FinanceDashboardController extends Controller
{
    /**
     * Display the finance dashboard.
     */
    public function index()
    {
        return view('finance.dashboard');
    }

    /**
     * Finance reports landing page.
     */
    public function reports()
    {
        return view('finance.reports.index');
    }

    /**
     * Earnings report page.
     */
    public function earningsReport(Request $request)
    {
        $data = [
            'generated_at' => now(),
            'range' => [$request->get('from'), $request->get('to')],
        ];

        return view('finance.reports.earnings', compact('data'));
    }

    /**
     * Payouts report page.
     */
    public function payoutsReport(Request $request)
    {
        $data = [
            'generated_at' => now(),
        ];

        return view('finance.reports.payouts', compact('data'));
    }

    /**
     * Transactions report page.
     */
    public function transactionsReport(Request $request)
    {
        $data = [
            'generated_at' => now(),
        ];

        return view('finance.reports.transactions', compact('data'));
    }

    /**
     * Payout management page.
     */
    public function payouts()
    {
        $payouts = collect(); // placeholder collection
        $summary = [];

        return view('finance.payouts.index', compact('payouts', 'summary'));
    }

    /**
     * Trigger payouts processing (placeholder implementation).
     */
    public function processPayouts(Request $request)
    {
        return back()->with('status', 'Payout processing triggered (placeholder).');
    }

    /**
     * Approve a specific payout (placeholder implementation).
     */
    public function approvePayout(Request $request, $payout)
    {
        return back()->with('status', "Payout {$payout} approved (placeholder).");
    }
}

