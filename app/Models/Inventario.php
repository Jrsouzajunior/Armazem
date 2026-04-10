<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    protected $table = 'inventario';
    protected $primaryKey = 'cd_inventario';
    public $timestamps = false;

    protected $fillable = [
        'cd_filial',
        'cd_usuario',
        'nm_status',
        'dt_iniciado_em',
        'dt_fechado_em',
    ];

    protected $casts = [
        'dt_iniciado_em' => 'datetime',
        'dt_fechado_em'  => 'datetime',
    ];

    // Relacionamentos
    public function filial(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Filial::class, 'cd_filial');
    }

    public function usuario(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cd_usuario');
    }

    public function itens(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Inventario_item::class, 'cd_inventario');
    }

    // Funções
    public function estaAberto(): bool
    {
        return $this->nm_status === 'aberto';
    }
}
