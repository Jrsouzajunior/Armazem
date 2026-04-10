<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Estoque extends Model
{
    protected $table = 'estoque';
    protected $primaryKey = 'cd_estoque';

    const CREATED_AT = null;
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'cd_produto',
        'cd_filial',
        'qt_estoque',
    ];

    protected $casts = [
        'qt_estoque' => 'decimal:3',
    ];

    // Relacionamentos
    public function produto(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Produto::class, 'cd_produto');
    }

    public function filial(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Filial::class, 'cd_filial');
    }
}
