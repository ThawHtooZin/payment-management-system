<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use App\Models\PaymentApp;
use Illuminate\Database\Seeder;

class BankAccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kbzPay = PaymentApp::where('name', 'KBZ Pay')->first();
        $waveMoney = PaymentApp::where('name', 'Wave Money')->first();
        $ayaPay = PaymentApp::where('name', 'AYA Pay')->first();

        // KBZ Pay accounts
        BankAccount::create([
            'payment_app_id' => $kbzPay->id,
            'label' => 'Main KBZ Account',
            'account_no_phone' => '09-123456789',
            'holder_name' => 'Company Name',
            'branch' => 'Yangon Main Branch',
            'is_active' => true,
        ]);

        BankAccount::create([
            'payment_app_id' => $kbzPay->id,
            'label' => 'Secondary KBZ Account',
            'account_no_phone' => '09-987654321',
            'holder_name' => 'Company Name',
            'branch' => 'Mandalay Branch',
            'is_active' => true,
        ]);

        // Wave Money accounts
        BankAccount::create([
            'payment_app_id' => $waveMoney->id,
            'label' => 'Wave Money Main',
            'account_no_phone' => '09-555555555',
            'holder_name' => 'Company Name',
            'branch' => 'Yangon',
            'is_active' => true,
        ]);

        // AYA Pay accounts
        BankAccount::create([
            'payment_app_id' => $ayaPay->id,
            'label' => 'AYA Pay Account',
            'account_no_phone' => '09-777777777',
            'holder_name' => 'Company Name',
            'branch' => 'Yangon',
            'is_active' => true,
        ]);
    }
}
