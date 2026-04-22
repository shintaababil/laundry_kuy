@extends('adminlte::page')

@section('title', 'Tambah Service')

@section('content_header')
    <h1>Tambah Service</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('service.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nama_layanan">Nama Layanan</label>
                <input type="text" name="nama_layanan" id="nama_layanan"
                    class="form-control @error('nama_layanan') is-invalid @enderror"
                    value="{{ old('nama_layanan') }}" required>

                @error('nama_layanan')
                    <span class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="harga">Harga</label>
                <input type="text" name="harga" id="harga"
                    class="form-control @error('harga') is-invalid @enderror"
                    value="{{ old('harga') }}" required>

                @error('harga')
                    <span class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="satuan">Satuan</label>
                <input type="text" name="satuan" id="satuan"
                    class="form-control @error('satuan') is-invalid @enderror"
                    value="{{ old('satuan') }}" placeholder="Contoh: kg / pcs" required>

                @error('satuan')
                    <span class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('service.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@stop