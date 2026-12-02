<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('obats', 'harga_beli') || Schema::hasColumn('obats', 'harga_jual')) {
            Schema::table('obats', function (Blueprint $table) {
                $columns = [];
                if (Schema::hasColumn('obats', 'harga_beli')) $columns[] = 'harga_beli';
                if (Schema::hasColumn('obats', 'harga_jual')) $columns[] = 'harga_jual';
                $table->dropColumn($columns);
            });
        }

        Schema::table('stock_movements', function (Blueprint $table) {
            $table->foreignId('user_id')->after('obat_id')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('stock_movements', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
