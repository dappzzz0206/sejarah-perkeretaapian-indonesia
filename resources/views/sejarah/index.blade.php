<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sejarah Perkeretaapian Indonesia</title>
    <!-- MENGGUNAKAN STYLING MANUAL AGAR TIDAK TERGANTUNG INTERNET/CDN -->
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #fcf9f2; color: #334155; margin: 0; padding: 0; }
        nav { background-color: #451a03; color: #ffffff; position: sticky; top: 0; z-index: 50; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .nav-container { max-width: 1100px; margin: 0 auto; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; height: 60px; }
        .nav-logo { font-weight: bold; font-size: 1.2rem; color: #fef3c7; text-decoration: none; }
        .nav-menu a { color: #ffffff; text-decoration: none; margin-left: 20px; font-size: 0.9rem; font-weight: 500; }
        .nav-menu a:hover { color: #fef3c7; }
        header { background: linear-gradient(to right, #78350f, #92400e); color: #ffffff; padding: 40px 20px; text-align: center; }
        header h1 { margin: 0; font-size: 2.2rem; letter-spacing: 1px; }
        header p { color: #fef3c7; margin: 10px 0 0 0; font-size: 1rem; font-weight: 300; }
        main { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        h2 { font-size: 1.6rem; color: #451a03; border-bottom: 2px solid #78350f; padding-bottom: 8px; margin-bottom: 25px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-bottom: 50px; }
        .card { background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); padding: 25px; border: 1px solid #f1f5f9; display: flex; flex-direction: column; justify-content: space-between; }
        .card-header { display: flex; justify-content: space-between; align-items: start; }
        .card h3 { margin: 0; font-size: 1.3rem; color: #0f172a; }
        .badge { background-color: #fef3c7; color: #78350f; font-size: 0.75rem; padding: 4px 8px; rounded: 6px; font-weight: 600; border-radius: 4px; }
        .card .date { font-size: 0.8rem; color: #b45309; font-weight: 500; margin: 5px 0; }
        .card p { font-size: 0.9rem; color: #475569; line-height: 1.5; }
        .table-container { background: #ffffff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #f1f5f9; }
        table { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.9rem; }
        th { background-color: #f8fafc; color: #64748b; padding: 15px; font-weight: 600; border-bottom: 1px solid #e2e8f0; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: #334155; }
        tr:hover { background-color: #f8fafc; }
        .status-badge { background-color: #ecfdf5; color: #065f46; padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 500; }
        .empty-text { color: #64748b; font-style: italic; padding: 20px 0; }
    </style>
</head>
<body>

    <nav>
        <div class="nav-container">
            <a href="#" class="nav-logo">Railfans_Papar D7</a>
            <div class="nav-menu">
                <a href="#">Beranda</a>
                <a href="#stasiun">Stasiun</a>
                <a href="#armada">Koleksi Armada</a>
            </div>
        </div>
    </nav>

    <header>
        <h1>MUSEUM DIGITAL PERKERETAAPIAN</h1>
        <p>Menelusuri Jejak Sejarah Besi Tua hingga Era Modern di Indonesia</p>
    </header>

    <main>
        <!-- 🏛️ Section Stasiun -->
        <section id="stasiun">
            <h2>🏛️ Stasiun Cagar Budaya</h2>
            <div class="grid">
                @forelse($stasiunBersejarah as $stasiun)
                    <div class="card">
                        <div>
                            <div class="card-header">
                                <h3>{{ $stasiun->nama_stasiun }}</h3>
                                <span class="badge">{{ $stasiun->kode_stasiun }}</span>
                            </div>
                            <div class="date">Diresmikan: {{ $stasiun->tahun_resmian }} | Gaya: {{ $stasiun->arsitektur_gaya }}</div>
                            <p>{{ $stasiun->sejarah_singkat }}</p>
                        </div>
                    </div>
                @empty
                    <p class="empty-text">Data stasiun cagar budaya belum dimuat ke database.</p>
                @endforelse
            </div>
        </section>

        <!-- 🚂 Section Armada Perkeretaapian -->
        <section id="armada">
            <h2>🚂 Kronologi & Koleksi Armada</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nama / Seri Armada</th>
                            <th>Kategori</th>
                            <th>Pabrikan & Tahun</th>
                            <th>Catatan Sejarah</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lokomotifUap as $loko)
                            <tr>
                                <td style="font-weight: bold; color: #0f172a;">{{ $loko->seri }}</td>
                                <td><span class="badge" style="background-color: #eff6ff; color: #1d4ed8;">{{ $loko->jenis_daya }}</span></td>
                                <td>{{ $loko->pabrikan }} ({{ $loko->tahun_mulai_dinas }})</td>
                                <td style="color: #64748b; font-size: 0.85rem; max-width: 300px;">{{ $loko->deskripsi_sejarah }}</td>
                                <td><span class="status-badge">{{ $loko->status_saat_ini }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-text" style="text-align: center;">Data lokomotif dan kereta belum dimuat ke database.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

</body>
</html>
