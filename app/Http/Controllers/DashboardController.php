<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Statistik Customer
        |--------------------------------------------------------------------------
        */

        $totalCustomer = Customer::count();

        $sudahBayar = Customer::where('payment_status', 'Sudah Bayar')
            ->count();

        $belumBayar = Customer::where(function ($q) {

            $q->where('payment_status', 'Belum Bayar')
                ->orWhereNull('payment_status');

        })->count();

        $achievement = $totalCustomer > 0
            ? round(($sudahBayar / $totalCustomer) * 100, 2)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Total Collection
        |--------------------------------------------------------------------------
        */

        $totalTagihan = Customer::sum('osp_akhir');

        $totalPembayaran = Payment::sum('amount');

        $collectionRate = $totalTagihan > 0
            ? round(($totalPembayaran / $totalTagihan) * 100, 2)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Target KPI
        |--------------------------------------------------------------------------
        */

        $targetCollection = 850000000;

        $persentaseTarget = $targetCollection > 0
            ? round(($totalPembayaran / $targetCollection) * 100, 2)
            : 0;

        if ($persentaseTarget > 100) {

            $persentaseTarget = 100;

        }

        $sisaTarget = max(

            $targetCollection - $totalPembayaran,

            0

        );

        /*
        |--------------------------------------------------------------------------
        | Customer Terbaru
        |--------------------------------------------------------------------------
        */

        $customerTerbaru = Customer::latest()
            ->take(10)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Statistik Bucket
        |--------------------------------------------------------------------------
        */

        $bucket = Customer::select(

                'bucket',

                DB::raw('COUNT(*) as total')

            )
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Customer Per Bucket
        |--------------------------------------------------------------------------
        */

        $customerPerBucket = Customer::select(

                'bucket',

                DB::raw('COUNT(*) as total')

            )
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Jatuh Tempo Hari Ini
        |--------------------------------------------------------------------------
        */

        $jatuhTempoHariIni = Customer::whereDate(

            'tanggal_jt',

            now()->toDateString()

        )->count();

        /*
        |--------------------------------------------------------------------------
        | Jatuh Tempo 7 Hari
        |--------------------------------------------------------------------------
        */

        $jatuhTempo7Hari = Customer::whereBetween(

            'tanggal_jt',

            [

                now()->toDateString(),

                now()->addDays(7)->toDateString()

            ]

        )->count();

        /*
        |--------------------------------------------------------------------------
        | Customer Terlambat
        |--------------------------------------------------------------------------
        */

        $customerTerlambat = Customer::whereDate(

                'tanggal_jt',

                '<',

                now()->toDateString()

            )
            ->where(function ($q) {

                $q->where('payment_status', 'Belum Bayar')

                    ->orWhereNull('payment_status');

            })
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Rata-rata Pembayaran
        |--------------------------------------------------------------------------
        */

        $rataPembayaran = Payment::avg('amount') ?? 0;

        /*
        |--------------------------------------------------------------------------
        | AI Summary
        |--------------------------------------------------------------------------
        */

        $highRisk = Customer::where('ai_risk', 'High')->count();

        $mediumRisk = Customer::where('ai_risk', 'Medium')->count();

        $lowRisk = Customer::where('ai_risk', 'Low')->count();

        /*
        |--------------------------------------------------------------------------
        | AI Customer Priority
        |--------------------------------------------------------------------------
        */

        $highRiskCustomer = Customer::where('ai_risk', 'High')
            ->orderByDesc('osp_akhir')
            ->take(5)
            ->get();

        $mediumRiskCustomer = Customer::where('ai_risk', 'Medium')
            ->orderByDesc('osp_akhir')
            ->take(5)
            ->get();

        $lowRiskCustomer = Customer::where('ai_risk', 'Low')
            ->orderByDesc('osp_akhir')
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Grafik Pembayaran Bulanan
        |--------------------------------------------------------------------------
        */
                $chart = Payment::selectRaw("
                MONTHNAME(payment_date) as bulan,
                MONTH(payment_date) as nomor_bulan,
                SUM(amount) as total
            ")
            ->groupByRaw("
                MONTH(payment_date),
                MONTHNAME(payment_date)
            ")
            ->orderBy('nomor_bulan')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Top 10 OSP
        |--------------------------------------------------------------------------
        */

        $topOSP = Customer::orderByDesc('osp_akhir')
            ->take(10)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | AI Recommendation
        |--------------------------------------------------------------------------
        */

        $aiRecommendation = [];

        if ($highRisk > 0) {

            $aiRecommendation[] = "Prioritaskan penagihan kepada customer High Risk.";

        }

        if ($customerTerlambat > 0) {

            $aiRecommendation[] = "Terdapat {$customerTerlambat} customer melewati jatuh tempo.";

        }

        if ($collectionRate < 60) {

            $aiRecommendation[] = "Collection Rate masih rendah, tingkatkan follow up collector.";

        } elseif ($collectionRate < 80) {

            $aiRecommendation[] = "Collection Rate cukup baik, pertahankan performa collector.";

        } else {

            $aiRecommendation[] = "Collection Rate sangat baik, pertahankan performa.";

        }

        if ($persentaseTarget < 100) {

            $aiRecommendation[] = "Sisa target collection Rp " .
                number_format($sisaTarget,0,',','.');

        } else {

            $aiRecommendation[] = "Target collection telah tercapai.";

        }

        /*
        |--------------------------------------------------------------------------
        | Return View
        |--------------------------------------------------------------------------
        */

        return view('dashboard', compact(

            'totalCustomer',

            'sudahBayar',

            'belumBayar',

            'achievement',

            'totalTagihan',

            'totalPembayaran',

            'collectionRate',

            'targetCollection',

            'persentaseTarget',

            'sisaTarget',

            'customerTerbaru',

            'bucket',

            'customerPerBucket',

            'jatuhTempoHariIni',

            'jatuhTempo7Hari',

            'customerTerlambat',

            'rataPembayaran',

            'chart',

            'topOSP',

            'highRisk',

            'mediumRisk',

            'lowRisk',

            'highRiskCustomer',

            'mediumRiskCustomer',

            'lowRiskCustomer',

            'aiRecommendation'

        ));
    }
}