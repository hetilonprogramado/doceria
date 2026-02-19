<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Funcionario extends Model
{
    protected $table = 'funcionarios';

    protected $fillable = [
        'nome',
        'cpf',
        'phone',
        'cargo_id',
        'email',
        'email',
        'salario',
        'admissao',
        'demissao',
        'status',
    ];

    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];
    protected $primaryKey = 'id';

    use SoftDeletes;

    protected $dates = ['deleted_at'];

    public function cargo()
    {
        return $this->belongsTo(Cargo::class, 'cargo_id');
    }

}
