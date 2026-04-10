<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventario_item extends Model
{
    protected $table = 'inventario_item';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'cd_inventario',
        'cd_produto',
        'qt_esperada',
        'qt_contada',
        'qt_divergencia',
    ];

    protected $casts = [
        'qt_esperada' => 'decimal:3',
        'qt_contada' => 'decimal:3',
        'qt_divergencia' => 'decimal:3',
    ];

    // Relacionamentos
    public function inventario(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Inventario::class, 'cd_inventario');
    }

    public function produto(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Produto::class, 'cd_produto');
    }

    // Funções
    public function temDivergencia(): bool
    {
        return $this->qt_divergencia != 0;
    }
}
