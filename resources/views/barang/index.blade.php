<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Daftar Barang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #fdfdfd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 10px 12px;
            text-align: left;
        }

        th {
            background: #1e3a8a;
            color: white;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .btn {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
            display: inline-block;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
            margin-bottom: 10px;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
            border: none;
            cursor: pointer;
        }

        .alert {
            padding: 10px;
            background: #d1fae5;
            color: #065f46;
            margin-bottom: 15px;
            border-radius: 4px;
        }
    </style>
</head>

<body>

    <h1>Data Inventaris Barang</h1>

    {{-- Pesan sukses --}}
    @if (session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tombol tambah barang --}}
    <a href="{{ route('barang.create') }}" class="btn btn-primary">
        + Tambah Barang Baru
    </a>

    {{-- Tabel data barang --}}
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Stok</th>
                <th>Harga</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($barangs as $index => $b)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $b->kode_barang }}</td>
                    <td>{{ $b->nama_barang }}</td>
                    <td>{{ $b->stok }}</td>

                    <td>
                        Rp {{ number_format($b->harga, 0, ',', '.') }}
                    </td>

                    <td style="text-align: center;">

                        {{-- Tombol edit --}}
                        <a href="{{ route('barang.edit', $b->id) }}"
                            class="btn btn-warning">
                            Edit
                        </a>

                        {{-- Tombol hapus --}}
                        <form action="{{ route('barang.destroy', $b->id) }}"
                            method="POST"
                            style="display: inline;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="btn btn-danger"
                                onclick="return confirm('Yakin ingin menghapus barang ini?')">
                                Hapus
                            </button>

                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>