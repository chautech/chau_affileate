<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    public static function bootAuditable()
    {
        static::created(function ($model) {
            $model->audit('created');
        });

        static::updated(function ($model) {
            $model->audit('updated');
        });

        static::deleted(function ($model) {
            $model->audit('deleted');
        });
    }

    public function audit($event)
    {
        $oldValues = $event === 'updated' || $event === 'deleted' ? $this->getOriginal() : null;
        $newValues = $event === 'created' || $event === 'updated' ? $this->getAttributes() : null;

        AuditLog::create([
            'tenant_id' => tenant('id') ?? null, // tenant context if active
            'user_id' => Auth::id(),
            'event' => $event,
            'auditable_type' => static::class ,
            'auditable_id' => $this->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'url' => request()->fullUrl(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
