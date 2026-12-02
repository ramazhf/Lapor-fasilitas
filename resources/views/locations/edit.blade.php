@extends('layouts.app')

@section('title', 'Edit Lokasi - LaporFasilitas')

@section('content')
    <h1>Edit Lokasi Fasilitas</h1>

    <form action="{{ route('locations.update', $location) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="field">
            <label for="name">Nama Lokasi / Ruang</label>
            <input type="text" id="name" name="name" value="{{ old('name', $location->name) }}" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="area">Area / Gedung (Opsional)</label>
            <input type="text" id="area" name="area" value="{{ old('area', $location->area) }}">
            @error('area') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="description">Deskripsi (Opsional)</label>
            <textarea id="description" name="description" rows="3">{{ old('description', $location->description) }}</textarea>
            @error('description') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="actions">
            <button type="submit">Update</button>
            <a href="{{ route('locations.index') }}">Batal</a>
        </div>
    </form>
@endsection