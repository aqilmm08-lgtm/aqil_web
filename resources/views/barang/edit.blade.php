@extends('layouts.app')
@section('content')
    @include('includes.navbar')
    <div class="container">
        <div class="row">
            <div class="d-flex justify-content-center">
                <div class="col-8">
                    <div class="card">
                        <div class="card-header">Edit Barang</div>
                        <div class="card-body">
                            <form action="/barang/update/{{ $barangs->kode_barang }}" method="post">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label for="nama_barang">Nama barang</label>
                                    <input type="text" class="form-control @error('nama_barang')
                                         is-invalid
                                     @enderror" name="nama_barang" value="{{ $barangs->nama_barang }}">
                                    @error('nama_barang')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="harga_barang">harga_barang</label>
                                    <input type="number" name="harga_barang" class="form-control @error('harga_barang')
                                         is-invalid
                                     @enderror" value="{{ $barangs->harga_barang }}">
                                    @error('harga_barang')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <button class="btn btn-primary mt-3">Update</button>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection