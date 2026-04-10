<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Produto extends Model
{
    protected $table = 'produto';
    protected $primaryKey = 'cd_produto';
    public $timestamps = false;

    protected $fillable = [
        'cd_empresa',
        'cd_categoria',
        'cd_unidade_medida',
        'nm_produto',
        'cd_sku',
        'cd_codigo_barras',
        'vl_preco_custo',
        'vl_preco_venda',
        'ic_ativo',
    ];

    protected $casts = [
        'vl_preco_custo' => 'decimal:2',
        'vl_preco_venda' => 'decimal:2',
        'ic_ativo' => 'boolean',
    ];

    // Scopes
    public function scopeAtivo(Builder $query): Builder
    {
        return $query->where('ic_ativo', true);
    }

    public function scopeDaEmpresa(Builder $query, int $cdEmpresa): Builder
    {
        return $query->where('cd_empresa', $cdEmpresa);
    }

    public function scopeComEstoqueBaixo(Builder $query): Builder
    {
        return $query->whereHas('estoques', function (Builder $q) {
            $q->whereColumn(
                'qt_estoque', '<',
                DB::raw('(SELECT qt_minima FROM estoque_minimo
                           WHERE cd_produto = estoque.cd_produto
                           AND cd_filial = estoque.cd_filial
                           LIMIT 1)')
            );
        });
    }

    // Relacionamentos
    public function empresa(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'cd_empresa');
    }

    public function categoria(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'cd_categoria');
    }

    public function unidadeMedida(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Unidade_medida::class, 'cd_unidade_medida');
    }

    public function fornecedores(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(
            Fornecedor::class,
            'produto_fornecedor',
            'cd_produto',
            'cd_fornecedor'
        )->withPivot('vl_preco_custo', 'cd_codigo_ref');
    }

    public function estoques(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Estoque::class, 'cd_produto');
    }

    public function movimentacoes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Movimentacao::class, 'cd_produto');
    }

    public function estoquesMinimos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Estoque_minimo::class, 'cd_produto');
    }

    public function transferenciasItens(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Transferencia_item::class, 'cd_produto');
    }

    public function inventariosItens(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Inventario_item::class, 'cd_produto');
    }

    public function pedidosCompraItens(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Pedido_compra_item::class, 'cd_produto');
    }

    public function alertas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Alerta::class, 'cd_produto');
    }

    // Métodos de negócio
    public function saldoTotal(): float
    {
        return (float) $this->estoques()->sum('qt_estoque');
    }

    public function saldoNaFilial(int $cdFilial): float
    {
        return (float) $this->estoques()
            ->where('cd_filial', $cdFilial)
            ->value('qt_estoque') ?? 0;
    }

    public function margemLucro(): float
    {
        if ($this->vl_preco_custo <= 0) return 0;

        return round(
            (($this->vl_preco_venda - $this->vl_preco_custo)
            / $this->vl_preco_custo) * 100,
            2
        );
    }
}
