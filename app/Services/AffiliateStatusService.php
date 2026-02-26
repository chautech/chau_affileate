<?php

namespace App\Services;

use App\Models\Affiliate;
use App\Models\AffiliateStatusLog;

class AffiliateStatusService
{
    /**
     * Change an affiliate's operational status and log the event.
     *
     * @param Affiliate $affiliate
     * @param string $newStatus 'active', 'suspended', 'revoked'
     * @param string $reason
     * @param int $userId
     * @return void
     */
    public function changeStatus(Affiliate $affiliate, string $newStatus, string $reason, int $userId): void
    {
        $oldStatus = $affiliate->status;

        // Log the change
        AffiliateStatusLog::create([
            'affiliate_id' => $affiliate->id,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'changed_by' => $userId,
            'reason' => $reason
        ]);

        // Update Affiliate status
        $affiliate->update(['status' => $newStatus]);

    // If suspended/revoked, trigger Jobs to restrict tenant access domains, etc...
    }
}
