<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Pemrograman Lanjut</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif; 
            margin: 30px;
        }
        table {
            border-collapse: collapse;
            width: 70%;
            margin-top: 20px;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid black;
            padding: 8px 12px;
            text-align: left;
        }
        .form-group {
            margin-bottom: 5px;
        }
        label {
            display: inline-block;
            width: 70px;
        }
        button {
            margin-top: 10px;
            padding: 3px 8px;
        }
    </style>
</head>
<body>

    <p>Nama : Hasannain Thauri</p>
    <p>NIM : 255150400111031</p>
    <br>

    <form action="/simpan" method="POST">
        @csrf
        <div class="form-group">
            <label>Nama :</label>
            <input type="text" name="nama" required>
        </div>
        <div class="form-group">
            <label>NIM :</label>
            <input type="text" name="nim" required>
        </div>
        <div class="form-group">
            <label>Jurusan :</label>
            <input type="text" name="jurusan" required>
        </div>
        <button type="submit">Simpan</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Jurusan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mahasiswas as $index => $mhs)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->jurusan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <form action="/hapus-semua" method="POST">
        @csrf
        <button type="submit">Hapus Semua Data</button>
    </form>

</body>
</html>