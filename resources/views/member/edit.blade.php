@extends('adminlte::page')

@section('title', 'Edit Member')

@section('content_header')
    <h1>Edit Member</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">

        <form action="{{ route('member.update', $member->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_member">Nama Member</label>
                <input type="text"
                       name="nama_member"
                       id="nama_member"
                       class="form-control"
                       value="{{ old('nama_member', $member->nama_member) }}"
                       required>
            </div>

            <div class="form-group">
                <label for="diskon">Diskon (%)</label>
                <input type="number"
                       name="diskon"
                       id="diskon"
                       class="form-control"
                       value="{{ old('diskon', $member->diskon) }}"
                       placeholder="Contoh: 10">
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('member.index') }}" class="btn btn-secondary">Batal</a>

        </form>

    </div>
</div>
@stop