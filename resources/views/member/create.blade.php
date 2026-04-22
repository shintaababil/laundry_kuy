@extends('adminlte::page')

@section('title', 'Tambah Member')

@section('content_header')
    <h1>Tambah Member</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">

        <form action="{{ route('member.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nama_member">Nama Member</label>
                <input type="text" name="nama_member" id="nama_member"
                    class="form-control @error('nama_member') is-invalid @enderror"
                    value="{{ old('nama_member') }}" required>

                @error('nama_member')
                    <span class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group">
                <label for="diskon">Diskon (%)</label>
                <input type="number" name="diskon" id="diskon"
                    class="form-control @error('diskon') is-invalid @enderror"
                    value="{{ old('diskon') }}"
                    placeholder="Contoh: 10">

                @error('diskon')
                    <span class="invalid-feedback">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('member.index') }}" class="btn btn-secondary">Batal</a>
        </form>

    </div>
</div>
@stop