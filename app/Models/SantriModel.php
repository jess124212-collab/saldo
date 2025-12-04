<?php

namespace App\Models;

use CodeIgniter\Model;

class SantriModel extends Model
{
    protected $table = 'santri';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nis', 'nama', 'kelas', 'alamat', 'no_hp', 'foto', 'status'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getAllSantriWithSaldo()
    {
        return $this->select('santri.*, saldo.saldo_akhir')
                    ->join('saldo', 'saldo.santri_id = santri.id', 'left')
                    ->where('santri.status', 'aktif')
                    ->findAll();
    }

    public function getSantriWithSaldo($santriId)
    {
        return $this->select('santri.*, saldo.saldo_akhir')
                    ->join('saldo', 'saldo.santri_id = santri.id', 'left')
                    ->where('santri.id', $santriId)
                    ->first();
    }
}
