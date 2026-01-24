<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ausencia extends Model
{
    use HasFactory;

    protected $fillable = [
        'profissional_id',
        'data_inicio',
        'data_fim',
        'motivo',
        'observacoes',
    ];

    protected $casts = [
        'data_inicio' => 'date',
        'data_fim' => 'date',
    ];

    public function profissional()
    {
        return $this->belongsTo(Profissional::class);
    }
}
