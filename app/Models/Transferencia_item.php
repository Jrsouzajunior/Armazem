<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transferencia_item extends Model
{
    protected $table = 'transferencia_item';
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'cd_transferencia',
        'cd_produto',
        'qt_transferencia_item',
    ];

    protected $casts = [
        'qt_transferencia_item' => 'decimal:3',
    ];

    // Relacionamentos
    public function transferencia(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Transferencia::class, 'cd_transferencia');
    }

    public function produto(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Produto::class, 'cd_produto');
    }

    
}
