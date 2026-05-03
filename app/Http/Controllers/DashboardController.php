<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── KPI Cards ────────────────────────────────────────────────────────
        $totalKwInstalled = Project::completed()->sum('actual_kw') ?: Project::completed()->sum('estimated_kw');
        $paidRevenue      = Invoice::where('status', 'paid')->sum('total_amount');
        $activeProjects   = Project::active()->count();
        $overdueInvoices  = Invoice::overdue()->count();

        // ── Pipeline ─────────────────────────────────────────────────────────
        $pipeline = Project::with('customer')
            ->active()
            ->latest()
            ->take(6)
            ->get();

        // ── Monthly kW chart (last 6 months) ─────────────────────────────────
        $monthlyKw = Project::completed()
            ->where('completion_date', '>=', now()->subMonths(6))
            ->selectRaw("DATE_FORMAT(completion_date, '%Y-%m') as month, SUM(actual_kw) as kw")
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('kw', 'month')
            ->toArray();

        // ── Overdue invoices ─────────────────────────────────────────────────
        $overdueList = Invoice::overdue()
            ->with(['customer', 'project'])
            ->latest('due_date')
            ->take(5)
            ->get();

        // ── Inventory alerts ─────────────────────────────────────────────────
        $inventoryByCategory = Product::selectRaw('category, SUM(stock_quantity) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $lowStockItems = Product::lowStock()->count();

        // ── Recent activity ──────────────────────────────────────────────────
        $recentProjects = Project::with('customer')->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'totalKwInstalled',
            'paidRevenue',
            'activeProjects',
            'overdueInvoices',
            'pipeline',
            'monthlyKw',
            'overdueList',
            'inventoryByCategory',
            'lowStockItems',
            'recentProjects'
        ));
    }
}
