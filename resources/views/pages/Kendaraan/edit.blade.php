@extends('layouts.app')
@section('title', 'Edit Kendaraan')
@section('page-title', 'Edit Kendaraan')
@section('content')
    <div class="content-wrapper">
        @if ($errors->any())
            <div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('kendaraan.update', $mobil->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="text" name="merk" value="{{ $mobil->merk }}">
            <input type="text" name="model" value="{{ $mobil->model }}">
            <input type="text" name="plat" value="{{ $mobil->plat }}">
            <input type="number" name="tahun" value="{{ $mobil->tahun }}">
            <input type="number" name="harga_perhari" value="{{ $mobil->harga_perhari }}">
            <select name="status">
                <option value="tersedia" {{ $mobil->status == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="rental" {{ $mobil->status == 'rental' ? 'selected' : '' }}>Rental</option>
                <option value="perbaikan" {{ $mobil->status == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
            </select>
            <input type="file" name="gambar">
            <input type="text" name="deskripsi" value="{{ $mobil->deskripsi }}">
            <input type="text" name="kapasitas" value="{{ $mobil->kapasitas }}">
            <select name="transmisi">
                <option value="manual" {{ $mobil->transmisi == 'manual' ? 'selected' : '' }}>Manual</option>
                <option value="otomatis" {{ $mobil->transmisi == 'otomatis' ? 'selected' : '' }}>Otomatis</option>
            </select>
            <button>Update</button>
        </form>
    </div>
@endsection
