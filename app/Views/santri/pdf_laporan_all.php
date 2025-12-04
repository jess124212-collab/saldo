<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Semua Santri</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 15px;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .summary-box {
            background: #f5f5f5;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            display: flex;
            justify-content: space-around;
        }
        .summary-item {
            text-align: center;
        }
        .summary-label {
            font-size: 10px;
            color: #666;
            margin-bottom: 5px;
        }
        .summary-value {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th {
            background: #333;
            color: white;
            padding: 10px 8px;
            text-align: left;
            font-weight: bold;
            font-size: 11px;
        }
        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            font-size: 11px;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .saldo-positive {
            color: #2e7d32;
            font-weight: bold;
        }
        .saldo-negative {
            color: #c62828;
            font-weight: bold;
        }
        .status-aktif {
            background: #c8e6c9;
            color: #2e7d32;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            color: #999;
            font-size: 9px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .total-row {
            background: #e3f2fd !important;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN SALDO SEMUA SANTRI</h1>
        <p>Saldo Santri App</p>
        <p>Tanggal Cetak: <?= date('d F Y, H:i') ?> WIB</p>
    </div>

    <?php 
    $totalSantri = count($santri_list);
    $totalSaldoPositif = 0;
    $totalSaldoNegatif = 0;
    $totalSaldoKeseluruhan = 0;
    
    foreach ($santri_list as $s) {
        $saldo = $s['saldo_akhir'] ?? 0;
        $totalSaldoKeseluruhan += $saldo;
        if ($saldo > 0) {
            $totalSaldoPositif += $saldo;
        } else {
            $totalSaldoNegatif += abs($saldo);
        }
    }
    ?>

    <div class="summary-box">
        <div class="summary-item">
            <div class="summary-label">Total Santri</div>
            <div class="summary-value"><?= $totalSantri ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Total Saldo Positif</div>
            <div class="summary-value" style="color: #2e7d32;">Rp <?= number_format($totalSaldoPositif, 0, ',', '.') ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Total Hutang</div>
            <div class="summary-value" style="color: #c62828;">Rp <?= number_format($totalSaldoNegatif, 0, ',', '.') ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Saldo Keseluruhan</div>
            <div class="summary-value" style="color: <?= $totalSaldoKeseluruhan >= 0 ? '#2e7d32' : '#c62828' ?>;">
                Rp <?= number_format($totalSaldoKeseluruhan, 0, ',', '.') ?>
            </div>
        </div>
    </div>

    <h3 style="margin-top: 20px; margin-bottom: 10px;">Daftar Santri & Saldo</h3>
    
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">NIS</th>
                <th style="width: 30%;">Nama Santri</th>
                <th style="width: 15%;">Kelas</th>
                <th style="width: 20%;">Saldo</th>
                <th style="width: 10%;">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($santri_list as $santri): ?>
                <?php $saldo = $santri['saldo_akhir'] ?? 0; ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($santri['nis']) ?></td>
                    <td><?= esc($santri['nama']) ?></td>
                    <td><?= esc($santri['kelas']) ?></td>
                    <td class="<?= $saldo < 0 ? 'saldo-negative' : 'saldo-positive' ?>">
                        Rp <?= number_format($saldo, 0, ',', '.') ?>
                    </td>
                    <td>
                        <span class="status-aktif"><?= ucfirst($santri['status']) ?></span>
                    </td>
                </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="4" style="text-align: right; padding-right: 10px;">TOTAL KESELURUHAN:</td>
                <td class="<?= $totalSaldoKeseluruhan < 0 ? 'saldo-negative' : 'saldo-positive' ?>">
                    Rp <?= number_format($totalSaldoKeseluruhan, 0, ',', '.') ?>
                </td>
                <td></td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 20px; padding: 15px; background: #fff3cd; border-left: 4px solid #ffc107; border-radius: 5px;">
        <strong>Keterangan:</strong>
        <ul style="margin: 10px 0 0 20px; padding: 0;">
            <li>Saldo <span style="color: #2e7d32; font-weight: bold;">Hijau</span> = Saldo Positif</li>
            <li>Saldo <span style="color: #c62828; font-weight: bold;">Merah</span> = Saldo Minus (Hutang)</li>
            <li>Total Hutang: Rp <?= number_format($totalSaldoNegatif, 0, ',', '.') ?></li>
        </ul>
    </div>

    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis oleh sistem Saldo Santri App</p>
        <p>© <?= date('Y') ?> Saldo Santri App. All rights reserved.</p>
    </div>
</body>
</html>
