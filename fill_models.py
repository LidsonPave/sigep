files = {
    "app/Models/Role.php": '''<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Attributes\\Fillable;
use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;

#[Fillable(['nome', 'descricao'])]
class Role extends Model
{
    use HasFactory;

    protected $table = 'roles';

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
''',

    "app/Models/SituacaoJuridica.php": '''<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Attributes\\Fillable;
use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;

#[Fillable(['nome', 'descricao'])]
class SituacaoJuridica extends Model
{
    use HasFactory;

    protected $table = 'situacoes_juridicas';

    public function reclusos(): HasMany
    {
        return $this->hasMany(Recluso::class, 'situacao_juridica_id');
    }

    public function processosJudiciais(): HasMany
    {
        return $this->hasMany(ProcessoJudicial::class, 'situacao_juridica_id');
    }

    public function historicosComoSituacaoAnterior(): HasMany
    {
        return $this->hasMany(HistoricoSituacaoJuridica::class, 'situacao_anterior_id');
    }

    public function historicosComoSituacaoNova(): HasMany
    {
        return $this->hasMany(HistoricoSituacaoJuridica::class, 'situacao_nova_id');
    }
}
''',

    "app/Models/Crime.php": '''<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Attributes\\Fillable;
use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;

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
''',

    "app/Models/Bloco.php": '''<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Attributes\\Fillable;
use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;
use Illuminate\\Database\\Eloquent\\SoftDeletes;

#[Fillable(['nome', 'descricao'])]
class Bloco extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'blocos';

    public function celas(): HasMany
    {
        return $this->hasMany(Cela::class);
    }
}
''',

    "app/Models/Cela.php": '''<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Attributes\\Fillable;
use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;
use Illuminate\\Database\\Eloquent\\SoftDeletes;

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
''',

    "app/Models/Recluso.php": '''<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Attributes\\Fillable;
use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;
use Illuminate\\Database\\Eloquent\\SoftDeletes;

#[Fillable([
    'nome_completo',
    'nome_pai',
    'nome_mae',
    'bi',
    'data_nascimento',
    'sexo',
    'nacionalidade',
    'contacto',
    'fotografia',
    'situacao_juridica_id',
    'cela_id',
    'data_entrada',
    'observacoes',
])]
class Recluso extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'reclusos';

    protected function casts(): array
    {
        return [
            'data_nascimento' => 'date',
            'data_entrada' => 'date',
        ];
    }

    public function situacaoJuridica(): BelongsTo
    {
        return $this->belongsTo(SituacaoJuridica::class);
    }

    public function cela(): BelongsTo
    {
        return $this->belongsTo(Cela::class);
    }

    public function processosJudiciais(): HasMany
    {
        return $this->hasMany(ProcessoJudicial::class);
    }

    public function historicoSituacoes(): HasMany
    {
        return $this->hasMany(HistoricoSituacaoJuridica::class);
    }

    public function visitas(): HasMany
    {
        return $this->hasMany(Visita::class);
    }

    public function movimentacoes(): HasMany
    {
        return $this->hasMany(Movimentacao::class);
    }
}
''',

    "app/Models/ProcessoJudicial.php": '''<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Attributes\\Fillable;
use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;
use Illuminate\\Database\\Eloquent\\SoftDeletes;

#[Fillable([
    'recluso_id',
    'crime_id',
    'numero_processo',
    'tribunal',
    'data_abertura',
    'situacao_juridica_id',
    'observacoes',
])]
class ProcessoJudicial extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'processos_judiciais';

    protected function casts(): array
    {
        return [
            'data_abertura' => 'date',
        ];
    }

    public function recluso(): BelongsTo
    {
        return $this->belongsTo(Recluso::class);
    }

    public function crime(): BelongsTo
    {
        return $this->belongsTo(Crime::class);
    }

    public function situacaoJuridica(): BelongsTo
    {
        return $this->belongsTo(SituacaoJuridica::class);
    }

    public function historicoSituacoes(): HasMany
    {
        return $this->hasMany(HistoricoSituacaoJuridica::class, 'processo_id');
    }
}
''',

    "app/Models/HistoricoSituacaoJuridica.php": '''<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Attributes\\Fillable;
use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

#[Fillable([
    'recluso_id',
    'processo_id',
    'situacao_anterior_id',
    'situacao_nova_id',
    'data_alteracao',
    'observacoes',
])]
class HistoricoSituacaoJuridica extends Model
{
    use HasFactory;

    protected $table = 'historico_situacoes_juridicas';

    protected function casts(): array
    {
        return [
            'data_alteracao' => 'datetime',
        ];
    }

    public function recluso(): BelongsTo
    {
        return $this->belongsTo(Recluso::class);
    }

    public function processo(): BelongsTo
    {
        return $this->belongsTo(ProcessoJudicial::class, 'processo_id');
    }

    public function situacaoAnterior(): BelongsTo
    {
        return $this->belongsTo(SituacaoJuridica::class, 'situacao_anterior_id');
    }

    public function situacaoNova(): BelongsTo
    {
        return $this->belongsTo(SituacaoJuridica::class, 'situacao_nova_id');
    }
}
''',

    "app/Models/Visitante.php": '''<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Attributes\\Fillable;
use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\HasMany;
use Illuminate\\Database\\Eloquent\\SoftDeletes;

#[Fillable(['nome_completo', 'documento', 'contacto', 'parentesco', 'observacoes'])]
class Visitante extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'visitantes';

    public function visitas(): HasMany
    {
        return $this->hasMany(Visita::class);
    }
}
''',

    "app/Models/Visita.php": '''<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Attributes\\Fillable;
use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

#[Fillable([
    'recluso_id',
    'visitante_id',
    'data_visita',
    'hora_entrada',
    'hora_saida',
    'observacoes',
])]
class Visita extends Model
{
    use HasFactory;

    protected $table = 'visitas';

    protected function casts(): array
    {
        return [
            'data_visita' => 'date',
        ];
    }

    public function recluso(): BelongsTo
    {
        return $this->belongsTo(Recluso::class);
    }

    public function visitante(): BelongsTo
    {
        return $this->belongsTo(Visitante::class);
    }
}
''',

    "app/Models/Movimentacao.php": '''<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Attributes\\Fillable;
use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

#[Fillable([
    'recluso_id',
    'user_id',
    'tipo',
    'descricao',
    'origem',
    'destino',
    'data_movimentacao',
    'observacoes',
])]
class Movimentacao extends Model
{
    use HasFactory;

    protected $table = 'movimentacoes';

    protected function casts(): array
    {
        return [
            'data_movimentacao' => 'datetime',
        ];
    }

    public function recluso(): BelongsTo
    {
        return $this->belongsTo(Recluso::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
''',

    "app/Models/Log.php": '''<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Attributes\\Fillable;
use Illuminate\\Database\\Eloquent\\Factories\\HasFactory;
use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Database\\Eloquent\\Relations\\BelongsTo;

#[Fillable([
    'user_id',
    'acao',
    'tabela_afetada',
    'registro_id',
    'descricao',
    'data_hora',
    'endereco_ip',
])]
class Log extends Model
{
    use HasFactory;

    protected $table = 'logs';

    protected function casts(): array
    {
        return [
            'data_hora' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
''',
}

for path, content in files.items():
    with open(path, "w") as f:
        f.write(content)
    print(f"OK: {path}")
