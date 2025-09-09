@extends('layout.app')

@section('title', 'Edit Bulan Kas')

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('bulan_ka.update', $bulan_ka->id) }}" method="POST">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Bulan</label>
                <input type="text" name="bulan" class="form-control" value="{{ $bulan_ka->bulan }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Target Jumlah</label>
                <input type="number" name="jumlah_target" class="form-control" value="{{ $bulan_ka->jumlah_target }}">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('bulan_ka.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
