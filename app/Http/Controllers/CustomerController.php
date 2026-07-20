<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Menampilkan daftar customer
     */
    public function index(Request $request)
    {
        $query = Customer::query();

        // Search
        if ($request->filled('search')) {

            $search = trim($request->search);

            $query->where(function ($q) use ($search) {

                $q->where('agreement', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('telp_debitur', 'like', "%{$search}%")
                    ->orWhere('kelurahan', 'like', "%{$search}%");

            });

        }

        // Filter Bucket
        if ($request->filled('bucket')) {

            $query->where('bucket', $request->bucket);

        }

        $customers = $query
            ->orderBy('agreement')
            ->paginate(15)
            ->withQueryString();

        $buckets = Customer::select('bucket')
            ->whereNotNull('bucket')
            ->distinct()
            ->orderBy('bucket')
            ->pluck('bucket');

        return view('customers.index', compact(
            'customers',
            'buckets'
        ));
    }

    /**
     * Form Tambah Customer
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Simpan Customer
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'agreement' => 'required|string|max:100|unique:customers,agreement',

            'nama' => 'required|string|max:255',

            'kelurahan' => 'nullable|string|max:255',

            'product' => 'nullable|string|max:255',

            'bucket' => 'nullable|string|max:50',

            'angsuran' => 'nullable|numeric',

            'ang_ke' => 'nullable|integer',

            'tenor' => 'nullable|integer',

            'dd' => 'nullable|string|max:50',

            'osp_awal' => 'nullable|numeric',

            'osp_akhir' => 'nullable|numeric',

            'tanggal_jt' => 'nullable|date',

            'unit' => 'nullable|string|max:255',

            'nopol' => 'nullable|string|max:100',

            'alamat' => 'nullable|string',

            'telp_debitur' => 'nullable|string|max:30',

            'telp_pasangan' => 'nullable|string|max:30',

            'emergency_kontak' => 'nullable|string|max:30',

            'tempat_kerja' => 'nullable|string|max:255',

            'alamat_tempat_kerja' => 'nullable|string',

            'surveyor' => 'nullable|string|max:255',

            'handling_bp' => 'nullable|string|max:255',

        ]);

        /*
        |--------------------------------------------------------------------------
        | AI Prediction
        |--------------------------------------------------------------------------
        */

        $validated['ai_risk'] = $this->predictRisk($validated);

        $validated['ai_recommendation'] = $this->recommendation(
            $validated['ai_risk']
        );

        Customer::create($validated);

        return redirect()
            ->route('customers.index')
            ->with('success','Customer berhasil ditambahkan.');
    }
        /**
     * Detail Customer
     */
    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    /**
     * Form Edit Customer
     */
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update Customer
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([

            'agreement' => 'required|string|max:100|unique:customers,agreement,' . $customer->id,

            'nama' => 'required|string|max:255',

            'kelurahan' => 'nullable|string|max:255',

            'product' => 'nullable|string|max:255',

            'bucket' => 'nullable|string|max:50',

            'angsuran' => 'nullable|numeric',

            'ang_ke' => 'nullable|integer',

            'tenor' => 'nullable|integer',

            'dd' => 'nullable|string|max:50',

            'osp_awal' => 'nullable|numeric',

            'osp_akhir' => 'nullable|numeric',

            'tanggal_jt' => 'nullable|date',

            'unit' => 'nullable|string|max:255',

            'nopol' => 'nullable|string|max:100',

            'alamat' => 'nullable|string',

            'telp_debitur' => 'nullable|string|max:30',

            'telp_pasangan' => 'nullable|string|max:30',

            'emergency_kontak' => 'nullable|string|max:30',

            'tempat_kerja' => 'nullable|string|max:255',

            'alamat_tempat_kerja' => 'nullable|string',

            'surveyor' => 'nullable|string|max:255',

            'handling_bp' => 'nullable|string|max:255',

            'payment_status' => 'nullable|string',

        ]);

        /*
        |--------------------------------------------------------------------------
        | AI Prediction
        |--------------------------------------------------------------------------
        */

        $validated['ai_risk'] = $this->predictRisk($validated);

        $validated['ai_recommendation'] = $this->recommendation(
            $validated['ai_risk']
        );

        $customer->update($validated);

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer berhasil diupdate.');
    }

    /**
     * Hapus Customer
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer berhasil dihapus.');
    }
        /**
     * =====================================================
     * AI Prediction (Rule Based Expert System)
     * =====================================================
     */
    private function predictRisk(array $data)
    {
        $bucket = (int) preg_replace('/[^0-9]/', '', (string) ($data['bucket'] ?? 0));

        $osp = (float) ($data['osp_akhir'] ?? 0);

        $angsuran = (float) ($data['angsuran'] ?? 0);

        $tenor = (int) ($data['tenor'] ?? 0);

        $angKe = (int) ($data['ang_ke'] ?? 0);

        // ===========================
        // HIGH RISK
        // ===========================

        if ($bucket >= 5) {

            return 'High';

        }

        if ($osp >= 15000000) {

            return 'High';

        }

        if ($angsuran >= 3000000) {

            return 'High';

        }

        // ===========================
        // MEDIUM RISK
        // ===========================

        if ($bucket >= 3) {

            return 'Medium';

        }

        if ($osp >= 7000000) {

            return 'Medium';

        }

        if ($angsuran >= 1000000) {

            return 'Medium';

        }

        if ($tenor > 24 && $angKe < ($tenor / 2)) {

            return 'Medium';

        }

        // ===========================
        // LOW RISK
        // ===========================

        return 'Low';
    }

    /**
     * =====================================================
     * AI Recommendation
     * =====================================================
     */
    private function recommendation(string $risk)
    {
        switch ($risk) {

            case 'High':

                return 'Prioritas Tinggi. Lakukan kunjungan lapangan, telepon setiap hari, kirim surat penagihan, dan negosiasi restrukturisasi apabila diperlukan.';

            case 'Medium':

                return 'Prioritas Sedang. Hubungi customer melalui telepon atau WhatsApp secara berkala dan kirim reminder pembayaran.';

            case 'Low':

                return 'Prioritas Rendah. Monitoring rutin dan kirim pengingat sebelum tanggal jatuh tempo.';

            default:

                return 'Belum ada rekomendasi.';
        }
    }

}