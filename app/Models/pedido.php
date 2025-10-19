<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pedido extends Model
{
    use HasFactory;

    // Nome da tabela
    protected $table = 'pedidos_fundos';

    // Chave primária
    protected $primaryKey = 'id';

    // Desligar timestamps padrão (created_at/updated_at)
    public $timestamps = false;

    // Campos preenchíveis em massa
    protected $fillable = [
        'sector_requisitante',
        'fonte_financiamento',
        'receitas_proprias',
        'data_pedido',
        'valor_requisitado',
        'valor_extenso',
        'descricao',
        'cliente',
        'requisitante',
        'autorizado_por',
        'data_requisitado',
        'data_recebido',
        'criado_em',
    ];

    // Casts úteis
    protected $casts = [
        'data_pedido'     => 'date',
        'data_requisitado'=> 'date',
        'data_recebido'   => 'date',
        'criado_em'       => 'datetime',
        'valor_requisitado' => 'decimal:2',
    ];
}
