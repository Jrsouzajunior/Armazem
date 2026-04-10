<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fatura extends Model
{
    protected $table = 'fatura';
    protected $primaryKey = 'cd_fatura';
    public $timestamps = false;

    protected $fillable = [
        'cd_assinatura',
        'cd_gateway',
        'vl_valor',
        'nm_status',
        'dt_vencimento',
        'dt_pago_em',
    ];

    protected $casts = [
        'vl_valor' => 'decimal:2',
        'dt_vencimento' => 'date',
        'dt_pago_em' => 'datetime',
    ];

    // Relacionamentos
    public function assinatura(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Assinatura::class, 'cd_assinatura');
    }
}
