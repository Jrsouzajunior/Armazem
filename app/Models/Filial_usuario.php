<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Filial_usuario extends Pivot
{
    protected $table = 'filial_usuario';
    public $timestamps = false;

    protected $fillable = [
        'cd_filial',
        'cd_usuario',
    ];
}
