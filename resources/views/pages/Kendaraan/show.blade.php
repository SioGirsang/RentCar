@extends('layouts.app')
@section('title', 'Detail Kendaraan')
@section('page-title', 'Detail Kendaraan')
@section('content')
    <div class="content-wrapper">
        <h4>{{ $mobil->merk }} - {{ $mobil->model }}</h4>
        @if ($mobil->gambar)
            <img src="{{ asset('storage/' . $mobil->gambar) }}" width="200">
        @endif
        <p>Plat: {{ $mobil->plat }}</p>
        <p>Harga: {{ $mobil->harga_perhari }}</p>
    </div>
@endsection
