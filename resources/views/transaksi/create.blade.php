@extends('adminlte::page')

@section('title','Tambah Transaksi')

@section('content_header')
<h1>Tambah Transaksi</h1>
@stop

@section('content')

<div class="card">
<div class="card-body">

<form action="{{ route('transaksi.store') }}" method="POST">
@csrf

{{-- CUSTOMER --}}
<div class="form-group">
<label>Customer</label>
<select name="customer_id" class="form-control" required>
<option value="">-- Pilih Customer --</option>
@foreach($customers as $c)
<option value="{{ $c->id }}">{{ $c->nama_customer }}</option>
@endforeach
</select>
</div>

{{-- MEMBER --}}
<div class="form-group">
<label>Member</label>
<select name="member_id" class="form-control">
<option value="">Non Member</option>
@foreach($members as $m)
<option value="{{ $m->id }}">{{ $m->nama_member }}</option>
@endforeach
</select>
</div>

{{-- SERVICE --}}
<div class="form-group">
<label>Service</label>
<select name="service_id" class="form-control" required>
<option value="">-- Pilih Service --</option>
@foreach($services as $s)
<option value="{{ $s->id }}">
{{ $s->nama_layanan }} - Rp {{ $s->harga }}
</option>
@endforeach
</select>
</div>

{{-- BERAT --}}
<div class="form-group">
<label>Berat (Kg)</label>
<input type="number" name="berat" class="form-control" step="0.1" required>
</div>

{{-- STATUS --}}
<div class="form-group">
<label>Status</label>
<select name="status" class="form-control">
<option value="proses">Proses</option>
<option value="selesai">Selesai</option>
<option value="diambil">Diambil</option>
</select>
</div>

<button class="btn btn-primary">Simpan</button>
<a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>

@stop