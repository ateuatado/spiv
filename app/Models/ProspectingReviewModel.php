<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Model: ProspectingReviewModel
 * Decisões de aprovação ou rejeição de suspeitas de prospecção.
 * Registros imutáveis — sem updatedField.
 */
class ProspectingReviewModel extends Model
{
    protected $table            = 'prospecting_reviews';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = false;

    protected $allowedFields = [
        'flag_id', 'revisado_por', 'decisao', 'justificativa',
    ];

    protected array $validationRules = [
        'flag_id'       => 'required|integer',
        'revisado_por'  => 'required|integer',
        'decisao'       => 'required|in_list[liberado,rejeitado]',
        'justificativa' => 'required',
    ];
}
