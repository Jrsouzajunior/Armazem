<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alerta extends Model
{
    protected $table = 'alerta';
    protected $primaryKey = 'cd_alerta';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'cd_empresa',
        'cd_produto',
        'cd_filial',
        'nm_status',
        'ic_lido',
    ];

    protected $casts = [
        'ic_lido' => 'boolean',
        'created_at' => 'datetime',
    ];

    // Relacionamentos
    public function empresa(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'cd_empresa');
    }

    public function produto(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Produto::class, 'cd_produto');
    }

    public function filial(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Filial::class, 'cd_filial');
    }

    // Funções
    public function marcarComoLido(): void
    {
        $this->update(['ic_lido' => true]);
    }
}
