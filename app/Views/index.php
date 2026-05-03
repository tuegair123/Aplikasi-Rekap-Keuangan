<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Keuangan</title>
    <style>
        /* Mengatur font dan background dasar */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            color: #333;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 600px;
        }

        .card {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            animation: fadeIn 0.5s ease-in-out;
        }

        h2, h3 {
            margin-top: 0;
            color: #1a1a1a;
            border-bottom: 2px solid #f0f2f5;
            padding-bottom: 10px;
        }

        label {
            font-weight: 600;
            font-size: 14px;
            color: #555;
            display: block;
            margin-top: 15px;
        }

        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ccd0d5;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus, input[type="number"]:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.2);
        }

        button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 14px 20px;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            margin-top: 20px;
            transition: background-color 0.3s, transform 0.1s;
        }

        button:hover {
            background-color: #0056b3;
        }

        button:active {
            transform: scale(0.98);
        }

        button:disabled {
            background-color: #a0c4ff;
            cursor: not-allowed;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px 5px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            font-weight: 600;
            color: #888;
            font-size: 12px;
            text-transform: uppercase;
        }

        tr:hover {
            background-color: #fcfcfc;
        }

        .row-harian td {
            background-color: #f8f9fa;
            color: #555;
            padding-top: 8px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e0e0e0;
        }

        tfoot td {
            font-weight: bold;
            border-top: 2px solid #ccc;
            border-bottom: none;
            padding-top: 15px;
        }

        .badge-harga {
            background-color: #e6f2ff;
            color: #007bff;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
        }

        .badge-total {
            background-color: #d4edda;
            color: #155724;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
        }

        .text-muted {
            color: #777;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Form Input -->
    <div class="card">
        <h2>💸 Catat Hari Ini</h2>
        <form action="<?= base_url('keuangan/simpan') ?>" method="post" id="formKeuangan">
            <label for="nama_barang">Beli Apa?</label>
            <input type="text" id="nama_barang" name="nama_barang" placeholder="Cth: Kopi, Bensin, dll..." autocomplete="off" required>
            
            <label for="harga">Harganya Berapa? (Rp)</label>
            <input type="number" id="harga" name="harga" placeholder="Cth: 15000" required>
            
            <button type="submit" id="btnSubmit">Simpan Pengeluaran</button>
        </form>
    </div>
    
    <!-- Grafik Tren -->
    <div class="card">
        <h3>📈 Tren Pengeluaran</h3>
        <canvas id="expenseChart" width="400" height="200"></canvas>
    </div>

    <!-- Riwayat Tabel -->
    <div class="card">
        <h3>📊 Riwayat Terakhir</h3>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Detail Barang</th>
                    <th style="text-align: right;">Nominal</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $grand_total = 0;
                $daily_total = 0;
                $current_date = null;
                $total_items = count($pengeluaran);
                ?>
                
                <?php foreach($pengeluaran as $index => $row): ?>
                    <?php 
                    $row_date = date('d M Y', strtotime($row['tanggal_beli'])); 
                    $grand_total += $row['harga'];
                    ?>

                    <?php if ($current_date !== null && $current_date !== $row_date): ?>
                        <tr class="row-harian">
                            <td colspan="2" style="text-align: right;"><strong>Total <?= $current_date ?>:</strong></td>
                            <td style="text-align: right;"><strong>Rp <?= number_format($daily_total, 0, ',', '.') ?></strong></td>
                        </tr>
                        <?php $daily_total = 0; ?>
                    <?php endif; ?>

                    <?php 
                    $current_date = $row_date;
                    $daily_total += $row['harga']; 
                    ?>

                    <tr>
                        <td class="text-muted"><?= $row_date ?></td>
                        <td><strong><?= esc($row['nama_barang']) ?></strong></td>
                        <td style="text-align: right;">
                            <span class="badge-harga">Rp <?= number_format($row['harga'], 0, ',', '.') ?></span>
                        </td>
                    </tr>

                    <?php if ($index === $total_items - 1): ?>
                        <tr class="row-harian">
                            <td colspan="2" style="text-align: right;"><strong>Total <?= $current_date ?>:</strong></td>
                            <td style="text-align: right;"><strong>Rp <?= number_format($daily_total, 0, ',', '.') ?></strong></td>
                        </tr>
                    <?php endif; ?>

                <?php endforeach; ?>

                <?php if(empty($pengeluaran)): ?>
                    <tr>
                        <td colspan="3" style="text-align: center; color: #888;">Belum ada catatan pengeluaran.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" style="text-align: right;">Total Keseluruhan:</td>
                    <td style="text-align: right;">
                        <span class="badge-total">Rp <?= number_format($grand_total, 0, ',', '.') ?></span>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
    <!-- Kotak AI Insight -->
    <div class="card" style="background-color: #f8faff; border-left: 5px solid #4338ca;">
        <h3 style="color: #4338ca; border: none;">💡 AI Financial Insight</h3>
        <div id="ai-content">
        <p class="text-muted">⏳ Menghubungi asisten AI...</p>
        </div>
        <button onclick="getAIAnalysis()" id="btnAI" style="background-color: #4338ca; padding: 5px 15px; width: auto; font-size: 12px;">Refresh Analisis</button>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Script Simpan Pengeluaran
    document.getElementById('formKeuangan').addEventListener('submit', function() {
        const btn = document.getElementById('btnSubmit');
        btn.innerHTML = '⏳ Menyimpan...';
        setTimeout(() => { btn.disabled = true; }, 10);
    });

    // Script Grafik
    const ctx = document.getElementById('expenseChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [{
                label: 'Total Pengeluaran (Rp)',
                data: <?= json_encode($chartData) ?>,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Script Analisis AI
    function getAIAnalysis() {
    const content = document.getElementById('ai-content');
    const btn = document.getElementById('btnAI');
    
    content.innerHTML = '<p class="text-muted">⏳ AI sedang membaca datamu...</p>';
    btn.disabled = true;

    fetch('<?= base_url('keuangan/analisisAI') ?>')
        .then(response => response.json())
        .then(data => {
            // Cek apakah data.analisis ada isinya
            if (data && data.analisis) {
                // Hanya gunakan .replace() jika data.analisis adalah string
                let text = String(data.analisis).replace(/\n/g, '<br>');
                content.innerHTML = '<p style="line-height: 1.6;">' + text + '</p>';
            } else {
                content.innerHTML = '<p style="color: red;">Gagal mendapatkan teks analisis.</p>';
            }
            btn.disabled = false;
        })
        .catch(error => {
            content.innerHTML = '<p style="color: #dc3545;">Gagal memuat: ' + error.message + '</p>';
            btn.disabled = false;
        });
}
// Jalankan otomatis saat halaman selesai dimuat
document.addEventListener('DOMContentLoaded', getAIAnalysis);

    document.addEventListener('DOMContentLoaded', function() {
        getAIAnalysis();
    });
</script>

</body>
</html>