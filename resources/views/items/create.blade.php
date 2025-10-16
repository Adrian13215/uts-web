@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Form Pengisian Data Pegawai Baru (Halaman 3)</h2>
            <a class="btn btn-primary" href="{{ route('item.index') }}">Kembali ke Daftar</a>
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger mt-3">
        <strong>Input Error!</strong> Silakan periksa kolom yang ditandai.<br><br>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('item.store') }}" method="POST" class="mt-3 card p-4">
    @csrf
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="nama" class="form-label">Nama Pegawai</label>
            <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" placeholder="Cth: Budi Santoso" value="{{ old('nama') }}">
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-6 mb-3">
            <label for="jabatan" class="form-label">Jabatan</label>
            <input type="text" name="jabatan" id="jabatan" class="form-control @error('jabatan') is-invalid @enderror" placeholder="Cth: Manajer Pemasaran" value="{{ old('jabatan') }}">
            @error('jabatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-12 mb-3">
            <label for="umur" class="form-label">Umur (Tahun)</label>
            <input type="number" name="umur" id="umur" class="form-control @error('umur') is-invalid @enderror" placeholder="Masukkan angka" value="{{ old('umur') }}">
            @error('umur') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-12 mb-4">
            <label for="alamat" class="form-label">Alamat Lengkap</label>
            <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" style="height:100px" placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
            @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-12 text-end">
            <button type="submit" class="btn btn-success btn-lg">✔ Simpan Data Pegawai</button>
        </div>
    </div>
</form>
@endsection