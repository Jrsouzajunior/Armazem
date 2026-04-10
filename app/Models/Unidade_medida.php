<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unidade_medida extends Model
{
    protected $table = 'unidade_medida';
    protected $primaryKey = 'cd_unidade_medida';
    public $timestamps = false;

    protected $fillable = [
        'cd_empresa',
        'sg_medida',
        'ds_descricao',
    ];

    // Relacionamentos
    public function empresa(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'cd_empresa');
    }

    public function produtos(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Produto::class, 'cd_unidade_medida');
    }
}
