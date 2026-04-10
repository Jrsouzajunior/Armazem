<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido_compra_item extends Model
{
    protected $table = 'pedido_compra_item';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'cd_pedido_compra',
        'cd_produto',
        'vl_preco_unitario',
        'qt_pedido_compra_item',
        'qt_recebida',
    ];

    protected $casts = [
        'vl_preco_unitario' => 'decimal:2',
        'qt_pedido_compra_item' => 'decimal:3',
        'qt_recebida' => 'decimal:3',
    ];

    // Relacionamentos
    public function pedidoCompra(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Pedido_compra::class, 'cd_pedido_compra');
    }

    public function produto(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Produto::class, 'cd_produto');
    }

    // Funções
    public function qtdPendente(): float
    {
        return $this->qt_pedido_compra_item - $this->qt_recebida;
    }
}
