<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transferencia extends Model
{
    protected $table = 'transferencia';
    protected $primaryKey = 'cd_transferencia';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'cd_filial_origem',
        'cd_filial_destino',
        'cd_usuario',
        'nm_status',
        'ds_observacao',
    ];

    // Relacionamentos
    public function filialOrigem(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Filial::class, 'cd_filial_origem');
    }

    public function filialDestino(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Filial::class, 'cd_filial_destino');
    }

    public function usuario(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cd_usuario');
    }

    public function itens(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Transferencia_item::class, 'cd_transferencia');
    }

    // Funções
    public function estaPendente(): bool
    {
        return $this->nm_status === 'pendente';
    }
}
