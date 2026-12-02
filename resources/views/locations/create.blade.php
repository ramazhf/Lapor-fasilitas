@extends('layouts.app')

@section('title', 'Tambah Lokasi - LaporFasilitas')

@section('content')
    <h1>Tambah Lokasi Fasilitas</h1>

    <form action="{{ route('locations.store') }}" method="POST">
        @csrf
        <div class="field">
            <label for="name">Nama Lokasi / Ruang</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="area">Area / Gedung (Opsional)</label>
            <input type="text" id="area" name="area" value="{{ old('area') }}">
            @error('area') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="description">Deskripsi (Opsional)</label>
            <textarea id="description" name="description" rows="3">{{ old('description') }}</textarea>
            @error('description') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="actions">
            <button type="submit">Simpan</button>
            <a href="{{ route('locations.index') }}">Batal</a>
        </div>
    </form>
@endsection