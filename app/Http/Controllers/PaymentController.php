<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Form Input Pembayaran
     */
    public function create(Customer $customer)
    {
        return view('payments.create', compact('customer'));
    }

    /**
     * Simpan Pembayaran
     */
    public function store(Request $request, Customer $customer)
    {
        $request->validate([
            'payment_date' => 'required|date',
            'amount' => 'required|numeric|min:1',
            'status' => 'required',
            'notes' => 'nullable'
        ]);

        Payment::create([

            'customer_id' => $customer->id,

            'payment_date' => $request->payment_date,

            'amount' => $request->amount,

            'status' => $request->status,

            'notes' => $request->notes

        ]);

        if($request->status=="Lunas"){

            $customer->update([

                'payment_status'=>'Sudah Bayar'

            ]);

        }

        return redirect()
            ->route('customers.show',$customer->id)
            ->with('success','Pembayaran berhasil disimpan.');

    }

    /**
     * Riwayat Pembayaran
     */
    public function index()
    {
        $payments = Payment::with('customer')
            ->latest()
            ->paginate(20);

        return view('payments.index',compact('payments'));
    }
}