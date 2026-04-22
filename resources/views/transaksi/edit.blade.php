@extends('adminlte::page')

@section('title','Edit Transaksi')

@section('content_header')
<h1>Edit Transaksi</h1>
@stop

@section('content')

<div class="card">
<div class="card-body">

<form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
@csrf
@method('PUT')

{{-- CUSTOMER --}}
<div class="form-group">
<label>Customer</label>
<select name="customer_id" class="form-control" required>
@foreach($customers as $c)
<option value="{{ $c->id }}"
{{ $transaksi->customer_id == $c->id ? 'selected' : '' }}>
{{ $c->nama_customer }}
</option>
@endforeach
</select>
</div>

{{-- MEMBER --}}
<div class="form-group">
<label>Member</label>
<select name="member_id" class="form-control">
<option value="">Non Member</option>
@foreach($members as $m)
<option value="{{ $m->id }}"
{{ $transaksi->member_id == $m->id ? 'selected' : '' }}>
{{ $m->nama_member }}
</option>
@endforeach
</select>
</div>

{{-- SERVICE --}}
<div class="form-group">
<label>Service</label>
<select name="service_id" class="form-control" required>
@foreach($services as $s)
<option value="{{ $s->id }}"
{{ $transaksi->service_id == $s->id ? 'selected' : '' }}>
{{ $s->nama_layanan }} - Rp {{ $s->harga }}
</option>
@endforeach
</select>
</div>

{{-- BERAT --}}
<div class="form-group">
<label>Berat (Kg)</label>
<input type="number" name="berat" class="form-control"
value="{{ $transaksi->berat }}" step="0.1" required>
</div>

{{-- STATUS --}}
<div class="form-group">
<label>Status</label>
<select name="status" class="form-control">
<option value="proses" {{ $transaksi->status == 'proses' ? 'selected' : '' }}>Proses</option>
<option value="selesai" {{ $transaksi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
<option value="diambil" {{ $transaksi->status == 'diambil' ? 'selected' : '' }}>Diambil</option>
</select>
</div>

<button class="btn btn-primary">Update</button>
<a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Batal</a>

</form>

</div>
</div>

@stop