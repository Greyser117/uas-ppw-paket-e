@extends('layouts.app')

@section('content')
<h2>Tambah Dataset</h2>

@if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('dataset.store') }}" method="POST">
    @csrf

    <p>Kode Dataset</p>
    <input type="text" name="kode" value="{{ old('kode') }}" required>

    <p>Judul Dataset</p>
    <input type="text" name="judul" value="{{ old('judul') }}" required>

    <p>Topik</p>
    <select name="topik_id" required>
        <option value="">Pilih Topik</option>
        @foreach($topiks as $topik)
            <option value="{{ $topik->id }}">
                {{ $topik->nama }}
            </option>
        @endforeach
    </select>

    <br><br>
    <button type="submit">Simpan</button>
    <a href="{{ route('dataset.index') }}">Kembali</a>
</form>
@endsection