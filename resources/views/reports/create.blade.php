@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><i class="bi bi-plus-circle"></i> Nieuwe Melding Indienen</h3>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data" id="reportForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Titel *</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required placeholder="Bijv. Kapotte straatverlichting">
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label">Categorie *</label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">Selecteer een categorie</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ (old('category_id') == $category->id || request('category') == $category->id) ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Beschrijving *</label>
                            <textarea name="description" id="description" class="form-control" rows="4" required placeholder="Geef een gedetailleerde beschrijving van de melding...">{{ old('description') }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="reporter_name" class="form-label">Uw Naam *</label>
                                <input type="text" name="reporter_name" id="reporter_name" class="form-control" value="{{ old('reporter_name') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="reporter_email" class="form-label">Uw Email *</label>
                                <input type="email" name="reporter_email" id="reporter_email" class="form-control" value="{{ old('reporter_email') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Foto Uploaden (optioneel)</label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            <small class="text-muted">Maximaal 2MB, formaten: JPG, PNG, GIF</small>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Adres Locatie *</label>
                            <div class="input-group">
                                <input type="text" name="address" id="address" class="form-control" value="{{ old('address') }}" required placeholder="bijv. Hoofdstraat 123, Amsterdam">
                                <button type="button" class="btn btn-outline-primary" id="getCurrentLocationBtn">
                                    <i class="bi bi-geo-alt-fill"></i> Gebruik GPS
                                </button>
                            </div>
                            <small class="text-muted d-block mt-1" id="locationStatus">Vul een adres in of gebruik GPS om uw huidige locatie op te halen</small>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-send-fill"></i> Melding Indienen
                            </button>
                            <a href="{{ route('home') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Terug naar Home
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('getCurrentLocationBtn').addEventListener('click', function() {
    console.log('GPS knop geklikt!'); // DEBUG
    const btn = this;
    const addressField = document.getElementById('address');
    const status = document.getElementById('locationStatus');
    
    // Check of Geolocation beschikbaar is
    if (!navigator.geolocation) {
        console.error('Geolocation niet ondersteund'); // DEBUG
        status.textContent = 'Geolocatie wordt niet ondersteund door uw browser';
        status.className = 'text-danger d-block mt-1';
        return;
    }
    
    console.log('Geolocation beschikbaar, vraag toestemming...'); // DEBUG
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Ophalen...';
    status.textContent = 'GPS locatie ophalen...';
    status.className = 'text-info d-block mt-1';
    
    navigator.geolocation.getCurrentPosition(
        function(position) {
            console.log('GPS succes!', position.coords); // DEBUG
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;
            
            // Reverse geocode to get address from coordinates
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`)
                .then(response => response.json())
                .then(data => {
                    if (data.address) {
                        let address = '';
                        if (data.address.road) address += data.address.road;
                        if (data.address.house_number) address += ' ' + data.address.house_number;
                        if (data.address.city) address += ', ' + data.address.city;
                        else if (data.address.town) address += ', ' + data.address.town;
                        else if (data.address.village) address += ', ' + data.address.village;
                        
                        addressField.value = address || data.display_name;
                        status.textContent = '✓ Adres opgehaald via GPS!';
                        status.className = 'text-success d-block mt-1';
                    } else {
                        addressField.value = `GPS: ${lat.toFixed(6)}, ${lon.toFixed(6)}`;
                        status.textContent = '✓ GPS coördinaten opgehaald!';
                        status.className = 'text-success d-block mt-1';
                    }
                    
                    btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> GPS Gebruikt';
                    btn.classList.remove('btn-outline-primary');
                    btn.classList.add('btn-success');
                    btn.disabled = false;
                })
                .catch(error => {
                    addressField.value = `GPS: ${lat.toFixed(6)}, ${lon.toFixed(6)}`;
                    status.textContent = 'GPS coördinaten opgehaald (adres niet gevonden)';
                    status.className = 'text-warning d-block mt-1';
                    btn.innerHTML = '<i class="bi bi-geo-alt-fill"></i> Gebruik GPS';
                    btn.disabled = false;
                });
        },
        function(error) {
            console.error('GPS error:', error.code, error.message); // DEBUG
            let errorMsg = 'Kon GPS locatie niet ophalen. ';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    errorMsg += 'Toestemming geweigerd. Check Chrome instellingen!';
                    console.log('TIP: Klik op slotje in URL balk → Locatie → Toestaan'); // DEBUG
                    break;
                case error.POSITION_UNAVAILABLE:
                    errorMsg += 'Locatie niet beschikbaar.';
                    break;
                case error.TIMEOUT:
                    errorMsg += 'Time-out.';
                    break;
                default:
                    errorMsg += 'Onbekende fout.';
            }
            status.textContent = errorMsg;
            status.className = 'text-danger d-block mt-1';
            btn.innerHTML = '<i class="bi bi-geo-alt-fill"></i> Gebruik GPS';
            btn.disabled = false;
        }
    );
});
</script>
@endpush
