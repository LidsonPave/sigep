<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['nome', 'sexo', 'tipo_ocupacao', 'descricao'])]
class Bloco extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'blocos';

    public function celas(): HasMany
    {
        return $this->hasMany(Cela::class);
    }
}
