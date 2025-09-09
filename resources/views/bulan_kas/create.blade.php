@extends('layout.app')

@section('title', 'Tambah Bulan Kas')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('bulan_ka.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Bulan</label>
                <input type="text" name="bulan" class="form-control" required placeholder="Contoh: Januari 2025">
            </div>
            <div class="mb-3">
                <label class="form-label">Target Jumlah</label>
                <input type="number" name="jumlah_target" class="form-control" placeholder="Contoh: 500000">
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ route('bulan_ka.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
