<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insegnamenti', function (Blueprint $table) {
            $table->increments('id_insegnamento');
            $table->unsignedInteger('id_corso');
            $table->string('nome', 150);
            $table->unsignedTinyInteger('anno');
            $table->unsignedTinyInteger('semestre');
            $table->unsignedTinyInteger('cfu');
            $table->boolean('attivo')->default(true);

            $table->foreign('id_corso', 'fk_insegnamenti_corsi')
                ->references('id_corso')
                ->on('corsi_studio')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->index(
                ['id_corso', 'anno'],
                'idx_insegnamenti_corso_anno'
            );
        });

        DB::statement(
            'ALTER TABLE insegnamenti
             ADD CONSTRAINT chk_anno CHECK (anno BETWEEN 1 AND 5)'
        );

        DB::statement(
            'ALTER TABLE insegnamenti
             ADD CONSTRAINT chk_semestre CHECK (semestre IN (1, 2))'
        );

        DB::statement(
            'ALTER TABLE insegnamenti
             ADD CONSTRAINT chk_cfu CHECK (cfu > 0)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('insegnamenti');
    }
};
