<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Endereco extends Model
{
    protected $table = 'endereco';
    protected $primaryKey = 'cd_endereco';
    public $timestamps = false;

    protected $fillable = [
        'nm_logradouro',
        'cd_numero',
        'nm_bairro',
        'nm_cidade',
        'sg_estado',
        'cd_cep',
    ];

    // Salva o CEP somente com números
    public function setCdCepAttribute($value)
    {
        $this->attributes['cd_cep'] = preg_replace('/\D/', '', $value);
    }

    // Relacionamentos
    public function filiais(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Filial::class, 'cd_endereco');
    }

    public function fornecedores(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Fornecedor::class, 'cd_endereco');
    }
}
