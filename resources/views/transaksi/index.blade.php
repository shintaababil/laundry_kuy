@extends('adminlte::page')

@section('title','Data Transaksi')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1>Data Transaksi Laundry</h1>

    <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
        + Tambah Transaksi
    </a>
</div>
@stop

@section('content')

<div class="card">

<div class="card-body">

{{-- ALERT SUKSES --}}
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="table-responsive">
<table class="table table-bordered table-hover">

<thead class="thead-dark">
<tr>
<th>No</th>
<th>Customer</th>
<th>Member</th>
<th>Service</th>
<th>Total Harga</th>
<th>Diskon</th>
<th>Total Bayar</th>
<th>Status</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

@forelse($transaksis as $t)
<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $t->customer->nama_customer ?? '-' }}</td>
<td>{{ $t->member->nama_member ?? 'Non Member' }}</td>
<td>{{ $t->service->nama_layanan ?? '-' }}</td>

<td>Rp {{ number_format($t->total_harga ?? 0) }}</td>
<td>Rp {{ number_format($t->diskon ?? 0) }}</td>
<td>Rp {{ number_format($t->total_bayar ?? 0) }}</td>

<td>
@php
$status = $t->status ?? 'proses';
@endphp

<span class="badge 
@if($status == 'proses') bg-warning
@elseif($status == 'selesai') bg-success
@else bg-primary
@endif">
    {{ ucfirst($status) }}
</span>
</td>

<td class="d-flex">

<a href="{{ route('transaksi.edit', $t->id) }}"
class="btn btn-warning btn-sm mr-1">
Edit
</a>

<form action="{{ route('transaksi.destroy', $t->id) }}"
method="POST"
onsubmit="return confirm('Yakin hapus data ini?')">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">
Hapus
</button>

</form>

</td>

</tr>

@empty
<tr>
<td colspan="9" class="text-center text-muted">
Belum ada data transaksi
</td>
</tr>
@endforelse

</tbody>

</table>
</div>

</div>

</div>

{{-- PAGINATION --}}
<div class="mt-3">
    {{ $transaksis->links() }}
</div>

@stop