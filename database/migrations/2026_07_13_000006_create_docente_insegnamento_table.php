<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('docente_insegnamento', function (Blueprint $table) {
            $table->increments('id_associazione');
            $table->unsignedInteger('id_docente');
            $table->unsignedInteger('id_insegnamento');

            $table->foreign('id_docente', 'fk_associazione_docente')
                ->references('id_utente')
                ->on('utenti')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign(
                'id_insegnamento',
                'fk_associazione_insegnamento'
            )
                ->references('id_insegnamento')
                ->on('insegnamenti')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->unique(
                ['id_docente', 'id_insegnamento'],
                'uq_docente_insegnamento'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('docente_insegnamento');
    }
};
