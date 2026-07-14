<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SessioneEsame extends Model
{
    use HasFactory;

    protected $table = 'sessioni_esame';
    protected $primaryKey = 'id_sessione';
    public $timestamps = false;

    protected $fillable = [
        'nome',
        'data_inizio',
        'data_fine',
        'inizio_inserimento',
        'fine_inserimento',
        'stato',
        'min_appelli_per_insegnamento',
        'blocca_conflitto_anno',
        'blocca_conflitto_docente',
        'blocca_conflitto_aula',
    ];

    protected function casts(): array
    {
        return [
            'data_inizio' => 'date',
            'data_fine' => 'date',
            'inizio_inserimento' => 'date',
            'fine_inserimento' => 'date',
            'min_appelli_per_insegnamento' => 'integer',
            'blocca_conflitto_anno' => 'boolean',
            'blocca_conflitto_docente' => 'boolean',
            'blocca_conflitto_aula' => 'boolean',
        ];
    }

    public function appelli(): HasMany
    {
        return $this->hasMany(
            Appello::class,
            'id_sessione',
            'id_sessione'
        );
    }

    public function inserimentoAperto(): bool
    {
        $oggi = now()->startOfDay();

        return $this->stato === 'attiva'
            && $oggi->between(
                $this->inizio_inserimento,
                $this->fine_inserimento
            );
    }
}
