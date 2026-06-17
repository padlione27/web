<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAHMAT AKUNTANSI Dashboard - Premium Dark Maroon</title>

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
        }

        /* Tipografi Mewah */
        h1, h2, h3, h5, .brand-title {
            font-family: 'Marcellus', serif;
            font-weight: 400;
            letter-spacing: 1.5px;
        }

        /* Header Premium */
        .header-card {
            background-color: var(--bg-panel);
            border-left: 4px solid var(--lux-maroon);
            border-radius: 14px;
            padding: 25px 35px;
            box-shadow: var(--card-shadow);
            border-bottom: none;
        }

        .header-card h1 {
            color: var(--text-main);
            font-size: 2rem;
            margin: 0;
            text-transform: uppercase;
        }

        .maroon-accent {
            color: var(--lux-maroon-bright);
            text-shadow: 0 0 15px var(--lux-maroon-glow);
        }

        /* Tombol Navigasi Samping (Sidebar-style Layout) */
        .btn-premium {
            background-color: var(--bg-panel);
            color: var(--text-main);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 18px 22px;
            font-size: 14px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1);
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none;
            margin-bottom: 15px;
        }

        .btn-premium:hover {
            transform: translateX(5px);
            color: #FFFFFF;
            border-color: var(--lux-maroon-bright);
            background-color: #1A1916;
            box-shadow: 0 5px 20px var(--lux-maroon-glow);
        }

        .btn-premium i.main-icon {
            color: var(--lux-maroon-bright);
            font-size: 1.2rem;
        }

        /* Finansial Card Mewah */
        .luxury-card {
            background-color: var(--bg-panel);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            padding: 30px 25px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .luxury-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: transparent;
            transition: background 0.3s ease;
        }

        .luxury-card:hover {
            border-color: rgba(165, 29, 58, 0.4);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.7);
            transform: translateY(-2px);
        }

        .luxury-card.profit-card::before {
            background: var(--lux-maroon-bright);
        }

        /* Ikon Badge Minimalis Elegan */
        .icon-badge-elegant {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-subtle);
            color: var(--lux-maroon-bright);
            background-color: rgba(128, 0, 32, 0.1);
        }

        .luxury-card.profit-card .icon-badge-elegant {
            background-color: var(--lux-maroon-bright);
            color: var(--text-main);
            border-color: var(--lux-maroon-bright);
            box-shadow: 0 0 15px var(--lux-maroon-glow);
        }

        .nominal {
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: #FFFFFF;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .card-label {
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 0.7rem;
            font-weight: 700;
            margin-bottom: 6px;
        }

        /* Tabel Kelas Eksekutif - Dark Mode */
        .premium-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .premium-table th {
            background-color: #1A1917 !important;
            color: var(--text-main);
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 1.5px;
            font-weight: 700;
            padding: 15px 18px;
            border-top: 1px solid var(--border-subtle);
            border-bottom: 1px solid var(--border-subtle);
        }

        .premium-table th:first-child { border-left: 1px solid var(--border-subtle); border-radius: 8px 0 0 8px; }
        .premium-table th:last-child { border-right: 1px solid var(--border-subtle); border-radius: 0 8px 8px 0; }

        .premium-table td {
            padding: 18px 18px;
            color: var(--text-muted);
            border-bottom: 1px solid #1C1B19;
            font-size: 0.9rem;
        }

        .premium-table tr:last-child td {
            border-bottom: none;
        }

        .premium-table tr td:first-child { font-weight: 500; color: var(--text-main); }
        .premium-table tr td:last-child { text-align: right; font-weight: 700; color: #FFFFFF; }

        /* Highlight khusus baris Laba Bersih */
        .premium-table tr.profit-row td {
            background-color: rgba(128, 0, 32, 0.15);
        }
        .premium-table tr.profit-row td:first-child { border-radius: 10px 0 0 10px; font-weight: 700; color: var(--lux-maroon-bright); }
        .premium-table tr.profit-row td:last-child { border-radius: 0 10px 10px 0; color: var(--lux-maroon-bright); font-size: 1rem; }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 60px;
            padding-bottom: 30px;
            font-size: 10px;
            letter-spacing: 3px;
            color: var(--text-muted);
            text-transform: uppercase;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="container py-4">

    <div class="row mb-4">
        <div class="col-12">
            <div class="header-card d-flex justify-content-between align-items-center">
                <div>
                    <h1>RAHMAT <span class="maroon-accent">AKUNTANSI</span></h1>
                    <p class="mb-0 text-muted" style="font-size: 0.85rem; letter-spacing: 0.5px;">
                        Executive Accounting Intelligence System
                    </p>
                </div>
                <div class="d-none d-md-block text-end">
                    <span class="badge bg-dark text-muted border px-3 py-2 rounded-pill" style="border-color: var(--border-subtle) !important;">
                        <i class="fa-solid fa-fingerprint maroon-accent me-1"></i> Biometric Secured Protocol
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-3">
            <div class="sticky-top" style="top: 24px; z-index: 10;">
                <p class="text-uppercase text-muted fw-bold mb-3" style="font-size: 0.75rem; letter-spacing: 1.5px;">Sistem Navigasi</p>
                <a href="/pendapatan" class="btn-premium">
                    <span><i class="fa-solid fa-file-invoice-dollar main-icon me-2"></i> Catat Pendapatan</span>
                    <i class="fa-solid fa-arrow-right text-muted opacity-50" style="font-size: 0.8rem;"></i>
                </a>
                <a href="/beban" class="btn-premium">
                    <span><i class="fa-solid fa-receipt main-icon me-2"></i> Alokasi Beban</span>
                    <i class="fa-solid fa-arrow-right text-muted opacity-50" style="font-size: 0.8rem;"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-9">
            
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="luxury-card d-flex flex-column align-items-start h-100">
                        <div class="icon-badge-elegant">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <p class="card-label">Total Revenue</p>
                        <div class="nominal">
                            Rp {{ number_format($totalPendapatan,0,',','.') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="luxury-card d-flex flex-column align-items-start h-100">
                        <div class="icon-badge-elegant">
                            <i class="fa-solid fa-money-bill-transfer"></i>
                        </div>
                        <p class="card-label">Total Expenses</p>
                        <div class="nominal">
                            Rp {{ number_format($totalBeban,0,',','.') }}
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="luxury-card profit-card d-flex flex-column align-items-start h-100">
                        <div class="icon-badge-elegant">
                            <i class="fa-solid fa-vault"></i>
                        </div>
                        <p class="card-label" style="color: var(--lux-maroon-bright)">Net Income (Laba)</p>
                        <div class="nominal" style="color: var(--lux-maroon-bright)">
                            Rp {{ number_format($labaBersih,0,',','.') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-xl-7">
                    <div class="luxury-card h-100">
                        <h5 class="mb-4 text-main" style="font-size: 1.1rem;">
                            <i class="fa-solid fa-chart-line me-2 maroon-accent"></i> Realization Analytics
                        </h5>
                        <div class="p-1">
                            <canvas id="myChart" style="max-height: 260px;"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-xl-5">
                    <div class="luxury-card h-100">
                        <h5 class="mb-4 text-main" style="font-size: 1.1rem;">
                            <i class="fa-solid fa-file-shield me-2 maroon-accent"></i> Executive Summary
                        </h5>
                        <table class="premium-table">
                            <thead>
                                <tr>
                                    <th>Account Category</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Gross Operating Revenue</td>
                                    <td>Rp {{ number_format($totalPendapatan,0,',','.') }}</td>
                                </tr>
                                <tr>
                                    <td>Operating Expenses</td>
                                    <td>Rp {{ number_format($totalBeban,0,',','.') }}</td>
                                </tr>
                                <tr class="profit-row">
                                    <td>Net Income (Surplus)</td>
                                    <td>Rp {{ number_format($labaBersih,0,',','.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="footer">
        <p>A.F.E.A.S // RAHMAT AKUNTANSI EXECUTIVE ACCOUNTING SYSTEM // DOMAIN V2.6</p>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('myChart');

// Konfigurasi Default Font Chart.js untuk Dark Mode
Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
Chart.defaults.color = "#9E9C96";

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['TOTAL REVENUE', 'TOTAL EXPENSES'],
        datasets: [{
            data: [
                {{ $totalPendapatan }},
                {{ $totalBeban }}
            ],
            backgroundColor: [
                '#800020',          /* Maron Utama untuk Revenue */
                '#242320'           /* Abu Gelap Kontras untuk Expenses */
            ],
            hoverBackgroundColor: [
                '#A51D3A',
                '#2F2E2A'
            ],
            borderWidth: 0,
            borderRadius: 8, 
            borderSkipped: false,
            barThickness: 40
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false } 
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { 
                    color: '#9E9C96',
                    font: { size: 10 },
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                },
                grid: { color: '#1C1B19' } /* Grid gelap samar */
            },
            x: {
                ticks: { color: '#F4F4F3', font: { weight: '600', size: 10 } },
                grid: { display: false }
            }
        }
    }
});
</script>

</body>
</html>