<?php

namespace App\Models;

use CodeIgniter\Model;

class RiwayatTransaksiModel extends Model
{
    protected $table = 'riwayat_transaksi';
    protected $primaryKey = 'id';
    protected $allowedFields = ['santri_id', 'transaksi_id', 'jenis', 'jumlah', 'saldo_sebelum', 'saldo_sesudah', 'keterangan'];
    protected $useTimestamps = false;

    public function getRiwayatSantri($santriId, $limit = 20)
    {
        return $this->where('santri_id', $santriId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}
