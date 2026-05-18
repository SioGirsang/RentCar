@extends('layouts.app')

@section('title', 'Data Kendaraan')
@section('page-title', 'Data Kndaraan')

@section('content')
    <div class="content-wrapper">
        <a href="{{ route('kendaraan.create') }}">+ Tambah</a>
        @if (session('success'))
            <div>{{ session('success') }}</div>
        @endif
        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Merk</th>
                <th>Model</th>
                <th>Plat</th>
                <th>Tahun</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Kapasitas</th>
                <th>Transmisi</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>

            @foreach ($mobil as $m)
                <tr>
                    <!-- untuk th nomor -->
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if ($m->gambar)
                            <img src="{{ asset('storage/' . $m->gambar) }}" width="80">
                        @endif
                    </td>
                    <td>{{ $m->merk }}</td>
                    <td>{{ $m->model }}</td>
                    <td>{{ $m->plat }}</td>
                    <td>{{ $m->tahun }}</td>
                    <td>Rp {{ number_format($m->harga_perhari) }}</td>
                    <td>{{ $m->status }}</td>
                    <td>{{ $m->kapasitas }}</td>
                    <td>{{ $m->transmisi }}</td>
                    <td>{{ $m->deskripsi }}</td>
                    <!-- aksi -->
                    <td>
                        <a href="{{ route('kendaraan.edit', $m->id) }}"><button>Edit</button></a>
                        <form action="{{ route('kendaraan.destroy', $m->id) }}" method="POST" style="display:inline;">
                            
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                        <a href="{{ route('kendaraan.show', $m->id) }}"><button></button>Detail</a>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
