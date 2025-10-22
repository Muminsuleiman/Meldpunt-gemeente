<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Category;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Report::with('category');

        // Search by ID
        if ($request->has('search') && $request->search) {
            $query->where('id', $request->search);
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category_id', $request->category);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $reports = $query->latest()->paginate(15);
        $recentReports = Report::with('category')->latest()->take(5)->get();
        $categories = Category::all();
        
        // Statistics
        $totalReports = Report::count();
        $openReports = Report::where('status', 'open')->count();
        $inProgressReports = Report::where('status', 'in_progress')->count();
        $resolvedReports = Report::where('status', 'resolved')->count();

        return view('admin.dashboard', compact(
            'reports', 
            'recentReports', 
            'categories',
            'totalReports',
            'openReports',
            'inProgressReports',
            'resolvedReports'
        ));
    }

    public function map()
    {
        $reports = Report::with('category')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        return view('admin.map', compact('reports'));
    }
}
