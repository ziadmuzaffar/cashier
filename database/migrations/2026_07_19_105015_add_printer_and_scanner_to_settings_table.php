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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('printer_type')->default('local'); // local (browser), network (IP), bluetooth
            $table->string('printer_ip')->nullable();
            $table->string('printer_port')->nullable()->default('9100');
            $table->string('printer_paper_size')->default('80mm'); // 80mm, 58mm, A4
            $table->boolean('scanner_active')->default(true);
            $table->boolean('scanner_auto_add')->default(true); // auto add to cart in POS
            $table->boolean('scanner_auto_focus')->default(true); // auto focus search/barcode input
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'printer_type',
                'printer_ip',
                'printer_port',
                'printer_paper_size',
                'scanner_active',
                'scanner_auto_add',
                'scanner_auto_focus'
            ]);
        });
    }
};
