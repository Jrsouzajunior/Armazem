<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categoria';
    protected $primaryKey = 'cd_categoria';
    public $timestamps = false;

    protected $fillable = [
        'cd_empresa',
        'cd_parent',
        'nm_categoria',
    ];

    // Relacionamentos
    public function empresa(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'cd_empresa');
    }

    // Auto-relacionamento: categoria pai
    public function parent(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'cd_parent');
    }

    // Auto-relacionamento: subcategorias filhas
    public function filhas(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Categoria::class, 'cd_parent');
    }

    public function produtos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Produto::class, 'cd_categoria');
    }
}
