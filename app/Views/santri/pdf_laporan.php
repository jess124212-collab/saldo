<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Santri</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info-box {
            background: #f5f5f5;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .info-row {
            display: flex;
            margin-bottom: 8px;
        }
        .info-label {
            width: 150px;
            font-weight: bold;
            color: #333;
        }
        .info-value {
            color: #666;
        }
        .saldo-box {
            background: #e8f5e9;
            padding: 15px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .saldo-box.negative {
            background: #ffebee;
        }
        .saldo-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 5px;
        }
        .saldo-amount {
            font-size: 28px;
            font-weight: bold;
            color: #2e7d32;
        }
        .saldo-amount.negative {
            color: #c62828;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #333;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .jenis-topup {
            color: #2e7d32;
            font-weight: bold;
        }
        .jenis-jajan {
            color: #c62828;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #999;
            font-size: 10px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN TRANSAKSI SANTRI</h1>
        <p>Saldo Santri App</p>
        <p>Tanggal Cetak: <?= date('d F Y, H:i') ?> WIB</p>
    </div>

    <div class="info-box">
        <div class="info-row">
            <div class="info-label">NIS</div>
            <div class="info-value">: <?= esc($santri['nis']) ?></div>
        </div>
        <div class="info-row">
            <div class="info-label">Nama Santri</div>
            <div class="info-value">: <?= esc($santri['nama']) ?></div>
        </div>
        <div class="info-row">
            <div class="info-label">Kelas</div>
            <div class="info-value">: <?= esc($santri['kelas']) ?></div>
        </div>
    </div>

    <?php $saldo = $santri['saldo_akhir'] ?? 0; ?>
    <div class="saldo-box <?= $saldo < 0 ? 'negative' : '' ?>">
        <div class="saldo-label">Saldo Akhir</div>
        <div class="saldo-amount <?= $saldo < 0 ? 'negative' : '' ?>">
            Rp <?= number_format($saldo, 0, ',', '.') ?>
        </div>
    </div>

    <h3 style="margin-top: 30px; margin-bottom: 10px;">Riwayat Transaksi</h3>
    
    <?php if (!empty($transaksi)): ?>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 15%;">Tanggal</th>
                    <th style="width: 12%;">Jenis</th>
                    <th style="width: 30%;">Keterangan</th>
                    <th style="width: 15%;">Jumlah</th>
                    <th style="width: 15%;">Saldo Akhir</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($transaksi as $t): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></td>
                        <td class="jenis-<?= $t['jenis_transaksi'] ?>">
                            <?= ucfirst($t['jenis_transaksi']) ?>
                        </td>
                        <td><?= esc($t['keterangan']) ?></td>
                        <td>
                            <?= $t['jenis_transaksi'] == 'topup' ? '+' : '-' ?>
                            Rp <?= number_format($t['jumlah'], 0, ',', '.') ?>
                        </td>
                        <td>Rp <?= number_format($t['saldo_sesudah'], 0, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="text-align: center; color: #999; padding: 20px;">Belum ada transaksi</p>
    <?php endif; ?>

    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis oleh sistem Saldo Santri App</p>
        <p>© <?= date('Y') ?> Saldo Santri App. All rights reserved.</p>
    </div>
</body>
</html>
