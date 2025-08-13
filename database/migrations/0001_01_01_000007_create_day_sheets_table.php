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
        Schema::create('day_sheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_account_id')->constrained()->onDelete('cascade');
            $table->date('date')->default(now());
            $table->decimal('opening_cash', 15, 2)->default(0);
            $table->decimal('opening_emoney', 15, 2)->default(0);
            $table->decimal('closing_cash', 15, 2)->default(0);
            $table->decimal('closing_emoney', 15, 2)->default(0);
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->timestamps();
            
            // Unique constraint on bank_account_id and date
            $table->unique(['bank_account_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('day_sheets', function (Blueprint $table) {
            $table->dropForeign(['bank_account_id']);
        });
        Schema::dropIfExists('day_sheets');
    }
};
