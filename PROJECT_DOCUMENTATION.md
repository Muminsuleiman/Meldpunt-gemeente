# 📋 Meldpunt Gemeente - Complete Project Documentation

## 🎯 PROJECT OVERVIEW

**Meldpunt Gemeente** is a citizen complaint/report management system for Dutch municipalities. It allows citizens to submit reports about local issues (broken streetlights, potholes, etc.) and admins to manage, track, and resolve them.

**Built with:** Laravel 12 (PHP framework)
**Database:** MySQL
**Frontend:** Blade Templates + Bootstrap 5
**Maps:** Leaflet (OpenStreetMap)

---

## 🏗️ MVC ARCHITECTURE EXPLAINED

### What is MVC?
MVC stands for **Model-View-Controller** - a software design pattern that separates an application into three components:

- **M (Model)** = Database & Data Logic
- **V (View)** = User Interface (HTML/CSS)
- **C (Controller)** = Business Logic & Request Handling

---

## 📁 PROJECT FILE STRUCTURE

```
Meldpunt-Gemeente/
│
├── app/                          ← Application Code
│   ├── Models/                   ← M: Database Models
│   │   ├── Report.php
│   │   ├── Category.php
│   │   └── User.php
│   │
│   ├── Http/
│   │   └── Controllers/          ← C: Business Logic
│   │       ├── ReportController.php
│   │       ├── AdminController.php
│   │       ├── HomeController.php
│   │       └── Auth/
│   │           └── LoginController.php
│   │
│   └── Providers/
│       └── AppServiceProvider.php
│
├── resources/
│   ├── views/                    ← V: User Interfaces
│   │   ├── layouts/
│   │   │   ├── app.blade.php     (Admin layout)
│   │   │   └── guest.blade.php   (Public layout)
│   │   ├── reports/
│   │   │   ├── index.blade.php   (List all)
│   │   │   ├── create.blade.php  (Submit form)
│   │   │   ├── show.blade.php    (View one)
│   │   │   └── edit.blade.php    (Edit report)
│   │   ├── admin/
│   │   │   ├── dashboard.blade.php
│   │   │   └── map.blade.php
│   │   ├── auth/
│   │   │   └── login.blade.php
│   │   └── home.blade.php
│   ├── css/
│   │   └── app.css               (Tailwind + Bootstrap)
│   └── js/
│       ├── app.js
│       └── bootstrap.js
│
├── routes/
│   └── web.php                   ← URL Mappings
│
├── database/
│   ├── migrations/               ← Database Schema
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2025_10_13_154555_create_categories_table.php
│   │   └── 2025_10_15_000000_create_reports_table.php
│   └── seeders/                  ← Sample Data
│       ├── DatabaseSeeder.php
│       ├── AdminUserSeeder.php
│       └── CategorySeeder.php
│
├── config/                       ← Configuration Files
│   ├── app.php
│   ├── auth.php
│   ├── cache.php
│   ├── database.php
│   ├── mail.php
│   └── session.php
│
├── public/
│   ├── index.php                 ← Entry Point
│   └── storage/                  (Uploaded files)
│
└── .env                          ← Environment Variables

```

---

## 🗄️ DATABASE MODELS (M = Model Layer)

### Location: `app/Models/`

#### 1. **Report.php** - Represents a citizen report
```php
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'title',              // Problem title
        'description',        // Detailed description
        'status',             // "open", "in_progress", "resolved"
        'category_id',        // Which category (FK)
        'reporter_name',      // Who reported it
        'reporter_email',     // Contact email
        'address',            // Physical location
        'latitude',           // GPS coordinate
        'longitude',          // GPS coordinate
        'image_path',         // Photo path
        'user_id',            // Admin who owns it (FK)
    ];

    // RELATIONSHIPS
    public function category()
    {
        return $this->belongsTo(Category::class);  // Report belongs to ONE Category
    }

    public function user()
    {
        return $this->belongsTo(User::class);      // Report belongs to ONE User
    }
}
```

**Database Table Structure:**
```sql
reports
├── id (Primary Key)
├── title (String)
├── description (Text)
├── reporter_name (String)
├── reporter_email (Email)
├── address (String)
├── latitude (Decimal 10,8)
├── longitude (Decimal 11,8)
├── image_path (String)
├── status (String: open, in_progress, resolved)
├── category_id (Foreign Key → categories.id)
├── user_id (Foreign Key → users.id)
├── created_at (Timestamp)
└── updated_at (Timestamp)
```

#### 2. **Category.php** - Report categories
```php
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];
}
```

**Seeded Categories:**
- Afval (Waste)
- Verlichting (Lighting)
- Verkeer (Traffic)
- Openbare ruimte (Public space)

#### 3. **User.php** - Admin users
```php
<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['name', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];
}
```

---

## 🎮 CONTROLLERS (C = Controller Layer)

### Location: `app/Http/Controllers/`

Controllers contain the business logic that processes requests and returns responses.

#### 1. **ReportController.php** - CRUD operations for reports

**Key Methods:**

**index()** - List all reports
```php
public function index()
{
    // Query reports with their categories
    $reports = Report::with('category')  // Eager load relationship
        ->latest()                       // Sort by newest first
        ->paginate(10);                  // Show 10 per page
    
    return view('reports.index', compact('reports'));
}

// Route: GET /reports
// View: resources/views/reports/index.blade.php
```

**create()** - Show form to create new report
```php
public function create()
{
    $categories = Category::all();  // Get all categories for dropdown
    return view('reports.create', compact('categories'));
}

// Route: GET /reports/create
// View: resources/views/reports/create.blade.php
```

**store()** - Save new report (from form submission)
```php
public function store(Request $request)
{
    // 1. VALIDATE input
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'reporter_name' => 'required|string|max:255',
        'reporter_email' => 'required|email|max:255',
        'category_id' => 'required|exists:categories,id',
        'address' => 'required|string|max:500',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // 2. PREPARE data
    $data = [
        'title' => $request->title,
        'description' => $request->description,
        'reporter_name' => $request->reporter_name,
        'reporter_email' => $request->reporter_email,
        'category_id' => $request->category_id,
        'address' => $request->address,
        'status' => 'open',  // Always start as open
        'user_id' => Auth::id() ?? 1,
    ];

    // 3. GEOCODE - Convert address to GPS coordinates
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

    // 4. HANDLE image upload
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('reports', 'public');
        $data['image_path'] = $imagePath;
    }

    // 5. SAVE to database
    Report::create($data);

    // 6. REDIRECT with success message
    return redirect()->route('home')
        ->with('success', 'Melding succesvol ingediend!');
}

// Route: POST /reports
```

**show()** - View single report
```php
public function show(Report $report)
{
    $report->load('category');  // Load relationship
    return view('reports.show', compact('report'));
}

// Route: GET /reports/{report}
// Laravel auto-injects Report by ID
```

**edit()** - Show edit form (admin only)
```php
public function edit(Report $report)
{
    $categories = Category::all();
    return view('reports.edit', compact('report', 'categories'));
}

// Route: GET /reports/{report}/edit
```

**update()** - Save changes (admin only)
```php
public function update(Request $request, Report $report)
{
    // Validate
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'category_id' => 'required|exists:categories,id',
        'address' => 'required|string|max:500',
        'status' => 'required|in:open,in_progress,resolved',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $data = $request->only(['title', 'description', 'category_id', 'address', 'status']);

    // Re-geocode if address changed
    if ($request->address && $request->address != $report->address) {
        // ... geocoding logic
    }

    // Handle new image
    if ($request->hasFile('image')) {
        if ($report->image_path) {
            Storage::disk('public')->delete($report->image_path);
        }
        $data['image_path'] = $request->file('image')
            ->store('reports', 'public');
    }

    $report->update($data);
    return redirect()->route('admin.dashboard')
        ->with('success', 'Melding bijgewerkt!');
}

// Route: PUT /reports/{report}
```

**destroy()** - Delete report (admin only)
```php
public function destroy(Report $report)
{
    if ($report->image_path) {
        Storage::disk('public')->delete($report->image_path);
    }
    $report->delete();
    
    return redirect()->route('admin.dashboard')
        ->with('success', 'Melding verwijderd!');
}

// Route: DELETE /reports/{report}
```

#### 2. **AdminController.php** - Admin dashboard

**dashboard()** - Show admin dashboard with stats
```php
public function dashboard(Request $request)
{
    $query = Report::with('category');

    // SEARCH - Filter by ID
    if ($request->has('search') && $request->search) {
        $query->where('id', $request->search);
    }

    // FILTER - Filter by category
    if ($request->has('category') && $request->category) {
        $query->where('category_id', $request->category);
    }

    // FILTER - Filter by status
    if ($request->has('status') && $request->status) {
        $query->where('status', $request->status);
    }

    // Get paginated results
    $reports = $query->latest()->paginate(15);
    $recentReports = Report::with('category')
        ->latest()
        ->take(5)
        ->get();
    $categories = Category::all();
    
    // CALCULATE STATISTICS
    $totalReports = Report::count();
    $openReports = Report::where('status', 'open')->count();
    $inProgressReports = Report::where('status', 'in_progress')->count();
    $resolvedReports = Report::where('status', 'resolved')->count();

    // PASS to view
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

// Route: GET /admin
```

**map()** - Show map of all reports
```php
public function map()
{
    // Get only reports with GPS coordinates
    $reports = Report::with('category')
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->get();

    return view('admin.map', compact('reports'));
}

// Route: GET /admin/map
```

#### 3. **HomeController.php** - Landing page

```php
public function index()
{
    $categories = Category::all();
    $recentReports = Report::with('category')
        ->latest()
        ->take(6)
        ->get();
    $totalReports = Report::count();
    $openReports = Report::where('status', 'open')->count();
    $resolvedReports = Report::where('status', 'resolved')->count();

    return view('home', compact(
        'categories',
        'recentReports',
        'totalReports',
        'openReports',
        'resolvedReports'
    ));
}

// Route: GET /
```

#### 4. **LoginController.php** - Authentication

```php
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials, $request->filled('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended(route('admin.dashboard'));
    }

    return back()->withErrors([
        'email' => 'De opgegeven inloggegevens zijn onjuist.',
    ])->onlyInput('email');
}

// Route: POST /login
```

---

## 🎨 VIEWS (V = View Layer)

### Location: `resources/views/`

Views are HTML templates that display data. Laravel uses **Blade** templating.

#### Key Views:

**layouts/app.blade.php** - Admin layout with navbar
```blade
<!DOCTYPE html>
<html lang="nl">
<head>
    <title>{{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <!-- Admin navbar -->
    </nav>
    
    <main>
        @yield('content')  <!-- Child view content -->
    </main>
    
    @stack('scripts')
</body>
</html>
```

**layouts/guest.blade.php** - Public layout (no navbar)

**reports/create.blade.php** - Submit report form
```blade
@extends('layouts.app')

@section('content')
<div class="container">
    <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="mb-3">
            <label for="title" class="form-label">Titel *</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Categorie *</label>
            <select name="category_id" id="category_id" class="form-select" required>
                <option value="">Selecteer een categorie</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Beschrijving *</label>
            <textarea name="description" id="description" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label for="reporter_name" class="form-label">Uw Naam *</label>
            <input type="text" name="reporter_name" id="reporter_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="reporter_email" class="form-label">Uw Email *</label>
            <input type="email" name="reporter_email" id="reporter_email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Adres Locatie *</label>
            <input type="text" name="address" id="address" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Foto (optioneel)</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-primary">Melding Indienen</button>
    </form>
</div>
@endsection
```

**reports/index.blade.php** - List all reports
```blade
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Alle Meldingen</h1>
    
    <div class="row">
        @forelse($reports as $report)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $report->title }}</h5>
                        <p class="card-text">{{ Str::limit($report->description, 100) }}</p>
                        <span class="badge bg-primary">{{ $report->category->name }}</span>
                        <span class="badge bg-{{ $report->status == 'open' ? 'danger' : 'success' }}">
                            {{ $report->status }}
                        </span>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-primary">
                            Bekijk
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Geen meldingen gevonden</div>
            </div>
        @endforelse
    </div>

    {{ $reports->links() }}  <!-- Pagination -->
</div>
@endsection
```

**admin/dashboard.blade.php** - Admin dashboard
```blade
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1>Admin Dashboard</h1>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Totale Meldingen</h6>
                    <h3>{{ $totalReports }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Open</h6>
                    <h3 class="text-danger">{{ $openReports }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">In Progress</h6>
                    <h3 class="text-warning">{{ $inProgressReports }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Opgelost</h6>
                    <h3 class="text-success">{{ $resolvedReports }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Zoek op ID" value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select">
                        <option value="">Alle categorieën</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" 
                                {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">Alle statussen</option>
                        <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>
                            In Progress
                        </option>
                        <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>
                            Opgelost
                        </option>
                    </select>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">Zoeken</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reports Table -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titel</th>
                    <th>Categorie</th>
                    <th>Status</th>
                    <th>Reporter</th>
                    <th>Datum</th>
                    <th>Acties</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reports as $report)
                    <tr>
                        <td>{{ $report->id }}</td>
                        <td>{{ $report->title }}</td>
                        <td>{{ $report->category->name }}</td>
                        <td>
                            <span class="badge bg-{{ $report->status == 'open' ? 'danger' : 
                                ($report->status == 'in_progress' ? 'warning' : 'success') }}">
                                {{ $report->status }}
                            </span>
                        </td>
                        <td>{{ $report->reporter_name }}</td>
                        <td>{{ $report->created_at->format('d-m-Y') }}</td>
                        <td>
                            <a href="{{ route('reports.edit', $report) }}" class="btn btn-sm btn-warning">
                                Bewerk
                            </a>
                            <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-info">
                                Bekijk
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $reports->links() }}
</div>
@endsection
```

---

## 🛣️ ROUTES (URL Mappings)

### Location: `routes/web.php`

Routes map URLs to controller methods:

```php
<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;

// ===== PUBLIC ROUTES =====

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Reports - Public
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');

// ===== ADMIN ROUTES (Protected with 'auth' middleware) =====

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/map', [AdminController::class, 'map'])->name('admin.map');

    // Reports - Admin
    Route::get('/reports/{report}/edit', [ReportController::class, 'edit'])->name('reports.edit');
    Route::put('/reports/{report}', [ReportController::class, 'update'])->name('reports.update');
    Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
});
```

**Route Naming Convention:** `resource.action`
- `reports.index` → List all reports
- `reports.create` → Create form
- `reports.store` → Save new
- `reports.show` → View one
- `reports.edit` → Edit form
- `reports.update` → Save changes
- `reports.destroy` → Delete

---

## 💾 DATABASE MIGRATIONS

### Location: `database/migrations/`

Migrations are version control for your database schema.

#### Create Reports Table:
```php
// 2025_10_15_000000_create_reports_table.php

public function up(): void
{
    Schema::create('reports', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description');
        $table->string('reporter_name');
        $table->string('reporter_email');
        $table->string('address')->nullable();
        $table->decimal('latitude', 10, 8)->nullable();
        $table->decimal('longitude', 11, 8)->nullable();
        $table->string('image_path')->nullable();
        $table->string('status')->default('open');
        $table->unsignedBigInteger('category_id')->nullable();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });

    // Add foreign key
    Schema::table('reports', function (Blueprint $table) {
        $table->foreign('category_id')
            ->references('id')->on('categories')
            ->onDelete('set null');
    });
}
```

#### Create Categories Table:
```php
// 2025_10_13_154555_create_categories_table.php

public function up(): void
{
    Schema::create('categories', function (Blueprint $table) {
        $table->id();
        $table->string('name')->unique();
        $table->timestamps();
    });
}
```

---

## 🌱 SEEDERS (Sample Data)

### Location: `database/seeders/`

Seeders populate the database with test data.

#### AdminUserSeeder:
```php
public function run(): void
{
    User::updateOrCreate(
        ['email' => 'admin@gemeente.nl'],
        [
            'name' => 'Admin',
            'email' => 'admin@gemeente.nl',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]
    );
}
```

#### CategorySeeder:
```php
public function run(): void
{
    $categories = [
        'Afval',
        'Verlichting',
        'Verkeer',
        'Openbare ruimte',
    ];

    foreach ($categories as $name) {
        Category::create(['name' => $name]);
    }
}
```

#### Run seeders:
```bash
php artisan db:seed
```

---

## 🔐 AUTHENTICATION

The app uses Laravel's built-in authentication:

- **Login:** `/login` (POST)
- **Logout:** `/logout` (POST)
- **Session stored in:** Database (configured in `.env`)
- **Admin middleware:** Protects `/admin` routes

---

## 🗺️ KEY FEATURES EXPLAINED

### 1. **Geocoding** (Address → GPS)
When a report is submitted, the address is converted to GPS coordinates using OpenStreetMap's Nominatim API:

```php
$address = urlencode($request->address . ', Netherlands');
$url = "https://nominatim.openstreetmap.org/search?format=json&q={$address}&limit=1";

// Make HTTP request to get coordinates
$response = curl_exec($ch);
$result = json_decode($response, true);

if (!empty($result)) {
    $data['latitude'] = $result[0]['lat'];   // 51.123456
    $data['longitude'] = $result[0]['lon'];  // 4.567890
}
```

### 2. **Map Display** (Leaflet)
Reports are displayed on an interactive map:

```blade
<script>
    var map = L.map('map').setView([52.1326, 5.2913], 7);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    
    @foreach($reports as $report)
        var marker = L.marker([{{ $report->latitude }}, {{ $report->longitude }}])
            .addTo(map)
            .bindPopup('<b>{{ $report->title }}</b>');
    @endforeach
</script>
```

### 3. **Status Workflow**
```
Submitted → Open → In Progress → Resolved
   ↓           ↓         ↓           ↓
  New      Pending    Working    Complete
```

### 4. **Search & Filter**
Admin can search/filter reports by:
- Report ID
- Category
- Status

---

## 🚀 TYPICAL USER FLOW

### **Citizen Reports an Issue:**
```
1. User visits / (home)
2. Clicks "Indienen" (submit)
3. GET /reports/create → Shows form
4. Fills form with:
   - Title
   - Category (dropdown)
   - Description
   - Name & Email
   - Photo (optional)
   - Address
5. Clicks submit
6. POST /reports → ReportController@store()
   - Validates all fields
   - Geocodes address to GPS
   - Uploads image
   - Creates Report in DB
7. Redirected to home with "Success!" message
8. New report appears in /reports and /admin lists
```

### **Admin Reviews Report:**
```
1. Admin logs in at /login
2. Redirected to /admin (admin.dashboard)
3. Sees statistics dashboard
4. Can search/filter reports
5. Clicks report to view details
6. Clicks "Edit" to modify
7. Changes status from "open" → "in_progress" → "resolved"
8. Saves changes
9. Report updated in database
```

---

## ⚙️ CONFIGURATION

### Location: `config/`

- **app.php** - App name, timezone, providers
- **database.php** - Database connection settings
- **auth.php** - Authentication guards
- **session.php** - Session driver (database)
- **filesystems.php** - File storage

### Environment Variables

### Location: `.env`

```bash
APP_NAME=Laravel
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=Meldpunt-Gemeente
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database
CACHE_STORE=database
```

---

## 📝 COMMON TASKS

### Add a new category:
```php
Category::create(['name' => 'New Category']);
```

### Find a report:
```php
$report = Report::find(1);
$report = Report::where('status', 'open')->first();
$reports = Report::with('category')->latest()->paginate(10);
```

### Update a report:
```php
$report->update(['status' => 'resolved']);
```

### Delete a report:
```php
$report->delete();
```

### Filter reports:
```php
$reports = Report::where('status', 'open')
    ->where('category_id', 3)
    ->latest()
    ->get();
```

---

## 🔗 RELATIONSHIPS

```
User
├── Has Many → Reports

Category
├── Has Many → Reports

Report
├── Belongs To → User
├── Belongs To → Category
```

---

## 📱 RESPONSIVE DESIGN

- Uses **Bootstrap 5** for grid and components
- **Blade templates** for HTML
- **Mobile-first** approach
- **Forms** auto-validate on both client & server

---

## 🛡️ SECURITY

- **CSRF Protection:** All forms use `@csrf`
- **SQL Injection:** Protected by Eloquent ORM
- **Password Hashing:** Using Laravel's Hash facade
- **Authentication:** Session-based with middleware
- **File Validation:** Image type & size checked

---

## 📞 ADMIN CREDENTIALS

```
Email: admin@gemeente.nl
Password: password
```

---

## 🗂️ QUICK REFERENCE

| Component | Location | Purpose |
|-----------|----------|---------|
| Models | `app/Models/` | Database entities |
| Controllers | `app/Http/Controllers/` | Business logic |
| Views | `resources/views/` | HTML templates |
| Routes | `routes/web.php` | URL mappings |
| Migrations | `database/migrations/` | Database schema |
| Seeders | `database/seeders/` | Sample data |
| Config | `config/` | Settings |
| Environment | `.env` | Variables |

---

## 🎓 LEARNING PATH

1. **Understand MVC** - Model, View, Controller separation
2. **Read routes** - How URLs map to controllers
3. **Study controllers** - Business logic flow
4. **Learn Blade** - Template syntax
5. **Explore models** - Database relationships
6. **Test locally** - Create/edit reports, login as admin

---

**Happy Coding! 🚀**
