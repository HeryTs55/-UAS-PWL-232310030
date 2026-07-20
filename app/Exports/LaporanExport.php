<?php

namespace App\Exports;

use App\Models\Customer;
use Maatwebsite\Excel\Concerns\FromCollection;

class LaporanExport implements FromCollection
{
    public function collection()
    {
        return Customer::select(
            'agreement',
            'nama',
            'kelurahan',
            'bucket',
            'osp_akhir',
            'tanggal_jt',
            'payment_status'
        )->get();
    }
}