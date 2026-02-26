<?php

namespace App\Services;

use App\Models\Affiliate;
use App\Models\MonitoringAssignment;

class MonitoringAssignmentService
{
    /**
     * Assign an evaluator to formally monitor an affiliate institution.
     *
     * @param Affiliate $affiliate
     * @param int $evaluatorId User ID
     * @param string|null $dueBy
     * @return MonitoringAssignment
     */
    public function assign(Affiliate $affiliate, int $evaluatorId, ?string $dueBy = null): MonitoringAssignment
    {
        return MonitoringAssignment::create([
            'affiliate_id' => $affiliate->id,
            'evaluator_id' => $evaluatorId,
            'due_by' => $dueBy,
            'status' => 'assigned'
        ]);
    }
}
