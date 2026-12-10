
@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
    <h1>Dashboard Sistem Inventori</h1>
@stop

@section('content')

    <div class="alert alert-success">
        <h5>
            <i class="fas fa-user-check mr-2"></i>
            Selamat Datang, {{ Auth::user()->name }}!
        </h5>
        Anda berhasil login ke Sistem Inventori.
    </div>

    <div class="row">

        <div class="col-md-6">
            <div class="card card-primary">
                <div class="card-body">
                    <h5>
                        <i class="fas fa-boxes mr-2"></i>
                        Manajemen Barang
                    </h5>

                    <p>
                        Kelola data inventori barang, stok,
                        harga, dan informasi barang.
                    </p>

                    <a href="{{ route('barang.index') }}"
                       class="btn btn-primary">
                        Lihat Data Barang
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-success">
                <div class="card-body">
                    <h5>
                        <i class="fas fa-user mr-2"></i>
                        Informasi Administrator
                    </h5>

                    <p>
                        Nama: {{ Auth::user()->name }}<br>
                        Email: {{ Auth::user()->email }}
                    </p>
                </div>
            </div>
        </div>

    </div>

@stop
