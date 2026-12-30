@extends('layouts.app')

@section('content')
<h2>Edit Dataset</h2>

@if($errors->any())
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('dataset.update', $dataset->id) }}" method="POST">
    @csrf
    @method('PUT')

    <p>Kode Dataset</p>
    <input type="text" name="kode"
        value="{{ old('kode', $dataset->kode) }}" required>

    <p>Judul Dataset</p>
    <input type="text" name="judul"
        value="{{ old('judul', $dataset->judul) }}" required>

    <p>Topik</p>
    <select name="topik_id" required>
        @foreach($topiks as $topik)
            <option value="{{ $topik->id }}"
                {{ $dataset->topik_id == $topik->id ? 'selected' : '' }}>
                {{ $topik->nama }}
            </option>
        @endforeach
    </select>

    <br><br>
    <button type="submit">Update</button>
    <a href="{{ route('dataset.index') }}">Kembali</a>
</form>
@endsection