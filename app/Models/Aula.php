<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aula extends Model
{
    use HasFactory;

    protected $table = 'aule';
    protected $primaryKey = 'id_aula';
    public $timestamps = false;

    protected $fillable = [
        'nome',
        'edificio',
        'capienza',
        'note',
        'attiva',
    ];

    protected function casts(): array
    {
        return [
            'capienza' => 'integer',
            'attiva' => 'boolean',
        ];
    }

    public function appelli(): HasMany
    {
        return $this->hasMany(
            Appello::class,
            'id_aula',
            'id_aula'
        );
    }

    public function scopeAttive($query)
    {
        return $query->where('attiva', true);
    }
}
