@extends('layout.app')

@section('title', 'Data Kas')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Data Kas</h5>
        <a href="{{ route('ka.create') }}" class="btn btn-primary btn-sm">+ Tambah Kas</a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kas as $index => $k)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $k->siswa->nama }}</td>
                        <td>{{ $k->tanggal }}</td>
                        <td>{{ number_format($k->jumlah, 0, ',', '.') }}</td>
                        <td>{{ $k->keterangan }}</td>
                        <td>
                            <a href="{{ route('ka.edit', $k) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('ka.destroy', $k) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Yakin hapus data?')" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">Belum ada data kas</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
