<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $table = 'empresa';
    protected $primaryKey = 'cd_empresa';
    
    protected $fillable = [
        'nm_empresa',
        'cd_cnpj',
        'nm_email',
        'im_logo',
        'ic_ativo',
    ];

    protected $casts = [
        'ic_ativo' => 'boolean',
    ];

    // Salvar o CNPJ e e-mail limpos
    public function setCdCnpjAttribute(string $value): void
    {
        $this->attributes['cd_cnpj'] = preg_replace('/\D/', '', $value);
    }

    public function setNmEmailAttribute(string $value): void
    {
        $this->attributes['nm_email'] = strtolower(trim($value));
    }

    // Retornar o CNPJ formatado
    public function getCdCnpjAttribute(string $value): string
    {
        return preg_replace(
            '/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})$/',
            '$1.$2.$3/$4-$5',
            $value
        );
    }

    // Scope
    public function scopeAtiva(Builder $query): Builder
    {
        return $query->where('ic_ativo', true);
    }

    // Relacionamentos
    public function filiais(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Filial::class, 'cd_empresa');
    }

    public function usuarios(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(
            Usuario::class,
            'empresa_usuario',
            'cd_empresa',
            'cd_usuario'
        )
        ->withPivot('nm_cargo')
        ->using(Empresa_usuario::class);
    }

    public function assinatura(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Assinatura::class, 'cd_empresa');
    }

    public function categorias(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Categoria::class, 'cd_empresa');
    }

    public function unidadesMedida(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Unidade_medida::class, 'cd_empresa');
    }

    public function produtos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Produto::class, 'cd_empresa');
    }

    public function fornecedores(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Fornecedor::class, 'cd_empresa');
    }

    public function pedidosCompra(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Pedido_compra::class, 'cd_empresa');
    }

    public function alertas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Alerta::class, 'cd_empresa');
    }

    public function registrosAuditoria(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Registro_auditoria::class, 'cd_empresa');
    }

    // Métodos de negócio
    public function assinaturaAtiva(): bool
    {
        return $this->assinatura?->estaAtiva() ?? false;
    }

    public function filiaisAtivas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->filiais()->where('ic_ativo', true);
    }
}
