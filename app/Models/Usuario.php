<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuario';
    protected $primaryKey = 'cd_usuario';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'nm_usuario',
        'nm_email',
        'nm_senha',
        'dt_email_verificado',
    ];

    protected $hidden = [
        'nm_senha',
    ];

    protected $casts = [
        'dt_email_verificado' => 'datetime',
        'created_at' => 'datetime',
    ];

    public function getAuthPassword(): string
    {
        return $this->nm_senha;
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->nm_email;
    }

    public function setNmEmailAttribute(string $value): void
    {
        $this->attributes['nm_email'] = strtolower(trim($value));
    }

    // Relacionamentos
    public function empresas(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(
            Empresa::class,
            'empresa_usuario',
            'cd_usuario',
            'cd_empresa'
        )
        ->withPivot('nm_cargo')
        ->using(Empresa_usuario::class);
    }

    public function filiais(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(
            Filial::class,
            'filial_usuario',
            'cd_usuario',
            'cd_filial'
        )->using(Filial_usuario::class);
    }

    public function movimentacoes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Movimentacao::class, 'cd_usuario');
    }

    public function transferencias(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Transferencia::class, 'cd_usuario');
    }

    public function inventarios(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Inventario::class, 'cd_usuario');
    }

    public function pedidosCompra(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Pedido_compra::class, 'cd_usuario');
    }

    public function registrosAuditoria(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Registro_auditoria::class, 'cd_usuario');
    }

    // Métodos de negócio
    public function cargoNaEmpresa(int $cdEmpresa): ?string
    {
        return $this->empresas()
            ->wherePivot('cd_empresa', $cdEmpresa)
            ->value('nm_cargo');
    }

    public function ehProprietario(int $cdEmpresa): bool
    {
        return $this->cargoNaEmpresa($cdEmpresa) === 'proprietário';
    }

    public function ehAdmin(int $cdEmpresa): bool
    {
        return in_array(
            $this->cargoNaEmpresa($cdEmpresa),
            ['proprietário', 'admin']
        );
    }
}
