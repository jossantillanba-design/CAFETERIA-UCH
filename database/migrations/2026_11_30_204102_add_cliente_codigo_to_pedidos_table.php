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
        if (Schema::hasColumn('pedidos', 'cliente_codigo')) {
            return;
        }

        Schema::table('pedidos', function (Blueprint $table): void {
            $table->string('cliente_codigo', 30)->nullable()->after('cliente_nombre_caja');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('pedidos', 'cliente_codigo')) {
            return;
        }

        Schema::table('pedidos', function (Blueprint $table): void {
            $table->dropColumn('cliente_codigo');
        });
    }
};
