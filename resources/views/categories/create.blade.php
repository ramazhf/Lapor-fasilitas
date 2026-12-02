@extends('layouts.app')

@section('title', 'Tambah Kategori - LaporFasilitas')

@section('content')
    <h1>Tambah Kategori Fasilitas</h1>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <div class="field">
            <label for="name">Nama Kategori</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="description">Deskripsi (Opsional)</label>
            <textarea id="description" name="description" rows="3">{{ old('description') }}</textarea>
            @error('description') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="actions">
            <button type="submit">Simpan</button>
            <a href="{{ route('categories.index') }}">Batal</a>
        </div>
    </form>
@endsection