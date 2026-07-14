<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appelli', function (Blueprint $table) {
            $table->increments('id_appello');
            $table->unsignedInteger('id_sessione');
            $table->unsignedInteger('id_insegnamento');
            $table->unsignedInteger('id_docente');
            $table->unsignedInteger('id_aula');
            $table->date('data_appello');
            $table->time('ora_inizio');
            $table->time('ora_fine');
            $table->string('tipologia', 30)->default('Scritto');
            $table->string('note', 300)->nullable();
            $table->timestamp('data_creazione')->useCurrent();
            $table->timestamp('data_modifica')
                ->useCurrent()
                ->useCurrentOnUpdate();

            $table->foreign('id_sessione', 'fk_appelli_sessione')
                ->references('id_sessione')
                ->on('sessioni_esame')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('id_insegnamento', 'fk_appelli_insegnamento')
                ->references('id_insegnamento')
                ->on('insegnamenti')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('id_docente', 'fk_appelli_docente')
                ->references('id_utente')
                ->on('utenti')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreign('id_aula', 'fk_appelli_aula')
                ->references('id_aula')
                ->on('aule')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->index('id_sessione', 'idx_appelli_sessione');
            $table->index('data_appello', 'idx_appelli_data');
            $table->index(
                ['id_docente', 'data_appello'],
                'idx_appelli_docente_data'
            );
            $table->index(
                ['id_aula', 'data_appello'],
                'idx_appelli_aula_data'
            );
        });

        DB::statement(
            'ALTER TABLE appelli
             ADD CONSTRAINT chk_orario_appello
             CHECK (ora_fine > ora_inizio)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('appelli');
    }
};
