@extends('layouts.app')

@section('content')
<div class="jumbotron">
    <h1 class="display-4">Selamat Datang di Sistem Manajemen Data Pegawai</h1>
    <p class="lead">Aplikasi berbasis web ini dikembangkan menggunakan **Laravel** dan **Bootstrap** untuk memenuhi kebutuhan pengolahan data pegawai (CRUD).</p>
    <hr class="my-4">
    <p>Aplikasi ini memiliki minimal 3 halaman fungsional:</p>
    <ul>
        <li>**Halaman Home** (Halaman ini) - Pengantar dan navigasi.</li>
        <li>**Halaman Data Pegawai** - Menampilkan daftar data dan fungsionalitas **READ** (Tampilkan).</li>
        <li>**Halaman Form Input** - Menyediakan form untuk fungsionalitas **CREATE** (Tambah Data).</li>
    </ul>
    <a class="btn btn-primary btn-lg" href="{{ route('item.index') }}" role="button">Mulai Kelola Data Pegawai</a>
</div>

<div class="alert alert-info" role="alert">
  <h4 class="alert-heading">Spesifikasi Proyek</h4>
  <p>Proyek ini mengimplementasikan framework Laravel (PHP) dengan Bootstrap 5. Tiga halaman fungsional telah dibuat, dengan **satu form pengisian data** (Create Page) dan operasi **CRUD** yang terpusat di modul Data Pegawai.</p>
</div>
@endsection