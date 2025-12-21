<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tax settings
        Setting::set('tax_enabled', true, 'boolean', 'tax', 'Apakah pajak aktif');
        Setting::set('tax_rate', 11, 'float', 'tax', 'Persentase pajak (%)');
        Setting::set('service_charge_enabled', false, 'boolean', 'tax', 'Apakah service charge aktif');
        Setting::set('service_charge_rate', 5, 'float', 'tax', 'Persentase service charge (%)');

        // Restaurant settings
        Setting::set('restaurant_name', 'DineOrder Restaurant', 'string', 'general', 'Nama restoran');
        Setting::set('restaurant_address', '', 'string', 'general', 'Alamat restoran');
        Setting::set('restaurant_phone', '', 'string', 'general', 'Nomor telepon restoran');
    }
}
