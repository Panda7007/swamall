<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentMethodController extends Controller
{
    // Menampilkan metode pembayaran
    public function index(Request $request)
    {
        $perPage = 5;
        $search = $request->query('search');

        $total = PaymentMethod::countpaymentmethod($search);

        $currentPage = max(1, (int) $request->query('page', 1));
        $lastPage = max(1, (int) ceil($total / $perPage));

        $currentPage = min($currentPage, $lastPage);
        $offset = ($currentPage - 1) * $perPage;

        $paymentMethods = PaymentMethod::getpaymentmethodpaginate(
            $perPage,
            $offset,
            $search
        );

        $stats = [
            'total' => PaymentMethod::countpaymentmethod(),
        ];

        return view('admin.pengaturan', compact(
            'paymentMethods',
            'total',
            'perPage',
            'currentPage',
            'lastPage',
            'search',
            'stats'
        ));
    }

    // Menambahkan metode pembayaran
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:payment_methods,code',
            'name' => 'required|string|max:100',
            'bank_name' => 'nullable|string|max:100',
            'account_name' => 'nullable|string|max:100',
            'account_number' => 'nullable|string|max:100',
            'is_active' => 'required|boolean',
            'sort_order' => 'required|integer|min:0',
        ]);

        PaymentMethod::insertpaymentmethod([
            'code' => strtoupper($request->code),
            'name' => $request->name,
            'bank_name' => $request->bank_name,
            'account_name' => $request->account_name,
            'account_number' => $request->account_number,
            'is_active' => $request->is_active,
            'sort_order' => $request->sort_order,
        ]);

        return redirect()
            ->route('payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil ditambahkan.');
    }

    // Mengubah metode pembayaran
    public function update(Request $request, $id)
    {
        $paymentMethod = PaymentMethod::getpaymentmethodid($id);

        if (empty($paymentMethod)) {
            return back()->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('payment_methods', 'code')->ignore($id),
            ],
            'name' => 'required|string|max:100',
            'bank_name' => 'nullable|string|max:100',
            'account_name' => 'nullable|string|max:100',
            'account_number' => 'nullable|string|max:100',
            'is_active' => 'required|boolean',
            'sort_order' => 'required|integer|min:0',
        ]);

        PaymentMethod::updatepaymentmethod($id, [
            'code' => strtoupper($request->code),
            'name' => $request->name,
            'bank_name' => $request->bank_name,
            'account_name' => $request->account_name,
            'account_number' => $request->account_number,
            'is_active' => $request->is_active,
            'sort_order' => $request->sort_order,
        ]);

        return redirect()
            ->route('payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    // Menghapus metode pembayaran
    public function destroy($id)
    {
        $paymentMethod = PaymentMethod::getpaymentmethodid($id);

        if (empty($paymentMethod)) {
            return back()->with('error', 'Metode pembayaran tidak ditemukan.');
        }

        if (PaymentMethod::counttransaction($id) > 0) {
            return back()->with(
                'error',
                'Metode pembayaran sudah digunakan transaksi. Nonaktifkan saja metode tersebut.'
            );
        }

        PaymentMethod::deletepaymentmethod($id);

        return redirect()
            ->route('payment-methods.index')
            ->with('success', 'Metode pembayaran berhasil dihapus.');
    }
}
