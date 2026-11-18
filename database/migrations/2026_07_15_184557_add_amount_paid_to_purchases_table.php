<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->decimal('amount_paid', 10, 2)->default(0.00)->after('total_amount');
        });

        // Update existing paid purchases to have amount_paid = total_amount
        DB::table('purchases')->where('payment_status', 'paid')->update([
            'amount_paid' => DB::raw('total_amount')
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn('amount_paid');
        });
    }
};
