<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Get all settings
     */
    public function index()
    {
        $settings = Setting::all()->groupBy('group');

        return response()->json([
            'success' => true,
            'data' => $settings,
        ]);
    }

    /**
     * Get tax settings
     */
    public function taxSettings()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'tax_enabled' => Setting::isTaxEnabled(),
                'tax_rate' => Setting::getTaxRate(),
                'service_charge_enabled' => Setting::isServiceChargeEnabled(),
                'service_charge_rate' => Setting::getServiceChargeRate(),
            ],
        ]);
    }

    /**
     * Update tax settings
     */
    public function updateTaxSettings(Request $request)
    {
        $validated = $request->validate([
            'tax_enabled' => 'required|boolean',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'service_charge_enabled' => 'sometimes|boolean',
            'service_charge_rate' => 'sometimes|numeric|min:0|max:100',
        ]);

        Setting::set('tax_enabled', $validated['tax_enabled'], 'boolean', 'tax', 'Apakah pajak aktif');
        Setting::set('tax_rate', $validated['tax_rate'], 'float', 'tax', 'Persentase pajak (%)');

        if (isset($validated['service_charge_enabled'])) {
            Setting::set('service_charge_enabled', $validated['service_charge_enabled'], 'boolean', 'tax', 'Apakah service charge aktif');
        }

        if (isset($validated['service_charge_rate'])) {
            Setting::set('service_charge_rate', $validated['service_charge_rate'], 'float', 'tax', 'Persentase service charge (%)');
        }

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan pajak berhasil diperbarui',
            'data' => [
                'tax_enabled' => Setting::isTaxEnabled(),
                'tax_rate' => Setting::getTaxRate(),
                'service_charge_enabled' => Setting::isServiceChargeEnabled(),
                'service_charge_rate' => Setting::getServiceChargeRate(),
            ],
        ]);
    }

    /**
     * Get a single setting by key
     */
    public function show(string $key)
    {
        $setting = Setting::where('key', $key)->first();

        if (!$setting) {
            return response()->json([
                'success' => false,
                'message' => 'Setting tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $setting,
        ]);
    }

    /**
     * Update or create a setting
     */
    public function update(Request $request, string $key)
    {
        $validated = $request->validate([
            'value' => 'required',
            'type' => 'sometimes|string|in:string,integer,float,boolean,json',
            'group' => 'sometimes|string',
            'description' => 'sometimes|string',
        ]);

        $setting = Setting::set(
            $key,
            $validated['value'],
            $validated['type'] ?? 'string',
            $validated['group'] ?? 'general',
            $validated['description'] ?? null
        );

        return response()->json([
            'success' => true,
            'message' => 'Setting berhasil diperbarui',
            'data' => $setting,
        ]);
    }
}
