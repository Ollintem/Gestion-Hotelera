<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clientes', function (Blueprint $table): void {
            $table->string('rfc', 13)->nullable();
            $table->string('regimen_fiscal', 100)->nullable();
            $table->string('uso_cfdi', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('clientes', function (Blueprint $table): void {
            $table->dropColumn(['rfc', 'regimen_fiscal', 'uso_cfdi']);
        });
    }
};
