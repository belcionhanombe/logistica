<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory;

    // Nome da tabela
    protected $table = 'file';

    // Chave primária
    protected $primaryKey = 'id';

    // Desativar timestamps padrão (created_at / updated_at)
    public $timestamps = false;

    // Campos que podem ser preenchidos em massa
    protected $fillable = [
        'nome_original',
        'nome_armazenado',
        'caminho',
        'extensao',
        'tipo_id',
        'criado_por',
        'criado_em',
        'atualizado_em',
    ];

    // Casts úteis
    protected $casts = [
        'criado_em'     => 'datetime',
        'atualizado_em' => 'datetime',
    ];
}
