<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movimentacao extends Model
{
    protected $table = 'movimentacao';
    protected $primaryKey = 'cd_movimentacao';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'cd_produto',
        'cd_filial',
        'cd_usuario',
        'nm_tipo',
        'qt_movimentacao',
        'vl_custo_unitario',
        'nm_referencia_tipo',
        'cd_referencia_id',
        'ds_observacao',
    ];

    protected $casts = [
        'qt_movimentacao'  => 'decimal:3',
        'vl_custo_unitario'=> 'decimal:2',
        'created_at'       => 'datetime',
    ];

    // Polimorfismo
    public function referencia(): \Illuminate\Database\Eloquent\Relations\MorphTo
    {
        return $this->morphTo(
            'referencia',
            'nm_referencia_tipo',
            'cd_referencia_id'
        );
    }

    // Relacionamentos
    public function produto(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Produto::class, 'cd_produto');
    }

    public function filial(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Filial::class, 'cd_filial');
    }

    public function usuario(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cd_usuario');
    }

    // Funções
    public function eEntrada(): bool
    {
        return in_array($this->nm_tipo, [
            'entrada',
            'ajuste_positivo',
            'transferencia_entrada',
        ]);
    }
}
