<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido_compra extends Model
{
    protected $table = 'pedido_compra';
    protected $primaryKey = 'cd_pedido_compra';
    public $timestamps = false;

    protected $fillable = [
        'cd_empresa',
        'cd_fornecedor',
        'cd_filial',
        'cd_usuario',
        'nm_status',
        'vl_total',
        'dt_previsao_entrega',
    ];

    protected $casts = [
        'vl_total' => 'decimal:2',
        'dt_previsao_entrega' => 'date',
    ];

    // Relacionamentos
    public function empresa(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'cd_empresa');
    }

    public function fornecedor(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Fornecedor::class, 'cd_fornecedor');
    }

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
        return $this->hasMany(Pedido_compra_item::class, 'cd_pedido_compra');
    }

    // Polimorfismo
    public function movimentacoes(): \Illuminate\Database\Eloquent\Relations\MorphMany
    {
        return $this->morphMany(
            Movimentacao::class,
            'referencia',
            'nm_referencia_tipo',
            'cd_referencia_id'
        );
    }
}
