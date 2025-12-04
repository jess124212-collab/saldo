<?php

namespace App\Controllers;

use App\Models\SantriModel;
use App\Models\TransaksiModel;
use App\Models\SaldoModel;
use App\Models\RiwayatTransaksiModel;
use CodeIgniter\Controller;

class Dashboard extends Controller
{
    protected $santriModel;
    protected $transaksiModel;
    protected $saldoModel;
    protected $riwayatModel;

    public function __construct()
    {
        $this->santriModel = new SantriModel();
        $this->transaksiModel = new TransaksiModel();
        $this->saldoModel = new SaldoModel();
        $this->riwayatModel = new RiwayatTransaksiModel();
    }

    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $data['username'] = session()->get('username');
        $data['santri_list'] = $this->santriModel->getAllSantriWithSaldo();

        return view('dashboard/index', $data);
    }

    public function addSantri()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $nis = $this->request->getPost('nis');
        $nama = $this->request->getPost('nama');
        $kelas = $this->request->getPost('kelas');

        if ($nis && $nama) {
            $santriId = $this->santriModel->insert([
                'nis' => $nis,
                'nama' => $nama,
                'kelas' => $kelas,
                'status' => 'aktif'
            ]);

            // Buat saldo awal 0
            $this->saldoModel->insert([
                'santri_id' => $santriId,
                'saldo_akhir' => 0
            ]);

            return redirect()->to('/dashboard')->with('success', 'Santri berhasil ditambahkan!');
        }

        return redirect()->back()->with('error', 'Data tidak lengkap!');
    }

    public function editSantri($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $nama = $this->request->getPost('nama');
        $kelas = $this->request->getPost('kelas');

        if ($nama) {
            $this->santriModel->update($id, [
                'nama' => $nama,
                'kelas' => $kelas
            ]);
            return redirect()->to('/dashboard')->with('success', 'Data santri berhasil diupdate!');
        }

        return redirect()->back()->with('error', 'Nama tidak boleh kosong!');
    }

    public function deleteSantri($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $this->santriModel->delete($id);
        return redirect()->to('/dashboard')->with('success', 'Santri berhasil dihapus!');
    }

    public function jajan()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        try {
            $santriId = $this->request->getPost('santri_id');
            $jumlah = $this->request->getPost('jumlah');
            $keterangan = $this->request->getPost('keterangan') ?: 'Jajan';

            if (!$santriId || !$jumlah || $jumlah <= 0) {
                return redirect()->back()->with('error', 'Data tidak valid!');
            }

            // Ambil saldo sekarang
            $saldoData = $this->saldoModel->getSaldoBySantri($santriId);
            $saldoSebelum = $saldoData ? $saldoData['saldo_akhir'] : 0;
            $saldoSesudah = $saldoSebelum - $jumlah; // Bisa minus!

            // Insert transaksi
            $transaksiId = $this->transaksiModel->insert([
                'santri_id' => $santriId,
                'jenis_transaksi' => 'jajan',
                'jumlah' => $jumlah,
                'keterangan' => $keterangan,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah
            ]);

            if (!$transaksiId) {
                throw new \Exception('Gagal insert transaksi');
            }

            // Insert riwayat
            $this->riwayatModel->insert([
                'santri_id' => $santriId,
                'transaksi_id' => $transaksiId,
                'jenis' => 'jajan',
                'jumlah' => $jumlah,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah,
                'keterangan' => $keterangan
            ]);

            // Update saldo
            $this->saldoModel->updateSaldoSantri($santriId, $saldoSesudah);

            return redirect()->to('/dashboard')->with('success', 'Transaksi jajan berhasil!');
            
        } catch (\Exception $e) {
            log_message('error', 'Error jajan: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function topup()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        try {
            $santriId = $this->request->getPost('santri_id');
            $jumlah = $this->request->getPost('jumlah');
            $keterangan = $this->request->getPost('keterangan') ?: 'Top up saldo';

            if (!$santriId || !$jumlah || $jumlah <= 0) {
                return redirect()->back()->with('error', 'Data tidak valid!');
            }

            // Ambil saldo sekarang
            $saldoData = $this->saldoModel->getSaldoBySantri($santriId);
            $saldoSebelum = $saldoData ? $saldoData['saldo_akhir'] : 0;
            $saldoSesudah = $saldoSebelum + $jumlah;

            // Insert transaksi
            $transaksiId = $this->transaksiModel->insert([
                'santri_id' => $santriId,
                'jenis_transaksi' => 'topup',
                'jumlah' => $jumlah,
                'keterangan' => $keterangan,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah
            ]);

            if (!$transaksiId) {
                throw new \Exception('Gagal insert transaksi');
            }

            // Insert riwayat
            $this->riwayatModel->insert([
                'santri_id' => $santriId,
                'transaksi_id' => $transaksiId,
                'jenis' => 'topup',
                'jumlah' => $jumlah,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah,
                'keterangan' => $keterangan
            ]);

            // Update saldo
            $this->saldoModel->updateSaldoSantri($santriId, $saldoSesudah);

            return redirect()->to('/dashboard')->with('success', 'Top up berhasil!');
            
        } catch (\Exception $e) {
            log_message('error', 'Error topup: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
