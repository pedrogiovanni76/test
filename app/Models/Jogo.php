<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jogo extends Model
{
    use HasFactory;

    protected $table = 'jogos';

    protected $fillable = [
        'nome',
        'codigo',
        'status',
        'cenario_id',
        'periodo_atual',
    ];

    protected $casts = [
        'cenario_id'    => 'integer',
        'periodo_atual' => 'integer',
        'created_at'    => 'datetime',
        'updated_at'    => 'datetime',
    ];

    protected $attributes = [
        'status'        => 'inativo',
        'periodo_atual' => 1,
    ];

    public const STATUS_ATIVO   = 'ativo';
    public const STATUS_INATIVO = 'inativo';

    public function cenario(): BelongsTo
    {
        return $this->belongsTo(Cenario::class);
    }


    public function simulacoes(): HasMany
    {
        return $this->hasMany(Simulacao::class);
    }

    public function empresas(): BelongsToMany
    {
        // Tabela pivô: jogo_empresas (campos: jogo_id, empresa_id, created_at)
        return $this->belongsToMany(Empresa::class, 'jogo_empresas', 'jogo_id', 'empresa_id')
                    ->withPivot('created_at');
    }

    public function usuarios(): BelongsToMany
    {
        // Tabela pivô: jogo_usuarios (jogo_id, user_id, empresa_id, created_at)
        return $this->belongsToMany(User::class, 'jogo_usuarios', 'jogo_id', 'user_id')
                    ->withPivot('empresa_id', 'created_at');
    }
    // Scopes úteis
    public function scopeAtivos($query)
    {
        return $query->where('status', self::STATUS_ATIVO);
    }

    public function scopeInativos($query)
    {
        return $query->where('status', self::STATUS_INATIVO);
    }
}
