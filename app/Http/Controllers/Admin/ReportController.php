<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display reporting dashboard.
     */
    public function index()
    {
        // 1. Total Revenue
        $totalRevenue = Payment::sum('amount');

        // 2. Monthly Revenue (Current Month)
        $monthlyRevenue = Payment::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        // 3. Most Popular Services
        $popularServices = Service::withCount('appointments')
            ->orderBy('appointments_count', 'desc')
            ->take(5)
            ->get();

        // 4. Top Staff by Revenue (Estimated by appointments mostly, but let's do by Completed Appointments count for simplicity)
        $topStaff = Staff::withCount(['appointments' => function ($query) {
            $query->where('status', 'completed');
        }])
        ->orderBy('appointments_count', 'desc')
        ->take(5)
        ->get();

        // 5. Recent Transactions
        $recentPayments = Payment::with(['appointment.client'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.reports.index', compact(
            'totalRevenue', 
            'monthlyRevenue', 
            'popularServices', 
            'topStaff', 
            'recentPayments'
        ));
    }
}
