<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Saldo Santri</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 15px 20px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar h1 { font-size: 18px; }

        .nav-links {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 5px;
            transition: all 0.3s;
            font-size: 14px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 6px 15px;
            border: 2px solid white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 10px;
                padding: 15px;
            }
            
            .navbar h1 {
                font-size: 16px;
            }
            
            .nav-links {
                width: 100%;
                justify-content: center;
                font-size: 12px;
            }
            
            .nav-link {
                padding: 5px 10px;
                font-size: 12px;
            }
            
            .btn-logout {
                padding: 5px 12px;
                font-size: 12px;
            }
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        @media (max-width: 768px) {
            .container {
                margin: 20px auto;
                padding: 0 15px;
            }
        }

        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 40px;
            color: white;
            margin-bottom: 30px;
            text-align: center;
        }

        .welcome-card h2 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .welcome-card {
                padding: 25px 20px;
                border-radius: 15px;
            }
            
            .welcome-card h2 {
                font-size: 22px;
            }
            
            .welcome-card p {
                font-size: 14px;
            }
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .stat-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }

        .quick-actions {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .quick-actions h3 {
            margin-bottom: 20px;
            color: #333;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        @media (max-width: 768px) {
            .action-buttons {
                grid-template-columns: 1fr;
            }
        }

        .action-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-decoration: none;
            text-align: center;
            font-weight: 600;
            transition: all 0.3s;
            display: block;
        }

        .action-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .action-btn-icon {
            font-size: 30px;
            display: block;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>💰 Saldo Santri App</h1>
        <div class="nav-links">
            <a href="<?= base_url('dashboard') ?>" class="nav-link">📊 Dashboard</a>
            <a href="<?= base_url('santri') ?>" class="nav-link">👥 Kelola Santri</a>
            <span style="color: white;">Halo, <?= esc($username) ?>!</span>
            <a href="<?= base_url('logout') ?>" class="btn-logout">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-card">
            <h2>Selamat Datang, <?= esc($username) ?>! 👋</h2>
            <p style="opacity: 0.9; font-size: 16px;">Dashboard Manajemen Saldo Santri</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-label">Total Santri</div>
                <div class="stat-value"><?= count($santri_list) ?></div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-label">Total Saldo Positif</div>
                <div class="stat-value" style="color: #10b981;">
                    <?php 
                    $positif = 0;
                    foreach ($santri_list as $s) {
                        if (($s['saldo_akhir'] ?? 0) > 0) $positif++;
                    }
                    echo $positif;
                    ?>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⚠️</div>
                <div class="stat-label">Saldo Minus (Hutang)</div>
                <div class="stat-value" style="color: #ef4444;">
                    <?php 
                    $minus = 0;
                    foreach ($santri_list as $s) {
                        if (($s['saldo_akhir'] ?? 0) < 0) $minus++;
                    }
                    echo $minus;
                    ?>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-label">Santri Aktif</div>
                <div class="stat-value">
                    <?php 
                    $aktif = 0;
                    foreach ($santri_list as $s) {
                        if ($s['status'] == 'aktif') $aktif++;
                    }
                    echo $aktif;
                    ?>
                </div>
            </div>
        </div>

        <div class="quick-actions">
            <h3>⚡ Quick Actions</h3>
            <div class="action-buttons">
                <a href="<?= base_url('santri') ?>" class="action-btn">
                    <span class="action-btn-icon">👥</span>
                    Kelola Santri
                </a>
                <a href="<?= base_url('laporan/pdf') ?>" class="action-btn" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);" target="_blank">
                    <span class="action-btn-icon">📄</span>
                    Cetak Laporan PDF
                </a>
            </div>
        </div>
    </div>
</body>
</html>
