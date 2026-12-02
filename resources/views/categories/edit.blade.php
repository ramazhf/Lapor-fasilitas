@extends('layouts.app')

@section('title', 'Edit Kategori - LaporFasilitas')

@section('content')
    <h1>Edit Kategori Fasilitas</h1>

    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="field">
            <label for="name">Nama Kategori</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="description">Deskripsi (Opsional)</label>
            <textarea id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
            @error('description') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="actions">
            <button type="submit">Update</button>
            <a href="{{ route('categories.index') }}">Batal</a>
        </div>
    </form>
@endsection