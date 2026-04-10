<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estoque_minimo extends Model
{
    protected $table = 'estoque_minimo';
    protected $primaryKey = 'cd_estoque_minimo';
    public $timestamps = false;

    protected $fillable = [
        'cd_produto',
        'cd_filial',
        'qt_minima',
        'qt_reposicao',
    ];

    protected $casts = [
        'qt_minima'    => 'decimal:3',
        'qt_reposicao' => 'decimal:3',
    ];

    // Relacionamentos
    public function produto(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Produto::class, 'cd_produto');
    }

    public function filial(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Filial::class, 'cd_filial');
    }
}
