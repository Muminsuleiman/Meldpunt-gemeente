@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1><i class="bi bi-speedometer2"></i> Beheerders Dashboard</h1>
            <p class="text-muted">Overzicht en beheer van alle meldingen</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="text-primary">{{ $totalReports }}</h3>
                        <p>Totaal Meldingen</p>
                    </div>
                    <i class="bi bi-file-text fs-1 text-primary"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="text-warning">{{ $openReports }}</h3>
                        <p>Open</p>
                    </div>
                    <i class="bi bi-exclamation-circle fs-1 text-warning"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="text-info">{{ $inProgressReports }}</h3>
                        <p>In Behandeling</p>
                    </div>
                    <i class="bi bi-hourglass-split fs-1 text-info"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="text-success">{{ $resolvedReports }}</h3>
                        <p>Opgelost</p>
                    </div>
                    <i class="bi bi-check-circle fs-1 text-success"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Reports -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> 5 Meest Recente Meldingen</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Titel</th>
                                    <th>Categorie</th>
                                    <th>Status</th>
                                    <th>Datum</th>
                                    <th>Acties</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentReports as $report)
                                    <tr>
                                        <td><strong>#{{ $report->id }}</strong></td>
                                        <td>{{ Str::limit($report->title, 40) }}</td>
                                        <td>
                                            @if($report->category)
                                                <span class="badge bg-secondary">{{ $report->category->name }}</span>
                                            @endif
                                        </td>
                                        <td><span class="badge status-{{ $report->status }}">{{ ucfirst(str_replace('_', ' ', $report->status)) }}</span></td>
                                        <td>{{ $report->created_at->format('d-m-Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('reports.edit', $report) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="bi bi-funnel"></i> Zoeken en Filteren</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.dashboard') }}">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Zoek op ID</label>
                                <input type="number" name="search" class="form-control" placeholder="Voer melding ID in" value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Categorie</label>
                                <select name="category" class="form-select">
                                    <option value="">Alle categorieën</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="">Alle statussen</option>
                                    <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Behandeling</option>
                                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Opgelost</option>
                                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Gesloten</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-search"></i> Zoeken
                                    </button>
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- All Reports Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> Alle Meldingen</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Titel</th>
                                    <th>Melder</th>
                                    <th>Categorie</th>
                                    <th>Status</th>
                                    <th>Locatie</th>
                                    <th>Datum</th>
                                    <th>Acties</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($reports as $report)
                                    <tr>
                                        <td><strong>#{{ $report->id }}</strong></td>
                                        <td>{{ Str::limit($report->title, 30) }}</td>
                                        <td>{{ $report->reporter_name }}</td>
                                        <td>
                                            @if($report->category)
                                                <span class="badge bg-secondary">{{ $report->category->name }}</span>
                                            @endif
                                        </td>
                                        <td><span class="badge status-{{ $report->status }}">{{ ucfirst(str_replace('_', ' ', $report->status)) }}</span></td>
                                        <td>
                                            @if($report->latitude && $report->longitude)
                                                <i class="bi bi-geo-alt-fill text-success"></i>
                                            @else
                                                <i class="bi bi-geo-alt text-muted"></i>
                                            @endif
                                        </td>
                                        <td>{{ $report->created_at->format('d-m-Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-info" title="Bekijken">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('reports.edit', $report) }}" class="btn btn-sm btn-warning" title="Bewerken">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('reports.destroy', $report) }}" method="POST" class="d-inline" onsubmit="return confirm('Weet je zeker dat je deze melding wilt verwijderen?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Verwijderen">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Geen meldingen gevonden</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-center mt-3">
                        {{ $reports->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection