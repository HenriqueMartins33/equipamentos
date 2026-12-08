<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservas', function (Blueprint $table) {
            $table->dropForeign(['gestor_id']);
        });

        Schema::table('reservas', function (Blueprint $table) {
            $table->renameColumn('gestor_id', 'aprovado_por');
        });

        Schema::table('reservas', function (Blueprint $table) {
            $table->foreign('aprovado_por')->references('id')->on('users')->nullOnDelete();
            $table->dateTime('data_inicio')->change();
            $table->dateTime('data_fim')->change();
            $table->text('observacoes')->nullable();
            $table->text('motivo_rejeicao')->nullable();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('reservas', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['observacoes', 'motivo_rejeicao']);
            $table->dropForeign(['aprovado_por']);
        });

        Schema::table('reservas', function (Blueprint $table) {
            $table->renameColumn('aprovado_por', 'gestor_id');
        });

        Schema::table('reservas', function (Blueprint $table) {
            $table->foreign('gestor_id')->references('id')->on('users')->nullOnDelete();
            $table->date('data_inicio')->change();
            $table->date('data_fim')->change();
        });
    }
};