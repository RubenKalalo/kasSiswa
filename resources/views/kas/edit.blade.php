@extends('layout.app')

@section('title', 'Edit Kas')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('ka.update', ['ka' => $ka->id]) }}" method="POST">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Siswa</label>
                <select name="siswa_id" class="form-select" required>
                    @foreach($siswas as $s)
                        <option value="{{ $s->id }}" {{ $ka->siswa_id == $s->id ? 'selected' : '' }}>
                            {{ $s->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ $ka->tanggal }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" value="{{ $ka->jumlah }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <input type="text" name="keterangan" class="form-control" value="{{ $ka->keterangan }}">
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('ka.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
