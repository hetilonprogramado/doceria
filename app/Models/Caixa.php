<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Cliente;

class Caixa extends Model
{
    protected $table = 'caixas';

    protected $fillable = [
        'cliente_id',
        'telefone',
        'produto_id',
        'quantidade',
        'tipo_consumo',
        'forma_pagamento',
        'total_valor',
        'observacao',
        'data_venda',
        'data_entrega',
        'tipo_cliente',
        'status',
        'cliente_nome',
    ];

    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];
    protected $primaryKey = 'id';

    use SoftDeletes;

    protected $dates = ['deleted_at'];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    public function produto()
    {
        return $this->belongsTo(Produto::class, 'produto_id');
    }
}
