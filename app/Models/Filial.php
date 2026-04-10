<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Filial extends Model
{
    protected $table = 'filial';
    protected $primaryKey = 'cd_filial';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'cd_empresa',
        'cd_endereco',
        'cd_cnpj',
        'nm_filial',
        'ic_ativo',
    ];

    protected $casts = [
        'ic_ativo' => 'boolean',
        'created_at' => 'datetime',
    ];

    // Relacionamentos
    public function empresa(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'cd_empresa');
    }

    public function endereco(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Endereco::class, 'cd_endereco');
    }

    public function usuarios(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(
            Usuario::class,
            'filial_usuario',
            'cd_filial',
            'cd_usuario'
        )->using(Filial_usuario::class);
    }

    public function estoques(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Estoque::class, 'cd_filial');
    }

    public function movimentacoes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Movimentacao::class, 'cd_filial');
    }

    public function estoquesMinimos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Estoque_minimo::class, 'cd_filial');
    }

    public function transferenciasOrigem(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Transferencia::class, 'cd_filial_origem');
    }

    public function transferenciasDestino(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Transferencia::class, 'cd_filial_destino');
    }

    public function inventarios(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Transferencia::class, 'cd_filial_origem');
    }

    public function pedidosCompra(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Pedido_compra::class, 'cd_filial');
    }

    public function alertas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Alerta::class, 'cd_filial');
    }

    // Métodos de negócio
    public function saldoProduto(int $cdProduto): float
    {
        return (float) $this->estoques()
            ->where('cd_produto', $cdProduto)
            ->value('qt_estoque') ?? 0;
    }
}
