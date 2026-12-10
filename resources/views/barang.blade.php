<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Barang</title>
    <style>
        table { border-collapse: collapse; width: 60%; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #eee; }
    </style>
</head>
<body>
    <h2>Daftar Data Barang</h2>
    <table>
        <thead>
            <tr>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data_barang as $b)
            <tr>
                <td>{{ $b['kode'] }}</td>
                <td>{{ $b['nama'] }}</td>
                <td>{{ $b['stok'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>