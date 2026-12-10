@extends('adminlte::page')

@section('title', 'Data Barang')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Manajemen Inventori Barang</h1>
        <a href="{{ route('barang.create') }}" class="btn btn-primary">
            <i class="fas fa-plus mr-1"></i> Tambah Barang
        </a>
    </div>
@stop

@section('content')
    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Baris Statistik (Small Box AdminLTE) --}}
    <div class="row">
        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $totalJenisBarang }}</h3>
                    <p>Jenis Barang</p>
                </div>
                <div class="icon"><i class="fas fa-boxes"></i></div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $totalStok }}</h3>
                    <p>Total Unit Stok</p>
                </div>
                <div class="icon"><i class="fas fa-cubes"></i></div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>Rp {{ number_format($totalNilaiAset, 0, ',', '.') }}</h3>
                    <p>Total Nilai Aset</p>
                </div>
                <div class="icon"><i class="fas fa-wallet"></i></div>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $stokMenipis }}</h3>
                    <p>Stok Menipis (&le; 5)</p>
                </div>
                <div class="icon"><i class="fas fa-exclamation-triangle"></i></div>
            </div>
        </div>
    </div>

    {{-- Tabel Data Barang --}}
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Daftar Stok Gudang</h3>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped text-nowrap">
                <thead>
                    <tr>
                        <th style="width: 50px">No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Stok</th>
                        <th>Harga Satuan</th>
                        <th>Subtotal Aset</th>
                        <th style="width: 150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barangs as $index => $barang)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="badge badge-secondary">{{ $barang->kode_barang }}</span></td>
                            <td><strong>{{ $barang->nama_barang }}</strong></td>
                            <td>
                                @if ($barang->stok <= 5)
                                    <span class="badge badge-danger">{{ $barang->stok }} (Menipis)</span>
                                @else
                                    <span class="badge badge-success">{{ $barang->stok }}</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format($barang->harga, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($barang->stok * $barang->harga, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('barang.edit', $barang->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit">Edit</i>
                                </a>
                                <form action="{{ route('barang.destroy', $barang->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus {{ $barang->nama_barang }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash">Hapus</i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data barang. Silakan klik tombol "Tambah Barang".
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop