<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CorsoStudio extends Model
{
    use HasFactory;

    protected $table = 'corsi_studio';
    protected $primaryKey = 'id_corso';
    public $timestamps = false;

    protected $fillable = [
        'nome',
        'descrizione',
        'attivo',
    ];

    protected function casts(): array
    {
        return [
            'attivo' => 'boolean',
        ];
    }

    public function insegnamenti(): HasMany
    {
        return $this->hasMany(
            Insegnamento::class,
            'id_corso',
            'id_corso'
        );
    }

    public function scopeAttivi($query)
    {
        return $query->where('attivo', true);
    }
}
