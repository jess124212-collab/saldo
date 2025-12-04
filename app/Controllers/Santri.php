<?php

namespace App\Controllers;

use App\Models\SantriModel;
use App\Models\TransaksiModel;
use App\Models\SaldoModel;
use App\Models\RiwayatTransaksiModel;
use CodeIgniter\Controller;
use Dompdf\Dompdf;
use Dompdf\Options;

class Santri extends Controller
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

        return view('santri/index', $data);
    }

    public function detail($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $data['santri'] = $this->santriModel->getSantriWithSaldo($id);
        $data['transaksi'] = $this->transaksiModel->getTransaksiSantri($id, 50);
        $data['username'] = session()->get('username');

        return view('santri/detail', $data);
    }

    public function printPdf($id = null)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        if ($id) {
            // PDF per santri
            $santri = $this->santriModel->getSantriWithSaldo($id);
            $transaksi = $this->transaksiModel->getTransaksiSantri($id, 100);

            $html = view('santri/pdf_laporan_single', [
                'santri' => $santri,
                'transaksi' => $transaksi
            ]);

            $filename = 'Laporan_' . $santri['nama'] . '_' . date('Y-m-d') . '.pdf';
        } else {
            // PDF semua santri
            $santriList = $this->santriModel->getAllSantriWithSaldo();
            
            $html = view('santri/pdf_laporan_all', [
                'santri_list' => $santriList,
                'tanggal' => date('d F Y')
            ]);

            $filename = 'Laporan_Semua_Santri_' . date('Y-m-d') . '.pdf';
        }

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream($filename, ['Attachment' => false]);
    }

    public function add()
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

            $this->saldoModel->insert([
                'santri_id' => $santriId,
                'saldo_akhir' => 0
            ]);

            return redirect()->to('/santri')->with('success', 'Santri berhasil ditambahkan!');
        }

        return redirect()->back()->with('error', 'Data tidak lengkap!');
    }

    public function edit($id)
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
            return redirect()->to('/santri')->with('success', 'Data santri berhasil diupdate!');
        }

        return redirect()->back()->with('error', 'Nama tidak boleh kosong!');
    }

    public function delete($id)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $this->santriModel->delete($id);
        return redirect()->to('/santri')->with('success', 'Santri berhasil dihapus!');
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

            $saldoData = $this->saldoModel->getSaldoBySantri($santriId);
            $saldoSebelum = $saldoData ? $saldoData['saldo_akhir'] : 0;
            $saldoSesudah = $saldoSebelum - $jumlah;

            $db = \Config\Database::connect();
            
            $db->transStart();
            
            $db->table('transaksi')->insert([
                'santri_id' => $santriId,
                'jenis_transaksi' => 'jajan',
                'jumlah' => $jumlah,
                'keterangan' => $keterangan,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah
            ]);
            
            $transaksiId = $db->insertID();
            
            $db->table('riwayat_transaksi')->insert([
                'santri_id' => $santriId,
                'transaksi_id' => $transaksiId,
                'jenis' => 'jajan',
                'jumlah' => $jumlah,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah,
                'keterangan' => $keterangan
            ]);

            $this->saldoModel->updateSaldoSantri($santriId, $saldoSesudah);
            
            $db->transComplete();

            return redirect()->to('/santri')->with('success', 'Transaksi jajan berhasil!');
            
        } catch (\Exception $e) {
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

            $saldoData = $this->saldoModel->getSaldoBySantri($santriId);
            $saldoSebelum = $saldoData ? $saldoData['saldo_akhir'] : 0;
            $saldoSesudah = $saldoSebelum + $jumlah;

            $db = \Config\Database::connect();
            
            $db->transStart();
            
            $db->table('transaksi')->insert([
                'santri_id' => $santriId,
                'jenis_transaksi' => 'topup',
                'jumlah' => $jumlah,
                'keterangan' => $keterangan,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah
            ]);
            
            $transaksiId = $db->insertID();
            
            $db->table('riwayat_transaksi')->insert([
                'santri_id' => $santriId,
                'transaksi_id' => $transaksiId,
                'jenis' => 'topup',
                'jumlah' => $jumlah,
                'saldo_sebelum' => $saldoSebelum,
                'saldo_sesudah' => $saldoSesudah,
                'keterangan' => $keterangan
            ]);

            $this->saldoModel->updateSaldoSantri($santriId, $saldoSesudah);
            
            $db->transComplete();

            return redirect()->to('/santri')->with('success', 'Top up berhasil!');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
