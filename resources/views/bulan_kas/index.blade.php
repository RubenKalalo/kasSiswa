@extends('layout.app')

@section('title', 'Data Bulan Kas')

@section('content')
<div class="mb-3">
    <a href="{{ route('bulan_ka.create') }}" class="btn btn-primary">+ Tambah Bulan Kas</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-primary">
        <tr>
            <th>ID</th>
            <th>Bulan</th>
            <th>Target</th>
            <th width="150">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bulanKas as $bulan_ka)
        <tr>
            <td>{{ $bulan_ka->id }}</td>
            <td>{{ $bulan_ka->bulan }}</td>
            <td>Rp {{ number_format($bulan_ka->jumlah_target, 0, ',', '.') }}</td>
            <td>
                <a href="{{ route('bulan_ka.edit', $bulan_ka->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('bulan_ka.destroy', $bulan_ka->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Yakin ingin menghapus target bulan ini?')" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
