@extends('layouts.app')
@section('title', 'Detail Gambar')
@section('content')
<div class="card col-md-8">
    <img src="{{ asset('storage/' . $image->image_path) }}" class="card-img-top">
    <div class="card-body">
        <h4 class="card-title">{{ $image->name }}</h4>
        <p class="card-text">{{ $image->description }}</p>
        <p class="text-muted small">Lokasi file: storage/{{ $image->image_path }}</p>
        <hr>
        <p class="mb-1"><strong>Jumlah Fitur:</strong> {{ is_array($image->features) ? count($image->features) : 0 }}</p>
        @if(is_array($image->features) && count($image->features) > 0)
            <p class="mb-1"><strong>10 Fitur Pertama:</strong></p>
            <pre class="bg-light p-2 rounded small mb-3">{{ json_encode(array_slice($image->features, 0, 10), JSON_PRETTY_PRINT) }}</pre>
        @else
            <p class="text-muted small mb-3"><em>Fitur belum diekstrak.</em></p>
        @endif
        <a href="{{ route('images.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection