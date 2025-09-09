@extends('layout.app')

@section('title', 'Tambah Kas')

@section('content')
<div class="card">
    <div class="card-header">
        <h5>Tambah Kas</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('ka.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Siswa</label>
                <select name="siswa_id" class="form-select" required>
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($siswas as $s)
                        <option value="{{ $s->id }}">{{ $s->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input type="text" name="keterangan" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('ka.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
