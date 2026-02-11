@extends('layouts.app')
@section('content')
@include('includes.navbar')
<div class="container">
    <div class="row">
        <div class="d-flex justify-content-center">
            <div class="col-8">
                @if (session()->has('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <div class="card">
                    <div class="card-header">Data Penjualan</div>
                    <div class="card-body">
                        <div class="d-flex justify-content-end mb-3">
                            <a class="btn btn-secondary" href="{{ route('penjualan.create') }}">Tambah Penjualan</a>
                        </div>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Faktur</th>
                                    <th>Pelanggan</th>
                                    <th>Tanggal Penjualan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($penjualans as $pj)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $pj->faktur }}</td>
                                        <td>{{ $pj->pelanggan->nama_pelanggan }}</td>
                                        <td>{{ $pj->tanggal_penjualan }}</td>
                                        <td>
                                            <a href="{{ route('penjualan.edit', $pj->faktur) }}" class="btn btn-warning">Edit</a>
                                            <form action="{{ route('penjualan.destroy', $pj->faktur) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Tidak Ada Data Penjualan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
