<?php

namespace Database\Seeders;

use App\Models\PaymentApp;
use Illuminate\Database\Seeder;

class PaymentAppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PaymentApp::create([
            'name' => 'KBZ Pay',
            'icon' => 'kbz-pay.png',
            'is_active' => true,
        ]);

        PaymentApp::create([
            'name' => 'Wave Money',
            'icon' => 'wave-money.png',
            'is_active' => true,
        ]);

        PaymentApp::create([
            'name' => 'AYA Pay',
            'icon' => 'aya-pay.png',
            'is_active' => true,
        ]);

        PaymentApp::create([
            'name' => 'CB Pay',
            'icon' => 'cb-pay.png',
            'is_active' => true,
        ]);

        PaymentApp::create([
            'name' => 'M-Pitesan',
            'icon' => 'mpitesan.png',
            'is_active' => true,
        ]);

        PaymentApp::create([
            'name' => 'True Money',
            'icon' => 'true-money.png',
            'is_active' => true,
        ]);
    }
}
