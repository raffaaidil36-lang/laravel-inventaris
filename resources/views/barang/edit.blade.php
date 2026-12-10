
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Barang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background: #fdfdfd;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            max-width: 400px;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
        }

        .btn {
            padding: 8px 16px;
            background: #f59e0b;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .back-link {
            display: inline-block;
            margin-top: 10px;
            color: #64748b;
            text-decoration: none;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-top: 5px;
        }
    </style>
</head>

<body>

    <h2>Edit Data Barang</h2>

    <form action="{{ route('barang.update', $barang->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kode Barang:</label>

            <input type="text"
                name="kode_barang"
                value="{{ old('kode_barang', $barang->kode_barang) }}"
                required>

            @error('kode_barang')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Nama Barang:</label>

            <input type="text"
                name="nama_barang"
                value="{{ old('nama_barang', $barang->nama_barang) }}"
                required>

            @error('nama_barang')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Stok:</label>

            <input type="number"
                name="stok"
                value="{{ old('stok', $barang->stok) }}"
                required>

            @error('stok')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label>Harga (Rp):</label>

            <input type="number"
                name="harga"
                value="{{ old('harga', $barang->harga) }}"
                step="0.01"
                required>

            @error('harga')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">
            Update Data
        </button>

    </form>

    <a href="{{ route('barang.index') }}" class="back-link">
        &larr; Kembali ke Daftar Barang
    </a>

</body>

</html>
