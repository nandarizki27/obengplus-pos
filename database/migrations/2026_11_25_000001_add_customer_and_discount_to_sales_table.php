<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->string('customer_name', 100)->nullable()->after('notes');
            $table->string('customer_phone', 30)->nullable()->after('customer_name');
            $table->decimal('discount', 15, 2)->default(0)->after('customer_phone');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['customer_name', 'customer_phone', 'discount']);
        });
    }
};
