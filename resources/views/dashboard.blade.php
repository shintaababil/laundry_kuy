@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard Laundry</h1>
@stop

@section('content')

{{-- STAT CARDS --}}
<div class="row">

    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $totalCustomer ?? 0 }}</h3>
                <p>Total Customer</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $totalMember ?? 0 }}</h3>
                <p>Total Member</p>
            </div>
            <div class="icon">
                <i class="fas fa-id-card"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $totalService ?? 0 }}</h3>
                <p>Total Service</p>
            </div>
            <div class="icon">
                <i class="fas fa-soap"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $totalTransaksi ?? 0 }}</h3>
                <p>Total Transaksi</p>
            </div>
            <div class="icon">
                <i class="fas fa-receipt"></i>
            </div>
        </div>
    </div>

</div>

{{-- SECOND ROW --}}
<div class="row">

    <div class="col-md-6">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Pendapatan Laundry</h3>
            </div>

            <div class="card-body text-center">
                <h2 class="text-success">
                    Rp {{ number_format($totalPendapatan ?? 0) }}
                </h2>
                <p>Total pemasukan dari semua transaksi</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Status Transaksi</h3>
            </div>

            <div class="card-body">

                <p>
                    <strong>Proses:</strong>
                    <span class="badge badge-warning">
                        {{ $proses ?? 0 }}
                    </span>
                </p>

                <p>
                    <strong>Selesai:</strong>
                    <span class="badge badge-success">
                        {{ $selesai ?? 0 }}
                    </span>
                </p>

                <p>
                    <strong>Diambil:</strong>
                    <span class="badge badge-primary">
                        {{ $diambil ?? 0 }}
                    </span>
                </p>

            </div>
        </div>
    </div>

</div>


@stop