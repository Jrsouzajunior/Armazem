<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plano extends Model
{
    protected $table = 'plano';
    protected $primaryKey = 'cd_plano';
    public $timestamps = false;

    protected $fillable = [
        'nm_plano',
        'vl_preco_mensal',
        'qt_max_filiais',
        'qt_max_produtos',
        'qt_max_usuarios',
        'ic_ativo',
    ];

    protected $casts = [
        'vl_preco_mensal' => 'decimal:2',
        'qt_max_filiais' => 'integer',
        'qt_max_produtos' => 'integer',
        'qt_max_usuarios' => 'integer',
        'ic_ativo' => 'boolean',
    ];

    // Relacionamentos
    public function assinaturas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Assinatura::class, 'cd_plano');
    }
}
