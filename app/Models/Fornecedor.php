<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fornecedor extends Model
{
    protected $table = 'fornecedor';
    protected $primaryKey = 'cd_fornecedor';
    public $timestamps = false;

    protected $fillable = [
        'cd_empresa',
        'cd_endereco',
        'cd_cnpj_cpf',
        'cd_telefone',
        'nm_fornecedor',
        'nm_email',
    ];

    // Funções
    public function setCdCnpjCpfAttribute(string $value): void
    {
        $this->attributes['cd_cnpj_cpf'] = preg_replace('/\D/', '', $value);
    }

    public function setCdTelefoneAttribute(string $value): void
    {
        $this->attributes['cd_telefone'] = preg_replace('/\D/', '', $value);
    }

    // Relacionamentos
    public function empresa(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'cd_empresa');
    }

    public function endereco(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Endereco::class, 'cd_endereco');
    }

    public function produtos(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(
            Produto::class,
            'produto_fornecedor',
            'cd_fornecedor',
            'cd_produto'
        )->withPivot('vl_preco_custo', 'cd_codigo_ref');
    }

    public function pedidosCompra(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Pedido_compra::class, 'cd_fornecedor');
    }
}
