<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['bloco_id', 'numero', 'capacidade_maxima', 'status', 'descricao'])]
class Cela extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'celas';

    public function bloco(): BelongsTo
    {
        return $this->belongsTo(Bloco::class);
    }

    public function reclusos(): HasMany
    {
        return $this->hasMany(Recluso::class);
    }
}
