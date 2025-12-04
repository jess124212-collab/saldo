<?php

namespace App\Models;

use CodeIgniter\Model;

class SaldoModel extends Model
{
    protected $table = 'saldo';
    protected $primaryKey = 'id';
    protected $allowedFields = ['santri_id', 'saldo_akhir'];
    protected $useTimestamps = false;

    public function getSaldoBySantri($santriId)
    {
        return $this->where('santri_id', $santriId)->first();
    }

    public function updateSaldoSantri($santriId, $saldoBaru)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('saldo');
        
        // Cek apakah sudah ada
        $existing = $builder->where('santri_id', $santriId)->get()->getRowArray();
        
        if ($existing) {
            // Update
            return $builder->where('santri_id', $santriId)->update(['saldo_akhir' => $saldoBaru]);
        } else {
            // Insert baru
            return $builder->insert(['santri_id' => $santriId, 'saldo_akhir' => $saldoBaru]);
        }
    }
}
