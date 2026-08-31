<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nome', 'descricao'])]
class Crime extends Model
{
    use HasFactory;

    protected $table = 'crimes';

    public function processosJudiciais(): HasMany
    {
        return $this->hasMany(ProcessoJudicial::class);
    }
}
