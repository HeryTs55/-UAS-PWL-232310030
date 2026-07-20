<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [

        'agreement',
        'nama',
        'kelurahan',
        'product',
        'bucket',
        'angsuran',
        'ang_ke',
        'tenor',
        'dd',
        'osp_awal',
        'osp_akhir',
        'tanggal_jt',
        'unit',
        'nopol',
        'alamat',
        'telp_debitur',
        'telp_pasangan',
        'emergency_kontak',
        'tempat_kerja',
        'alamat_tempat_kerja',
        'surveyor',
        'handling_bp',
        'payment_status',

        // =====================
        // AI
        // =====================

        'ai_risk',
        'ai_recommendation'

    ];

    public function payments()
    {
        return $this->hasMany(\App\Models\Payment::class);
    }
}