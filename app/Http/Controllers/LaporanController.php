<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Http\Request;
use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    /**
     * Halaman Laporan
     */
    public function index(Request $request)
    {
        $query = Customer::query();

        // Filter Bucket
        if ($request->filled('bucket')) {
            $query->where('bucket', $request->bucket);
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }

        // Filter Tanggal
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {

            $query->whereBetween('tanggal_jt', [
                $request->tanggal_awal,
                $request->tanggal_akhir
            ]);
        }

        $customers = $query
            ->orderBy('agreement')
            ->paginate(20)
            ->withQueryString();

        $buckets = Customer::select('bucket')
            ->distinct()
            ->orderBy('bucket')
            ->pluck('bucket');

        $totalCustomer = Customer::count();

        $totalTagihan = Customer::sum('osp_akhir');

        $totalPembayaran = Payment::sum('amount');

        return view('laporan.index', compact(
            'customers',
            'buckets',
            'totalCustomer',
            'totalTagihan',
            'totalPembayaran'
        ));
    }

    /**
     * Export Excel
     */
    public function exportExcel()
    {
        return Excel::download(
            new LaporanExport(),
            'laporan_collection.xlsx'
        );
    }

    /**
     * Export PDF
     */
    public function exportPdf()
    {
        $customers = Customer::orderBy('agreement')->get();

        $pdf = Pdf::loadView(
            'laporan.pdf',
            compact('customers')
        );

        return $pdf->download('laporan_collection.pdf');
    }
}