<?php

namespace App\Services;

use App\Models\Affiliate;
use App\Models\Tenant;

class TenantProvisioningService
{
    /**
     * Provision a new tenant database/environment for an approved affiliate.
     *
     * @param Affiliate $affiliate
     * @return Tenant
     */
    public function provision(Affiliate $affiliate): Tenant
    {
        // 1. Create Stancl Tenant Record
        $tenantId = 'affiliate-' . $affiliate->id;

        $tenant = Tenant::create([
            'id' => $tenantId,
            // 'plan' => 'standard', 
        ]);

        // 2. Link Tenant to Affiliate
        $affiliate->update([
            'tenant_id' => $tenantId,
            'status' => 'active'
        ]);

        // 3. Dispatch tenant specific provisioning jobs (e.g. initial setup emails)

        return $tenant;
    }
}
