@extends('layouts.app')
@section('title', 'Tambah Kendaraan')
@section('page-title', 'Tambah Kendaraan')
@section('content')
    <div class="content-wrapper">
        <form action="{{ route('kendaraan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="text" name="merk" placeholder="Merk">
            <input type="text" name="model" placeholder="Model">
            <input type="text" name="plat" placeholder="Plat">
            <input type="number" name="tahun" placeholder="Tahun">
            <input type="number" name="harga_perhari" placeholder="Harga">
            <select name="status">
                <option value="tersedia">Tersedia</option>
                <option value="rental">Rental</option>
                <option value="perbaikan">Perbaikan</option>
            </select>
            <input type="file" name="gambar">
            <input type="text" name="deskripsi" placeholder="Deskripsi">
            <input type="text" name="kapasitas" placeholder="Kapasitas">
            <select name="transmisi">
                <option value="manual">Manual</option>
                <option value="otomatis">Otomatis</option>
            </select>
            <button class="btn btn-success">Simpan</button>
        </form>
    </div>
@endsection
