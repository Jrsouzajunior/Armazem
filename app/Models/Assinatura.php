<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assinatura extends Model
{
    protected $table = 'assinatura';
    protected $primaryKey = 'cd_assinatura';
    public $timestamps = false;

    protected $fillable = [
        'cd_plano',
        'cd_empresa',
        'nm_status',
        'dt_termino_teste',
        'dt_renovacao',
    ];

    protected $casts = [
        'dt_termino_teste' => 'datetime',
        'dt_renovacao' => 'date',
    ];

    // Relacionamentos
    public function plano(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Plano::class, 'cd_plano');
    }

    public function empresa(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'cd_empresa');
    }

    public function faturas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Fatura::class, 'cd_assinatura');
    }

    // Funções
    public function estaAtiva(): bool
    {
        return $this->nm_status === 'ativa';
    }

    public function estaEmTeste(): bool
    {
        return $this->dt_termino_teste !== null
            && $this->dt_termino_teste->isFuture();
    }
}
