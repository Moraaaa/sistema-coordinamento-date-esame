<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sessioni_esame', function (Blueprint $table) {
            $table->increments('id_sessione');
            $table->string('nome', 150);
            $table->date('data_inizio');
            $table->date('data_fine');
            $table->date('inizio_inserimento');
            $table->date('fine_inserimento');
            $table->enum('stato', ['programmata', 'attiva', 'chiusa'])
                ->default('programmata');
            $table->unsignedTinyInteger('min_appelli_per_insegnamento')
                ->default(1);
            $table->boolean('blocca_conflitto_anno')->default(true);
            $table->boolean('blocca_conflitto_docente')->default(true);
            $table->boolean('blocca_conflitto_aula')->default(true);
        });

        DB::statement(
            'ALTER TABLE sessioni_esame
             ADD CONSTRAINT chk_min_appelli_sessione
             CHECK (min_appelli_per_insegnamento BETWEEN 1 AND 5)'
        );

        DB::statement(
            'ALTER TABLE sessioni_esame
             ADD CONSTRAINT chk_date_sessione
             CHECK (data_fine >= data_inizio)'
        );

        DB::statement(
            'ALTER TABLE sessioni_esame
             ADD CONSTRAINT chk_date_inserimento
             CHECK (fine_inserimento >= inizio_inserimento)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('sessioni_esame');
    }
};
