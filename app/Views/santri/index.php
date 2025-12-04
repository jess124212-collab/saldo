<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Santri</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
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
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .header-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 768px) {
            .header-card {
                flex-direction: column;
                gap: 15px;
                padding: 20px 15px;
            }
            
            .header-card > div:first-child {
                width: 100%;
            }
            
            .header-card h2 {
                font-size: 18px;
            }
            
            .header-card p {
                font-size: 13px;
            }
        }

        .btn-add {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }

        .santri-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
        }

        @media (max-width: 768px) {
            .santri-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
        }

        .santri-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s;
        }

        .santri-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .santri-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }

        .santri-info h3 {
            color: #333;
            margin-bottom: 5px;
        }

        .santri-nis {
            color: #666;
            font-size: 14px;
        }

        .santri-kelas {
            background: #e3f2fd;
            color: #1976d2;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .saldo-display {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
            text-align: center;
        }

        .saldo-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }

        .saldo-amount {
            font-size: 24px;
            font-weight: bold;
        }

        .saldo-positive { color: #10b981; }
        .saldo-negative { color: #ef4444; }

        .action-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-bottom: 10px;
        }

        .btn-small {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn-jajan { background: #fbbf24; color: white; }
        .btn-topup { background: #10b981; color: white; }
        .btn-edit { background: #3b82f6; color: white; }
        .btn-delete { background: #ef4444; color: white; }
        .btn-pdf { background: #8b5cf6; color: white; grid-column: 1 / -1; }

        .btn-small:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background: white;
            margin: 10% auto;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 450px;
        }

        @media (max-width: 768px) {
            .modal-content {
                margin: 20% auto;
                padding: 20px;
                width: 95%;
            }
            
            .modal-header {
                font-size: 18px;
            }
            
            .form-group input {
                font-size: 16px;
            }
        }

        .modal-header {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .modal-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-modal {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-submit { background: #667eea; color: white; }
        .btn-cancel { background: #e0e0e0; color: #666; }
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
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>

        <div class="header-card">
            <div style="display: flex; align-items: center; gap: 15px;">
                <a href="<?= base_url('dashboard') ?>" style="background: #e0e0e0; color: #333; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s;">
                    ← Back
                </a>
                <div>
                    <h2>Kelola Data Santri</h2>
                    <p style="color: #666; margin-top: 5px;">Manage santri, saldo, dan transaksi</p>
                </div>
            </div>
            <button class="btn-add" onclick="openAddModal()">➕ Tambah Santri</button>
        </div>

        <div class="santri-grid">
            <?php foreach ($santri_list as $santri): ?>
                <?php $saldo = $santri['saldo_akhir'] ?? 0; ?>
                <div class="santri-card">
                    <div class="santri-header">
                        <div class="santri-info">
                            <h3><?= esc($santri['nama']) ?></h3>
                            <div class="santri-nis">NIS: <?= esc($santri['nis']) ?></div>
                        </div>
                        <span class="santri-kelas"><?= esc($santri['kelas']) ?></span>
                    </div>

                    <div class="saldo-display">
                        <div class="saldo-label">Saldo</div>
                        <div class="saldo-amount <?= $saldo < 0 ? 'saldo-negative' : 'saldo-positive' ?>">
                            Rp <?= number_format($saldo, 0, ',', '.') ?>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <button class="btn-small btn-jajan" onclick="openJajanModal(<?= $santri['id'] ?>, '<?= esc($santri['nama']) ?>')">🍔 Jajan</button>
                        <button class="btn-small btn-topup" onclick="openTopupModal(<?= $santri['id'] ?>, '<?= esc($santri['nama']) ?>')">💰 Top Up</button>
                        <button class="btn-small btn-edit" onclick="openEditModal(<?= $santri['id'] ?>, '<?= esc($santri['nama']) ?>', '<?= esc($santri['kelas']) ?>')">✏️ Edit</button>
                        <button class="btn-small btn-delete" onclick="confirmDelete(<?= $santri['id'] ?>, '<?= esc($santri['nama']) ?>')">🗑️ Hapus</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Modals (sama seperti sebelumnya) -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">➕ Tambah Santri Baru</div>
            <form action="<?= base_url('santri/add') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label>NIS</label>
                    <input type="text" name="nis" required>
                </div>
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" required>
                </div>
                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" required>
                </div>
                <div class="modal-buttons">
                    <button type="button" class="btn-modal btn-cancel" onclick="closeModal('addModal')">Batal</button>
                    <button type="submit" class="btn-modal btn-submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">✏️ Edit Data Santri</div>
            <form id="editForm" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="nama" id="editNama" required>
                </div>
                <div class="form-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" id="editKelas" required>
                </div>
                <div class="modal-buttons">
                    <button type="button" class="btn-modal btn-cancel" onclick="closeModal('editModal')">Batal</button>
                    <button type="submit" class="btn-modal btn-submit">Update</button>
                </div>
            </form>
        </div>
    </div>

    <div id="jajanModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">🍔 Transaksi Jajan - <span id="jajanNama"></span></div>
            <form id="jajanForm" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="santri_id" id="jajanSantriId">
                <div class="form-group">
                    <label>Jumlah (Rp)</label>
                    <input type="number" name="jumlah" required min="1" placeholder="15000">
                </div>
                <div class="form-group">
                    <label>Keterangan</label>
                    <input type="text" name="keterangan" placeholder="Beli mie ayam">
                </div>
                <div class="modal-buttons">
                    <button type="button" class="btn-modal btn-cancel" onclick="closeModal('jajanModal')">Batal</button>
                    <button type="submit" class="btn-modal btn-submit">Proses</button>
                </div>
            </form>
        </div>
    </div>

    <div id="topupModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">💰 Top Up Saldo - <span id="topupNama"></span></div>
            <form id="topupForm" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="santri_id" id="topupSantriId">
                <div class="form-group">
                    <label>Jumlah (Rp)</label>
                    <input type="number" name="jumlah" required min="1" placeholder="50000">
                </div>
                <div class="form-group">
                    <label>Keterangan</label>
                    <input type="text" name="keterangan" placeholder="Top up dari orang tua">
                </div>
                <div class="modal-buttons">
                    <button type="button" class="btn-modal btn-cancel" onclick="closeModal('topupModal')">Batal</button>
                    <button type="submit" class="btn-modal btn-submit">Proses</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() { document.getElementById('addModal').style.display = 'block'; }
        function openEditModal(id, nama, kelas) {
            document.getElementById('editNama').value = nama;
            document.getElementById('editKelas').value = kelas;
            document.getElementById('editForm').action = '<?= base_url('santri/edit') ?>/' + id;
            document.getElementById('editModal').style.display = 'block';
        }
        function openJajanModal(id, nama) {
            document.getElementById('jajanSantriId').value = id;
            document.getElementById('jajanNama').textContent = nama;
            document.getElementById('jajanForm').action = '<?= base_url('santri/jajan') ?>';
            document.getElementById('jajanModal').style.display = 'block';
        }
        function openTopupModal(id, nama) {
            document.getElementById('topupSantriId').value = id;
            document.getElementById('topupNama').textContent = nama;
            document.getElementById('topupForm').action = '<?= base_url('santri/topup') ?>';
            document.getElementById('topupModal').style.display = 'block';
        }
        function closeModal(modalId) { document.getElementById(modalId).style.display = 'none'; }
        function confirmDelete(id, nama) {
            if (confirm('Yakin ingin menghapus santri ' + nama + '?')) {
                window.location.href = '<?= base_url('santri/delete') ?>/' + id;
            }
        }
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>
