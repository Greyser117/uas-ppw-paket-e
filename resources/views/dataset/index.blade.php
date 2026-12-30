@extends('layouts.app')

@section('title', 'Daftar Dataset Penelitian')

@section('content')

<form action="{{ route('dataset.index') }}" method="GET">
    <p>
        Cari judul
        <input type="text" name="search" value="{{ request('search') }}">
    </p>

    <p>
        Topik
        <select name="topik_id">
            <option value="">Semua</option>
            @foreach($topiks as $topik)
                <option value="{{ $topik->id }}"
                    {{ request('topik_id') == $topik->id ? 'selected' : '' }}>
                    {{ $topik->nama }}
                </option>
            @endforeach
        </select>
    </p>

    <button type="submit">Terapkan</button>
    <a href="{{ route('dataset.index') }}">Reset</a>
</form>

@auth
    @if(Auth::user()->role === 'admin')
        <p><a href="{{ route('dataset.create') }}">Tambah Dataset</a></p>
    @endif
@endauth

<table border="1" cellpadding="3">
    <tr>
        <th>No</th>
        <th>Kode</th>
        <th>Judul</th>
        <th>Topik</th>
        @if(Auth::user()->role === 'admin')
            <th>Aksi</th>
        @endif
    </tr>

    @forelse($datasets as $index => $dataset)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $dataset->kode }}</td>
            <td>{{ $dataset->judul }}</td>
            <td>{{ $dataset->topik->nama }}</td>

            @if(Auth::user()->role === 'admin')
                <td>
                    <a href="{{ route('dataset.edit', $dataset->id) }}">Ubah</a>

                    <form action="{{ route('dataset.destroy', $dataset->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Hapus dataset ini?')">
                            Hapus
                        </button>
                    </form>
                </td>
            @endif
        </tr>
    @empty
        <tr>
            <td colspan="{{ Auth::user()->role === 'admin' ? 5 : 4 }}">
                Data dataset tidak ditemukan.
            </td>
        </tr>
    @endforelse
</table>

@endsection