<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $recentReports = Report::with('category')->latest()->take(6)->get();
        $totalReports = Report::count();
        $openReports = Report::where('status', 'open')->count();
        $resolvedReports = Report::where('status', 'resolved')->count();

        return view('home', compact('categories', 'recentReports', 'totalReports', 'openReports', 'resolvedReports'));
    }
}
