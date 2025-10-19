<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tipofile extends Model
{
    use HasFactory;

    // Nome da tabela
    protected $table = 'tipofile';

    // Chave primária
    protected $primaryKey = 'id';

    // Desativar timestamps automáticos (created_at / updated_at)
    public $timestamps = false;

    // Campos que podem ser preenchidos em massa
    protected $fillable = [
        'nome',
        'descricao',
        'criado_em',
        'atualizado_em',
    ];

    // Conversões de tipo
    protected $casts = [
        'criado_em'     => 'datetime',
        'atualizado_em' => 'datetime',
    ];

    /**
     * Relação: um tipo pode ter vários ficheiros
     */
    public function files()
    {
        return $this->hasMany(File::class, 'tipo_id');
    }
}
