<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Beban</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #111827;
            color: #e5e7eb;
            padding-top: 130px;
        }

        .header-card {
            background: #1f2937;
            color: #ffffff;
            border-radius: 12px;
            padding: 25px;
            position: fixed;
            top: 15px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 24px);
            max-width: 1320px;
            z-index: 9999;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            border-bottom: 3px solid #198754; 
        }

        .summary-card {
            background-color: #1f2937;
            border: 1px solid #374151;
            border-radius: 10px;
            padding: 20px;
            color: #ffffff;
        }
        .summary-card .nominal {
            font-size: 1.5rem;
            font-weight: bold;
            color: #f87171; 
        }

        .card {
            background-color: #1f2937;
            border: 1px solid #374151;
            color: #e5e7eb;
        }
        
        .form-control {
            background-color: #111827;
            border: 1px solid #4b5563;
            color: #ffffff;
        }
        .form-control:focus {
            background-color: #111827;
            border-color: #198754;
            color: #ffffff;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.25);
        }

        .table {
            color: #e5e7eb;
            border-color: #374151;
        }
        th {
            background-color: #111827 !important;
            color: #ffffff !important;
        }
        td {
            background-color: #1f2937 !important;
            color: #e5e7eb !important;
            vertical-align: middle;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <div class="header-card shadow mb-4">
        <h2>Manajemen Beban</h2>
        <p class="text-muted mb-0">
            Input dan Kelola Data Beban
        </p>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="summary-card shadow">
                <h6 class="text-muted">Total Beban</h6>
                <div class="nominal">
                    Rp {{ number_format($data->sum('nominal'),0,',','.') }}
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4 d-flex gap-2">
        <a href="/" class="btn btn-primary" style="background-color: #0d6efd; border-color: #0d6efd;">
            Dashboard
        </a>
        <a href="/pendapatan" class="btn btn-success" style="background-color: #198754; border-color: #198754;">
            Kelola Pendapatan
        </a>
        <a href="/" class="btn btn-secondary" style="background-color: #4b5563; border-color: #4b5563;">
            Close
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success bg-success text-white border-0">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header text-white" style="background-color: #198754; font-weight: 500;">
            <span>➕</span> Form Input Beban
        </div>
        <div class="card-body">
            <form action="/beban" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Tanggal</label>
                    <input
                        type="datetime-local"
                        id="jam_laptop_beban"
                        name="tanggal"
                        class="form-control"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <input
                        type="text"
                        name="keterangan"
                        class="form-control"
                        placeholder="Contoh: Gaji Karyawan"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nominal</label>
                    <input
                        type="number"
                        name="nominal"
                        class="form-control"
                        placeholder="Masukkan nominal"
                        required>
                </div>

                <button type="submit" class="btn btn-success" style="background-color: #198754; border-color: #198754;">
                    💾 Simpan Beban
                </button>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header text-white" style="background-color: #1f2937; border-bottom: 1px solid #374151;">
            📋 Daftar Beban
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Nominal</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td>{{ $item->keterangan }}</td>
                            <td>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-6">
                                    Rp {{ number_format($item->nominal,0,',','.') }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="/beban/{{ $item->id }}/edit" class="btn btn-warning btn-sm text-dark">
                                        Edit
                                    </a>
                                    <form action="/beban/{{ $item->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Belum ada data beban
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', (event) => {
        const inputTanggal = document.getElementById('jam_laptop_beban');
        if (inputTanggal) {
            const sekarang = new Date();
            const offsetMiliDetik = sekarang.getTimezoneOffset() * 60000;
            const waktuLokalISO = (new Date(sekarang - offsetMiliDetik)).toISOString().slice(0, 16);
            inputTanggal.value = waktuLokalISO;
        }
    });
</script>

</body>
</html>