<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id';
    protected $allowedFields = ['santri_id', 'jenis_transaksi', 'jumlah', 'keterangan', 'saldo_sebelum', 'saldo_sesudah'];
    protected $useTimestamps = false;

    public function getTransaksiSantri($santriId, $limit = 10)
    {
        return $this->where('santri_id', $santriId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }
}
