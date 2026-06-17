<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pendapatan - Premium Dark Maroon</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            /* Palette Premium Dark & Deep Maroon */
            --bg-body: #0B0B0A;        /* Hitam legam eksklusif */
            --bg-panel: #141412;       /* Abu-hitam pekat untuk panel kartu */
            --lux-maroon: #800020;     /* Merah Maron Utama */
            --lux-maroon-bright: #A51D3A; /* Maron terang untuk aksen nyala */
            --lux-maroon-glow: rgba(128, 0, 32, 0.25);
            --text-main: #F4F4F3;      /* Putih gading terang */
            --text-muted: #9E9C96;     /* Abu-abu hangat */
            --border-subtle: #242320;  /* Garis batas gelap tipis */
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
            padding-top: 140px; /* Menyesuaikan ruang untuk fixed header mewah */
        }

        /* Tipografi Mewah */
        h2, h3, h5, .brand-title {
            font-family: 'Marcellus', serif;
            font-weight: 400;
            letter-spacing: 1px;
        }

        /* Header Premium (Fixed di Atas) */
        .header-card {
            background-color: var(--bg-panel);
            border-left: 4px solid var(--lux-maroon);
            border-radius: 14px;
            padding: 22px 35px;
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 40px);
            max-width: 1320px;
            z-index: 9999;
            box-shadow: var(--card-shadow);
            border-bottom: none;
        }

        .header-card h2 {
            color: var(--text-main);
            margin: 0;
            font-size: 1.8rem;
        }

        .maroon-accent {
            color: var(--lux-maroon-bright);
            text-shadow: 0 0 15px var(--lux-maroon-glow);
        }

        /* Summary Card Total Pendapatan */
        .summary-card {
            background-color: var(--bg-panel);
            border: 1px solid var(--border-subtle);
            border-left: 4px solid var(--lux-maroon-bright);
            border-radius: 14px;
            padding: 22px;
            box-shadow: var(--card-shadow);
        }

        .summary-card .nominal {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--lux-maroon-bright);
            letter-spacing: -0.5px;
            margin-top: 5px;
            text-shadow: 0 0 15px var(--lux-maroon-glow);
        }

        /* Komponen Card & Form Kelas Atas */
        .card {
            background-color: var(--bg-panel);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
        }

        .card-header {
            font-family: 'Marcellus', serif;
            letter-spacing: 0.5px;
            padding: 18px 25px;
            font-size: 1.1rem;
            font-weight: 500;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .form-control {
            background-color: #0E0E0D;
            border: 1px solid var(--border-subtle);
            border-radius: 10px;
            padding: 12px 16px;
            color: var(--text-main);
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            background-color: #050505;
            border-color: var(--lux-maroon-bright);
            color: #FFFFFF;
            box-shadow: 0 0 12px var(--lux-maroon-glow);
        }

        /* Tombol Navigasi & Aksi Premium */
        .btn-luxury {
            border-radius: 10px;
            padding: 12px 24px;
            font-size: 0.95rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-lux-primary {
            background-color: #242320;
            color: var(--text-main);
            border: 1px solid var(--border-subtle);
        }

        .btn-lux-primary:hover {
            background-color: #33312C;
            color: #FFFFFF;
            border-color: var(--text-muted);
        }

        .btn-lux-maroon {
            background-color: var(--lux-maroon);
            color: white;
            border: 1px solid var(--lux-maroon);
        }

        .btn-lux-maroon:hover {
            background-color: var(--lux-maroon-bright);
            color: white;
            box-shadow: 0 5px 15px var(--lux-maroon-glow);
        }

        .btn-lux-outline {
            background-color: transparent;
            color: var(--text-muted);
            border: 1px solid var(--border-subtle);
        }

        .btn-lux-outline:hover {
            background-color: #1A1916;
            color: var(--text-main);
            border-color: rgba(165, 29, 58, 0.4);
        }

        /* Desain Tabel Kelas Eksekutif Dark Mode */
        .table {
            color: var(--text-main);
            margin-bottom: 0;
        }

        .table th {
            background-color: #1A1917 !important;
            color: var(--text-main) !important;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 1.5px;
            font-weight: 700;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-subtle) !important;
        }

        .table td {
            background-color: var(--bg-panel) !important;
            color: var(--text-muted) !important;
            padding: 18px 20px;
            border-bottom: 1px solid #1C1B19 !important;
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .table tr:hover td {
            background-color: #1A1916 !important;
            color: #FFFFFF !important;
        }

        .table tr:last-child td {
            border-bottom: none !important;
        }

        /* Modifikasi Elemen Badge Di Dalam Tabel */
        .badge-premium {
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .badge-buy {
            background-color: #242320;
            color: var(--text-main);
            border: 1px solid var(--border-subtle);
        }

        .badge-sell {
            background-color: rgba(128, 0, 32, 0.15);
            color: var(--lux-maroon-bright);
            border: 1px solid rgba(165, 29, 58, 0.2);
        }
    </style>
</head>
<body>

<div class="container mb-5">

    <div class="header-card d-flex justify-content-between align-items-center">
        <div>
            <h2>Manajemen <span class="maroon-accent">Pendapatan</span></h2>
            <p class="text-muted mb-0" style="font-size: 0.85rem; letter-spacing: 0.5px;">
                Input dan Kelola Data Informasi Finansial
            </p>
        </div>
        <div class="d-none d-md-block text-end">
            <span class="badge bg-dark text-muted border px-3 py-2 rounded-pill" style="border-color: var(--border-subtle) !important;">
                <i class="fa-solid fa-file-invoice-dollar maroon-accent me-1"></i> Ledger Book
            </span>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-5 col-lg-4">
            <div class="summary-card">
                <h6 class="text-muted text-uppercase tracking-wider small mb-1" style="font-weight: 700; font-size: 0.7rem; letter-spacing: 1px;">
                    <i class="fa-solid fa-wallet me-1 opacity-70"></i> Total Pendapatan (Omset)
                </h6>
                <div class="nominal">
                    Rp {{ number_format($data->sum('harga_jual'),0,',','.') }}
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4 d-flex gap-2 flex-wrap">
        <a href="/" class="btn btn-luxury btn-lux-primary">
            <i class="fa-solid fa-table-columns me-2"></i> Dashboard
        </a>
        <a href="/beban" class="btn btn-luxury btn-lux-outline">
            <i class="fa-solid fa-money-bill-transfer me-2"></i> Kelola Beban
        </a>
        <button type="button" class="btn btn-luxury btn-lux-outline" onclick="history.back()">
            <i class="fa-solid fa-arrow-left-long me-2"></i> Kembali
        </button>
    </div>

    @if(session('success'))
        <div class="alert border-0 px-4 py-3 rounded-4 mb-4 text-white" style="background-color: var(--lux-maroon); box-shadow: 0 0 15px var(--lux-maroon-glow); font-weight: 600;">
            <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header text-main border-0 pt-4 pb-0" style="background-color: transparent;">
            <h5><i class="fa-solid fa-magnifying-glass maroon-accent me-2"></i> Pencarian Pendapatan</h5>
        </div>
        <div class="card-body">
            <form action="/pendapatan" method="GET">
                <div class="row g-3">
                    <div class="col-md-9">
                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Cari berdasarkan keterangan transaksi eksekutif..."
                            value="{{ $keyword ?? '' }}">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-luxury btn-lux-maroon w-100">
                            Cari
                        </button>
                        <a href="/pendapatan" class="btn btn-luxury btn-lux-outline">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header text-white" style="background-color: var(--lux-maroon); border: none;">
            <i class="fa-solid fa-pen-to-square me-2"></i> Form Input Pendapatan Baru
        </div>
        <div class="card-body p-4">
            <form action="/pendapatan" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label"><i class="fa-solid fa-calendar-days me-1"></i> Waktu Transaksi</label>
                    <input
                        type="datetime-local"
                        name="tanggal"
                        class="form-control"
                        value="{{ date('Y-m-d\TH:i') }}"
                        required>
                </div>

                <div class="mb-4">
                    <label class="form-label"><i class="fa-solid fa-paragraph me-1"></i> Keterangan Akun</label>
                    <input
                        type="text"
                        name="keterangan"
                        class="form-control"
                        placeholder="Contoh: Penjualan Portofolio Produk Utama"
                        required>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <label class="form-label"><i class="fa-solid fa-basket-shopping me-1"></i> Harga Beli (Modal)</label>
                        <input
                            type="number"
                            name="harga_beli"
                            class="form-control"
                            placeholder="Masukkan nominal harga beli"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"><i class="fa-solid fa-coins me-1"></i> Harga Jual (Omset)</label>
                        <input
                            type="number"
                            name="harga_jual"
                            class="form-control"
                            placeholder="Masukkan nominal harga jual"
                            required>
                    </div>
                </div>

                <button type="submit" class="btn btn-luxury btn-lux-maroon px-4">
                    <i class="fa-solid fa-cloud-arrow-up me-2"></i> Simpan Record Pendapatan
                </button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header text-main border-bottom pt-4 pb-3" style="background-color: transparent;">
            <h5><i class="fa-solid fa-list-check maroon-accent me-2"></i> Daftar Record Pendapatan</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th width="80" class="text-center">No</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th width="180" class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                        <tr>
                            <td class="text-center text-muted">{{ $loop->iteration }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td style="font-weight: 500; color: var(--text-main);">{{ $item->keterangan }}</td>
                            <td>
                                <span class="badge-premium badge-buy">
                                    <i class="fa-solid fa-arrow-down-long text-muted"></i> Rp {{ number_format($item->harga_beli,0,',','.') }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-premium badge-sell">
                                    <i class="fa-solid fa-arrow-up-long text-danger"></i> Rp {{ number_format($item->harga_jual,0,',','.') }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="/pendapatan/{{ $item->id }}/edit" class="btn btn-luxury btn-lux-outline btn-sm py-2">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </a>
                                    <form action="/pendapatan/{{ $item->id }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data premium ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm py-2" style="border-radius: 10px;">
                                            <i class="fa-solid fa-trash-can"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5" style="background-color: var(--bg-panel) !important;">
                                <i class="fa-solid fa-box-open d-block mb-3 fs-3 opacity-40 maroon-accent"></i>
                                Belum ada data pendapatan yang tercatat dalam ledger.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

</body>
</html>