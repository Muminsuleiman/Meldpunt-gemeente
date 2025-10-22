@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning text-white">
                    <h3 class="mb-0"><i class="bi bi-pencil"></i> Melding Bewerken #{{ $report->id }}</h3>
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

                    <form method="POST" action="{{ route('reports.update', $report) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Titel *</label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $report->title) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label">Categorie *</label>
                            <select name="category_id" id="category_id" class="form-select" required>
                                <option value="">Selecteer een categorie</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $report->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Beschrijving *</label>
                            <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description', $report->description) }}</textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="reporter_name" class="form-label">Melder Naam *</label>
                                <input type="text" name="reporter_name" id="reporter_name" class="form-control" value="{{ old('reporter_name', $report->reporter_name) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="reporter_email" class="form-label">Melder Email *</label>
                                <input type="email" name="reporter_email" id="reporter_email" class="form-control" value="{{ old('reporter_email', $report->reporter_email) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label">Adres Locatie *</label>
                            <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $report->address) }}" required placeholder="bijv. Hoofdstraat 123, Amsterdam">
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status *</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="open" {{ old('status', $report->status) == 'open' ? 'selected' : '' }}>Open</option>
                                <option value="in_progress" {{ old('status', $report->status) == 'in_progress' ? 'selected' : '' }}>In Behandeling</option>
                                <option value="resolved" {{ old('status', $report->status) == 'resolved' ? 'selected' : '' }}>Opgelost</option>
                            </select>
                        </div>

                        @if($report->image_path)
                            <div class="mb-3">
                                <label class="form-label">Huidige Foto</label>
                                <div>
                                    <img src="{{ asset('storage/' . $report->image_path) }}" alt="{{ $report->title }}" class="img-thumbnail" style="max-height: 200px;">
                                </div>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="image" class="form-label">Nieuwe Foto Uploaden (optioneel)</label>
                            <input type="file" name="image" id="image" class="form-control" accept="image/*">
                            <small class="text-muted">Laat leeg om de huidige foto te behouden</small>
                        </div>

                        @if($report->latitude && $report->longitude)
                            <div class="mb-3">
                                <label class="form-label">Locatie</label>
                                <p class="form-control-plaintext">
                                    <i class="bi bi-geo-alt-fill text-success"></i> 
                                    {{ $report->latitude }}, {{ $report->longitude }}
                                </p>
                            </div>
                        @endif

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="bi bi-save"></i> Wijzigingen Opslaan
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Annuleren
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection