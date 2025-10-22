@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1><i class="bi bi-map"></i> Meldingen Kaart</h1>
            <p class="text-muted">Alle meldingen met GPS-coördinaten op de kaart</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div id="map"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-list-ul"></i> Meldingen met Locatie ({{ $reports->count() }})</h5>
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
                                    <th>Coördinaten</th>
                                    <th>Acties</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reports as $report)
                                    <tr>
                                        <td><strong>#{{ $report->id }}</strong></td>
                                        <td>{{ Str::limit($report->title, 40) }}</td>
                                        <td>
                                            @if($report->category)
                                                <span class="badge bg-secondary">{{ $report->category->name }}</span>
                                            @endif
                                        </td>
                                        <td><span class="badge status-{{ $report->status }}">{{ ucfirst(str_replace('_', ' ', $report->status)) }}</span></td>
                                        <td>
                                            <small>{{ $report->latitude }}, {{ $report->longitude }}</small>
                                        </td>
                                        <td>
                                            <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-info">
                                                <i class="bi bi-eye"></i> Bekijken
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
</div>
@endsection

@push('scripts')
<script>
    // Initialize map centered on Netherlands
    var map = L.map('map').setView([52.1326, 5.2913], 7);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    // Color mapping for status
    const statusColors = {
        'open': '#f59e0b',
        'in_progress': '#3b82f6',
        'resolved': '#10b981',
        'closed': '#6b7280'
    };

    // Add markers for all reports
    var markers = [];
    @foreach($reports as $report)
        var marker = L.marker([{{ $report->latitude }}, {{ $report->longitude }}], {
            icon: L.divIcon({
                className: 'custom-marker',
                html: '<div style="background-color: ' + statusColors['{{ $report->status }}'] + '; width: 30px; height: 30px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 12px;">' + '{{ $report->id }}' + '</div>',
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            })
        }).addTo(map);
        
        marker.bindPopup(`
            <div style="min-width: 250px;">
                <h6><strong>#{{ $report->id }}: {{ addslashes($report->title) }}</strong></h6>
                <p style="margin: 5px 0;"><strong>Categorie:</strong> {{ $report->category ? $report->category->name : 'N/A' }}</p>
                <p style="margin: 5px 0;"><strong>Status:</strong> <span class="badge status-{{ $report->status }}">{{ ucfirst(str_replace('_', ' ', $report->status)) }}</span></p>
                <p style="margin: 5px 0;"><strong>Beschrijving:</strong> {{ Str::limit(addslashes($report->description), 100) }}</p>
                <p style="margin: 5px 0;"><strong>Melder:</strong> {{ addslashes($report->reporter_name) }}</p>
                @if($report->image_path)
                    <img src="{{ asset('storage/' . $report->image_path) }}" style="width: 100%; max-height: 150px; object-fit: cover; border-radius: 5px; margin-top: 10px;">
                @endif
                <div style="margin-top: 10px;">
                    <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-primary" style="text-decoration: none; padding: 5px 10px; background-color: #2563eb; color: white; border-radius: 5px;">
                        <i class="bi bi-eye"></i> Details
                    </a>
                    <a href="{{ route('reports.edit', $report) }}" class="btn btn-sm btn-warning" style="text-decoration: none; padding: 5px 10px; background-color: #f59e0b; color: white; border-radius: 5px; margin-left: 5px;">
                        <i class="bi bi-pencil"></i> Bewerken
                    </a>
                </div>
            </div>
        `);
        
        markers.push(marker);
    @endforeach

    // Fit map to show all markers
    if (markers.length > 0) {
        var group = new L.featureGroup(markers);
        map.fitBounds(group.getBounds().pad(0.1));
    }

    // Legend
    var legend = L.control({position: 'bottomright'});
    legend.onAdd = function (map) {
        var div = L.DomUtil.create('div', 'info legend');
        div.style.backgroundColor = 'white';
        div.style.padding = '10px';
        div.style.borderRadius = '5px';
        div.style.boxShadow = '0 2px 5px rgba(0,0,0,0.3)';
        
        div.innerHTML = '<h6 style="margin: 0 0 10px 0;"><strong>Status Legenda</strong></h6>';
        div.innerHTML += '<div><span style="display: inline-block; width: 20px; height: 20px; background-color: #f59e0b; border-radius: 50%; margin-right: 5px;"></span> Open</div>';
        div.innerHTML += '<div><span style="display: inline-block; width: 20px; height: 20px; background-color: #3b82f6; border-radius: 50%; margin-right: 5px;"></span> In Behandeling</div>';
        div.innerHTML += '<div><span style="display: inline-block; width: 20px; height: 20px; background-color: #10b981; border-radius: 50%; margin-right: 5px;"></span> Opgelost</div>';
        div.innerHTML += '<div><span style="display: inline-block; width: 20px; height: 20px; background-color: #6b7280; border-radius: 50%; margin-right: 5px;"></span> Gesloten</div>';
        
        return div;
    };
    legend.addTo(map);
</script>
@endpush