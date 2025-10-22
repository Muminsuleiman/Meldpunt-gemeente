@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h1 class="card-title"><i class="bi bi-list-ul"></i> Alle Meldingen</h1>
                    <p class="text-muted">Overzicht van alle ingediende meldingen</p>
                    
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    <a href="{{ route('reports.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Nieuwe Melding Indienen
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($reports as $report)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    @if($report->image_path)
                        <img src="{{ asset('storage/' . $report->image_path) }}" class="card-img-top" alt="{{ $report->title }}" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title mb-0">{{ $report->title }}</h5>
                            <span class="badge status-{{ $report->status }}">
                                {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                            </span>
                        </div>
                        
                        @if($report->category)
                            <p class="text-muted mb-2">
                                <i class="bi bi-tag-fill"></i> {{ $report->category->name }}
                            </p>
                        @endif
                        
                        <p class="card-text">{{ Str::limit($report->description, 100) }}</p>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="bi bi-clock"></i> {{ $report->created_at->diffForHumans() }}
                            </small>
                            <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-outline-primary">
                                Details <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i> Er zijn nog geen meldingen ingediend.
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center">
        {{ $reports->links() }}
    </div>
</div>
@endsection
