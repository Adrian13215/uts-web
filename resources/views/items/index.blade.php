@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Data Pegawai (CRUD)</h2>
            <a class="btn btn-success" href="{{ route('item.create') }}">Tambah Pegawai Baru</a>
        </div>
    </div>
</div>

<table class="table table-bordered table-striped mt-3">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Jabatan</th>
            <th>Umur</th>
            <th width="300px">Aksi (Update & Delete)</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($items as $item)
        <tr>
            <td>{{ ($items->currentPage()-1) * $items->perPage() + $loop->index + 1 }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->jabatan }}</td>
            <td>{{ $item->umur }}</td>
            <td>
                <form action="{{ route('item.destroy',$item->id) }}" method="POST">
                    <a class="btn btn-primary btn-sm me-2" href="{{ route('item.edit',$item->id) }}">Edit Data</a>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data {{ $item->nama }}?')">Hapus Data</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Belum ada data pegawai yang tercatat.</td>
        </tr>
        @endforelse
    </tbody>
</table>

{!! $items->links('pagination::bootstrap-5') !!}
@endsection