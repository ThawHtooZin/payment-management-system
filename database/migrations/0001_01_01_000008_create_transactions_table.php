<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('day_sheet_id')->constrained()->onDelete('cascade');
            $table->foreignId('bank_account_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['deposit', 'withdraw']); // deposit="ငွေသွင်း", withdraw="ငွေထုတ်"
            $table->decimal('amount', 15, 2);
            $table->decimal('charge_amount', 15, 2)->default(0);
            $table->string('reference')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['day_sheet_id']);
            $table->dropForeign(['bank_account_id']);
            $table->dropForeign(['created_by']);
        });
        Schema::dropIfExists('transactions');
    }
};
