@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><i class="bi bi-file-text"></i> Melding #{{ $report->id }}</h3>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h2>{{ $report->title }}</h2>
                        <span class="badge status-{{ $report->status }} fs-6">
                            {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                        </span>
                    </div>

                    @if($report->category)
                        <p class="text-muted">
                            <i class="bi bi-tag-fill"></i> <strong>Categorie:</strong> {{ $report->category->name }}
                        </p>
                    @endif

                    <div class="mb-4">
                        <h5>Beschrijving</h5>
                        <p>{{ $report->description }}</p>
                    </div>

                    @if($report->image_path)
                        <div class="mb-4">
                            <h5>Foto</h5>
                            <img src="{{ asset('storage/' . $report->image_path) }}" alt="{{ $report->title }}" class="report-image">
                        </div>
                    @endif

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5>Melder Informatie</h5>
                            <p class="mb-1"><i class="bi bi-person-fill"></i> {{ $report->reporter_name }}</p>
                            <p><i class="bi bi-envelope-fill"></i> {{ $report->reporter_email }}</p>
                        </div>
                        <div class="col-md-6">
                            <h5>Melding Details</h5>
                            <p class="mb-1"><i class="bi bi-calendar"></i> {{ $report->created_at->format('d-m-Y H:i') }}</p>
                            <p><i class="bi bi-clock-history"></i> {{ $report->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    @if($report->address)
                        <div class="mb-4">
                            <h5><i class="bi bi-geo-alt-fill"></i> Locatie</h5>
                            <p class="text-muted mb-2">{{ $report->address }}</p>
                            @if($report->latitude && $report->longitude)
                                <div id="map" style="height: 350px; border-radius: 8px; border: 2px solid #ddd;"></div>
                            @endif
                        </div>
                    @endif

                    <div class="d-flex gap-2">
                        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Terug naar overzicht
                        </a>
                        @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary">
                            <i class="bi bi-speedometer2"></i> Naar Dashboard
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@if($report->latitude && $report->longitude)
@push('scripts')
<script>
    var map = L.map('map').setView([{{ $report->latitude }}, {{ $report->longitude }}], 15);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    var marker = L.marker([{{ $report->latitude }}, {{ $report->longitude }}]).addTo(map);
    marker.bindPopup('<b>{{ $report->title }}</b><br>{{ Str::limit($report->description, 50) }}').openPopup();
</script>
@endpush
@endif
