@extends('layouts.guest')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-overlay">
        <div class="container">
            <div class="row align-items-center min-vh-100 py-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-3 fw-bold text-white mb-4 animate-fade-in">
                        Meldpunt Gemeente
                    </h1>
                    <p class="lead text-white mb-4 animate-fade-in-delay fs-4">
                        Meld problemen in uw buurt snel en eenvoudig. Wij zorgen ervoor dat uw melding bij de juiste instantie terecht komt.
                    </p>
                    <div class="d-flex gap-3 justify-content-center animate-fade-in-delay-2 flex-wrap">
                        <a href="#categorien" class="btn btn-primary btn-lg px-4 py-3">
                            <i class="bi bi-plus-circle"></i> Doe een Melding
                        </a>
                        <a href="{{ route('reports.index') }}" class="btn btn-outline-light btn-lg px-4 py-3">
                            <i class="bi bi-list-ul"></i> Bekijk Meldingen
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="scroll-indicator">
        <a href="#categorien">
            <i class="bi bi-chevron-down"></i>
        </a>
    </div>
</section>

<!-- Categories Section -->
<section id="categorien" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-4 fw-bold">Wat wilt u melden?</h2>
            <p class="lead text-muted">Kies een categorie die het beste past bij uw melding</p>
        </div>
        
        <div class="row g-4">
            @foreach($categories as $category)
                <div class="col-md-6 col-lg-3">
                    <a href="{{ route('reports.create', ['category' => $category->id]) }}" class="text-decoration-none">
                        <div class="category-card">
                            <div class="category-icon">
                                @if($category->name == 'Afval')
                                    <i class="bi bi-trash"></i>
                                @elseif($category->name == 'Verlichting')
                                    <i class="bi bi-lightbulb"></i>
                                @elseif($category->name == 'Verkeer')
                                    <i class="bi bi-traffic-cone"></i>
                                @else
                                    <i class="bi bi-tree"></i>
                                @endif
                            </div>
                            <h4 class="mt-3">{{ $category->name }}</h4>
                            <p class="text-muted mb-0">Meld problemen gerelateerd aan {{ strtolower($category->name) }}</p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- About Section -->
<section id="over" class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="display-5 fw-bold mb-4">Hoe werkt het?</h2>
                <div class="step-item">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h5>Kies een Categorie</h5>
                        <p class="text-muted">Selecteer de categorie die het beste past bij uw melding</p>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h5>Vul het Formulier In</h5>
                        <p class="text-muted">Geef een beschrijving en voeg eventueel een foto en locatie toe</p>
                    </div>
                </div>
                <div class="step-item">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h5>Wij Behandelen Uw Melding</h5>
                        <p class="text-muted">Uw melding wordt direct naar de juiste afdeling gestuurd</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="info-stats">
                    <div class="stat-item">
                        <h3>{{ $totalReports }}</h3>
                        <p>Totaal Meldingen</p>
                    </div>
                    <div class="stat-item">
                        <h3>{{ $resolvedReports }}</h3>
                        <p>Opgelost</p>
                    </div>
                    <div class="stat-item">
                        <h3>{{ $openReports }}</h3>
                        <p>In Behandeling</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section id="melden" class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="display-4 fw-bold mb-4">Klaar om een melding te doen?</h2>
        <p class="lead mb-4">Help ons uw buurt veilig en schoon te houden</p>
        <a href="{{ route('reports.create') }}" class="btn btn-light btn-lg px-5 py-3">
            <i class="bi bi-plus-circle"></i> Doe nu een Melding
        </a>
    </div>
</section>

<!-- Recent Reports Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Recente Meldingen</h2>
            <p class="lead text-muted">Bekijk de laatste ingediende meldingen</p>
        </div>
        
        <div class="row g-4">
            @foreach($recentReports as $report)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        @if($report->image_path)
                            <img src="{{ asset('storage/' . $report->image_path) }}" class="card-img-top" alt="{{ $report->title }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="bi bi-image text-white" style="font-size: 3rem;"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title">{{ Str::limit($report->title, 40) }}</h5>
                                <span class="badge status-{{ $report->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                                </span>
                            </div>
                            @if($report->category)
                                <p class="text-muted mb-2">
                                    <i class="bi bi-tag-fill"></i> {{ $report->category->name }}
                                </p>
                            @endif
                            <p class="card-text text-muted">{{ Str::limit($report->description, 80) }}</p>
                            <small class="text-muted">
                                <i class="bi bi-clock"></i> {{ $report->created_at->diffForHumans() }}
                            </small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="text-center mt-5">
            <a href="{{ route('reports.index') }}" class="btn btn-outline-primary btn-lg">
                Bekijk Alle Meldingen <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-3 mb-md-0">
                <h5><i class="bi bi-flag-fill"></i> Meldpunt Gemeente</h5>
                <p class="text-muted mb-0">Samen werken aan een betere buurt</p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="{{ route('login') }}" class="btn btn-outline-light me-2">
                    <i class="bi bi-box-arrow-in-right"></i> Admin Login
                </a>
                <a href="{{ route('reports.index') }}" class="btn btn-outline-light">
                    <i class="bi bi-list-ul"></i> Alle Meldingen
                </a>
            </div>
        </div>
    </div>
</footer>
@endsection