<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        // Kategori bawaan + kategori yang sudah pernah dipakai pada data pengeluaran
        $names = collect(['Listrik', 'Air', 'Internet', 'Transportasi', 'Perlengkapan Toko', 'Gaji', 'Perawatan', 'Lainnya'])
            ->merge(DB::table('expenses')->distinct()->pluck('category'))
            ->filter()->unique()->values();

        foreach ($names as $name) {
            DB::table('expense_categories')->insert([
                'name' => $name, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('expense_categories');
    }
};
