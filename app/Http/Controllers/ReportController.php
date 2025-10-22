<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('category')->latest()->paginate(10);
        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('reports.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'reporter_name' => 'required|string|max:255',
            'reporter_email' => 'required|email|max:255',
            'category_id' => 'required|exists:categories,id',
            'address' => 'required|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'reporter_name' => $request->reporter_name,
            'reporter_email' => $request->reporter_email,
            'category_id' => $request->category_id,
            'address' => $request->address,
            'status' => 'open',
            'user_id' => Auth::id() ?? 1,
        ];

        // Geocode address to get coordinates using Nominatim (OpenStreetMap)
        if ($request->address) {
            $address = urlencode($request->address . ', Netherlands');
            $url = "https://nominatim.openstreetmap.org/search?format=json&q={$address}&limit=1";
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Meldpunt Gemeente App');
            $response = curl_exec($ch);
            curl_close($ch);
            
            $result = json_decode($response, true);
            if (!empty($result)) {
                $data['latitude'] = $result[0]['lat'];
                $data['longitude'] = $result[0]['lon'];
            }
        }

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('reports', 'public');
            $data['image_path'] = $imagePath;
        }

        Report::create($data);

        return redirect()->route('home')->with('success', 'Melding succesvol ingediend!');
    }

    public function show(Report $report)
    {
        $report->load('category');
        return view('reports.show', compact('report'));
    }

    public function edit(Report $report)
    {
        $categories = Category::all();
        return view('reports.edit', compact('report', 'categories'));
    }

    public function update(Request $request, Report $report)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'reporter_name' => 'required|string|max:255',
            'reporter_email' => 'required|email|max:255',
            'category_id' => 'required|exists:categories,id',
            'address' => 'required|string|max:500',
            'status' => 'required|in:open,in_progress,resolved',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->only(['title', 'description', 'reporter_name', 'reporter_email', 'category_id', 'address', 'status']);

        // Geocode address if changed
        if ($request->address && $request->address != $report->address) {
            $address = urlencode($request->address . ', Netherlands');
            $url = "https://nominatim.openstreetmap.org/search?format=json&q={$address}&limit=1";
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Meldpunt Gemeente App');
            $response = curl_exec($ch);
            curl_close($ch);
            
            $result = json_decode($response, true);
            if (!empty($result)) {
                $data['latitude'] = $result[0]['lat'];
                $data['longitude'] = $result[0]['lon'];
            }
        }

        if ($request->hasFile('image')) {
            // Delete old image
            if ($report->image_path) {
                Storage::disk('public')->delete($report->image_path);
            }
            $imagePath = $request->file('image')->store('reports', 'public');
            $data['image_path'] = $imagePath;
        }

        $report->update($data);

        return redirect()->route('admin.dashboard')->with('success', 'Melding bijgewerkt!');
    }

    public function destroy(Report $report)
    {
        if ($report->image_path) {
            Storage::disk('public')->delete($report->image_path);
        }
        
        $report->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Melding verwijderd!');
    }
}
