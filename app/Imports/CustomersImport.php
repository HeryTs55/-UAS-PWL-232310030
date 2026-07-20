<?php

namespace App\Imports;

use App\Models\Customer;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class CustomersImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Konversi tanggal
        $tanggalJT = null;

        if (isset($row['tanggal_jt']) && $row['tanggal_jt'] != '') {

            try {

                if (is_numeric($row['tanggal_jt'])) {

                    $tanggalJT = Date::excelToDateTimeObject(
                        $row['tanggal_jt']
                    )->format('Y-m-d');

                } else {

                    $tanggalJT = Carbon::parse(
                        $row['tanggal_jt']
                    )->format('Y-m-d');

                }

            } catch (\Exception $e) {

                $tanggalJT = null;

            }

        }

        return Customer::updateOrCreate(

            [
                'agreement' => $row['agreement'],
            ],

            [

                'nama' => $row['nama'] ?? null,

                'kelurahan' => $row['kelurahan'] ?? null,

                'product' => $row['product'] ?? null,

                'angsuran' => $row['angsuran'] ?? 0,

                'ang_ke' => $row['ang_ke'] ?? 0,

                'tenor' => $row['tenor'] ?? 0,

                'dd' => $row['dd'] ?? null,

                'osp_awal' => $row['osp_awal'] ?? 0,

                'osp_akhir' => $row['osp_akhir'] ?? 0,

                'tanggal_jt' => $tanggalJT,

                'bucket' => $row['bucket'] ?? null,

                'unit' => $row['unit'] ?? null,

                'nopol' => $row['nopol'] ?? null,

                'surveyor' => $row['surveyor'] ?? null,

                'handling_bp' => $row['handling_bp'] ?? null,

                'alamat' => $row['alamat'] ?? null,

                'telp_debitur' => $row['no_tlp_debitur'] ?? null,

                'telp_pasangan' => $row['no_tlp_pasangan'] ?? null,

                'emergency_kontak' => $row['emergency_kontak'] ?? null,

                'tempat_kerja' => $row['tempat_kerja'] ?? null,

                'alamat_tempat_kerja' => $row['alamat_tempat_kerja'] ?? null,

                'payment_status' => 'Belum Bayar',

            ]

        );
    }
}