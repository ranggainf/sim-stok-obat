<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_instansi')->default('Apotek Sim Obat');
            $table->text('alamat')->nullable();
            $table->unsignedInteger('hari_peringatan_kedaluwarsa')->default(30);
            $table->timestamps();
        });

        DB::table('settings')->insert([
            'nama_instansi' => 'Apotek Sim Obat',
            'alamat' => '-',
            'hari_peringatan_kedaluwarsa' => 30,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
