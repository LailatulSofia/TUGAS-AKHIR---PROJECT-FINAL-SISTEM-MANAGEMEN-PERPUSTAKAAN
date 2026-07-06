<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Anggota</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            Detail Anggota
        </div>

        <div class="card-body">

            <table class="table">

                <tr>
                    <th width="220">Kode Anggota</th>
                    <td>{{ $anggota['kode'] }}</td>
                </tr>

                <tr>
                    <th>Nama Lengkap</th>
                    <td>{{ $anggota['nama'] }}</td>
                </tr>

                <tr>
                    <th>Email</th>
                    <td>{{ $anggota['email'] }}</td>
                </tr>

                <tr>
                    <th>Telepon</th>
                    <td>{{ $anggota['telepon'] }}</td>
                </tr>

                <tr>
                    <th>Alamat</th>
                    <td>{{ $anggota['alamat'] }}</td>
                </tr>

                <tr>
                    <th>Status</th>

                    <td>

                        @if($anggota['status'] == 'Aktif')
                            <span class="badge bg-success">
                                Aktif
                            </span>
                        @else
                            <span class="badge bg-danger">
                                Nonaktif
                            </span>
                        @endif

                    </td>

                </tr>

            </table>

            <a href="/anggota" class="btn btn-secondary">
                Kembali ke Daftar
            </a>

        </div>

    </div>

</div>

</body>
</html>