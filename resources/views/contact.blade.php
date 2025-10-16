@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <h2 class="mb-4">Hubungi Kami (Contact Us)</h2>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card p-4 border-primary">
            <h5 class="card-title">Informasi Kantor</h5>
            <p>Jika Anda memiliki pertanyaan lebih lanjut, jangan ragu untuk menghubungi kami melalui kontak di bawah ini.</p>
            <ul class="list-unstyled">
                <li><i class="fas fa-map-marker-alt me-2"></i> **Alamat:** Jl.Mandala No. 13,Merauke, Indonesia</li>
                <li><i class="fas fa-envelope me-2"></i> **Email:** info@manajemensistem.co.id</li>
                <li><i class="fas fa-phone me-2"></i> **Telepon:** (082397861102) </li>
            </ul>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="card p-4">
            <h5 class="card-title">Kirim Pesan Langsung</h5>
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    Mohon lengkapi formulir dengan benar.
                </div>
            @endif

            <form action="{{ route('contact.send') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Anda</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Pesan</label>
                    <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="4">{{ old('message') }}</textarea>
                    @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-success">Kirim Pesan</button>
            </form>
        </div>
    </div>
</div>
@endsection