<?php

namespace App\Http\Controllers;

use App\Models\PaymentMethod;
use App\Models\StoreSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StoreSettingController extends Controller
{
    public function index()
    {
        $settings = StoreSetting::getsettings();
        $operatingHours = StoreSetting::getoperatinghours();

        $activityLogs = StoreSetting::getactivitylogs(20, 0);
        $totalActivityLogs = StoreSetting::countactivitylogs();

        $paymentMethods = PaymentMethod::getpaymentmethodpaginate(100, 0);

        $admin = auth()->user();

        return view('admin.pengaturan', compact(
            'settings',
            'operatingHours',
            'activityLogs',
            'totalActivityLogs',
            'paymentMethods',
            'admin'
        ));
    }

    // INFORMASI TOKO
    public function updateStore(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'required|string|max:150',
            'store_address' => 'nullable|string|max:1000',
            'store_phone' => 'nullable|string|max:30',
            'store_email' => 'nullable|email|max:150',
            'store_description' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($validated) {
            StoreSetting::savesettings($validated, 'store');
        });

        StoreSetting::insertactivitylog(
            auth()->id(),
            'update',
            'Informasi Toko',
            'Memperbarui informasi toko'
        );

        return back()->with('success', 'Informasi toko berhasil disimpan.');
    }

    // JAM OPERASIONAL
    public function updateOperational(Request $request)
    {
        $validated = $request->validate([
            'hours' => 'required|array',
            'hours.*.is_open' => 'nullable|boolean',
            'hours.*.open_time' => 'nullable|date_format:H:i',
            'hours.*.close_time' => 'nullable|date_format:H:i',
        ]);

        foreach ($validated['hours'] as $day => $data) {
            if (!is_numeric($day) || $day < 0 || $day > 6) {
                return back()->withErrors([
                    'hours' => 'Data hari operasional tidak valid.'
                ]);
            }

            if (!empty($data['is_open'])) {
                if (empty($data['open_time']) || empty($data['close_time'])) {
                    return back()->withErrors([
                        'hours' => 'Jam buka dan tutup wajib diisi untuk hari operasional.'
                    ]);
                }
            }
        }

        DB::transaction(function () use ($validated) {
            StoreSetting::saveoperatinghours($validated['hours']);
        });

        StoreSetting::insertactivitylog(
            auth()->id(),
            'update',
            'Operasional',
            'Memperbarui jam operasional toko'
        );

        return back()->with('success', 'Jam operasional berhasil disimpan.');
    }

    // PENGATURAN PESANAN
    public function updateOrder(Request $request)
    {
        $validated = $request->validate([
            'minimum_order' => 'required|numeric|min:0',
            'pickup_expired_minutes' => 'required|integer|min:5|max:1440',
            'allow_order' => 'nullable|boolean',
            'order_instruction' => 'nullable|string|max:1000',
        ]);

        $validated['allow_order'] = !empty($validated['allow_order']) ? 1 : 0;

        DB::transaction(function () use ($validated) {
            StoreSetting::savesettings($validated, 'order');
        });

        StoreSetting::insertactivitylog(
            auth()->id(),
            'update',
            'Pengaturan Pesanan',
            'Memperbarui konfigurasi pesanan'
        );

        return back()->with('success', 'Pengaturan pesanan berhasil disimpan.');
    }

    // AKUN ADMIN
    public function updateAccount(Request $request)
    {
        $adminId = auth()->id();

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($adminId),
            ],
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|required_with:current_password|min:8|confirmed',
        ]);

        if (!empty($validated['new_password'])) {
            $admin = DB::selectOne(
                "SELECT password FROM users WHERE id = ? LIMIT 1",
                [$adminId]
            );

            if (!$admin || !Hash::check($validated['current_password'], $admin->password)) {
                return back()->withErrors([
                    'current_password' => 'Password saat ini tidak sesuai.'
                ]);
            }
        }

        $sql = "UPDATE users SET name = ?, email = ?, updated_at = NOW()";
        $bindings = [$validated['name'], $validated['email']];

        if (!empty($validated['new_password'])) {
            $sql .= ", password = ?";
            $bindings[] = Hash::make($validated['new_password']);
        }

        $sql .= " WHERE id = ?";
        $bindings[] = $adminId;

        DB::update($sql, $bindings);

        StoreSetting::insertactivitylog(
            $adminId,
            'update',
            'Akun Admin',
            'Memperbarui profil akun admin'
        );

        return back()->with('success', 'Akun admin berhasil diperbarui.');
    }

    // PREFERENSI APLIKASI
    public function updatePreference(Request $request)
    {
        $validated = $request->validate([
            'currency' => ['required', Rule::in(['IDR'])],
            'date_format' => ['required', Rule::in(['d-m-Y', 'Y-m-d', 'd/m/Y'])],
            'notification_order' => 'nullable|boolean',
            'notification_stock' => 'nullable|boolean',
            'theme' => ['required', Rule::in(['light', 'dark', 'system'])],
        ]);

        $validated['notification_order'] = !empty($validated['notification_order']) ? 1 : 0;
        $validated['notification_stock'] = !empty($validated['notification_stock']) ? 1 : 0;

        DB::transaction(function () use ($validated) {
            StoreSetting::savesettings($validated, 'preference');
        });

        StoreSetting::insertactivitylog(
            auth()->id(),
            'update',
            'Preferensi Aplikasi',
            'Memperbarui preferensi aplikasi'
        );

        return back()->with('success', 'Preferensi aplikasi berhasil disimpan.');
    }
}
