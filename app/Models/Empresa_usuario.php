<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Empresa_usuario extends Pivot
{
    protected $table = 'empresa_usuario';
    public $timestamps = false;

    protected $fillable = [
        'cd_empresa',
        'cd_usuario',
        'nm_cargo',
    ];

    protected $casts = [
        'nm_cargo' => 'string',
    ];
}