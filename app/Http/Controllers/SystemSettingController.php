<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    /**
     * Tampilkan halaman pengaturan sistem
     */
    public function index()
    {
        $setting = SystemSetting::first(); // ambil pengaturan pertama (hanya 1 row)
        return view('system_settings.index', compact('setting'));
    }

    /**
     * Simpan atau update pengaturan sistem
     */
    public function store(Request $request)
    {
        $request->validate([
            'initial_patient_duration' => 'nullable|integer|min:1',
            'initial_patient_count' => 'nullable|integer|min:1',
            'break_time' => 'nullable|integer|min:0',
            'is_queue_active' => 'boolean',
            'auto_calculate_quota' => 'boolean',
            'extra_settings' => 'nullable|array',
        ]);

        $data = $request->only([
            'initial_patient_duration',
            'initial_patient_count',
            'break_time',
            'is_queue_active',
            'auto_calculate_quota',
            'extra_settings',
        ]);

        $setting = SystemSetting::first();

        if ($setting) {
            $setting->update($data);
            $message = "Pengaturan sistem berhasil diperbarui.";
        } else {
            SystemSetting::create($data);
            $message = "Pengaturan sistem berhasil disimpan.";
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Ambil pengaturan untuk API / AJAX
     */
    public function getSettings()
    {
        $setting = SystemSetting::getActiveSettings();
        return response()->json($setting);
    }
}
