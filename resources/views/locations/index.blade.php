@extends('layouts.app')

@section('title', 'Data Lokasi - LaporFasilitas')

@section('content')
    <h1>Lokasi Fasilitas</h1>
    <p><a href="{{ route('locations.create') }}">+ Tambah Lokasi</a></p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lokasi</th>
                <th>Area / Gedung</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($locations as $index => $location)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $location->name }}</td>
                    <td>{{ $location->area ?? '-' }}</td>
                    <td>{{ $location->description ?? '-' }}</td>
                    <td class="actions">
                        <a href="{{ route('locations.edit', $location) }}">Edit</a>
                        <form action="{{ route('locations.destroy', $location) }}" method="POST" onsubmit="return confirm('Hapus lokasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data lokasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection