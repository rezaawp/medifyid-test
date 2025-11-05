<!DOCTYPE html>
<html>
<head>
    <title>Detail Kategori {{ $kategori->nama }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }
        h1, h2 {
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 6px;
            text-align: left;
        }
        footer {
            position: fixed;
            bottom: 0;
            text-align: right;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <h1>Kategori: {{ $kategori->nama }}</h1>
    <h2>Kode: {{ $kategori->kode }}</h2>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Item</th>
                <th>Nama Item</th>
                <th>Harga Beli</th>
                <th>Laba</th>
                <th>Supplier</th>
                <th>Jenis</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kategori->masterItems as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                <td>{{ number_format($item->laba, 0, ',', '.') }}</td>
                <td>{{ $item->supplier }}</td>
                <td>{{ $item->jenis }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <footer>
        Dicetak pada: {{ $tanggal_cetak }}
    </footer>
</body>
</html>
