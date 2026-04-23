@extends('layouts.app') {{-- Ganti dengan nama layout Anda --}}

@section('content')
<div class="container">
    <h2>Tambah Transaksi Pembelian</h2>
    
    <form action="{{ route('pembelian.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Pilih Pembeli</label>
            <select name="pembeli_id" class="form-control @error('pembeli_id') is-invalid @enderror">
                <option value="">-- Pilih Pembeli --</option>
                @foreach($pembelis as $pembeli)
                    <option value="{{ $pembeli->id }}">{{ $pembeli->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal_pembelian" class="form-control" value="{{ date('Y-m-d') }}">
        </div>

        <div class="mb-3">
            <label>Total Harga</label>
            <input type="number" name="total_harga" class="form-control" placeholder="0">
        </div>

        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
        <a href="{{ route('pembelian.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection