<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model: ProspectingFlagModel
 * Suspeitas de prospecção antifraude baseadas em CPF de sócios.
 */
class ProspectingFlagModel extends Model
{
    protected $table            = 'prospecting_flags';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields = [
        'cnpj', 'cpf_socio', 'cnpj_relacionado', 'motivo',
        'analisado_por', 'analisado_em', 'status', 'complemento',
    ];

    protected array $validationRules = [
        'cnpj'      => 'required|max_length[14]',
        'cpf_socio' => 'required|max_length[11]',
        'motivo'    => 'required',
    ];

    /** Retorna todas as suspeitas pendentes de revisão. */
    public function getPending(): array
    {
        return $this->where('status', 'pendente')
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }
}
