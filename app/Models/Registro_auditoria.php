<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registro_auditoria extends Model
{
    protected $table = 'registro_auditoria';
    protected $primaryKey = 'cd_registro_auditoria';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'cd_usuario',
        'cd_empresa',
        'cd_registro',
        'cd_ip',
        'nm_acao',
        'nm_tabela',
        'vl_antigo',
        'vl_novo',
    ];

    protected $casts = [
        'vl_antigo'  => 'array', // JSON → array automaticamente
        'vl_novo'    => 'array',
        'created_at' => 'datetime',
    ];

    // Relacionamentos
    public function usuario(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'cd_usuario');
    }

    public function empresa(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Empresa::class, 'cd_empresa');
    }
}
