<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    /**
     * Write one audit row for a sensitive store or admin action (AUDIT-001, AUDIT-002).
     *
     * @param  array<string, mixed>  $meta
     */
    public function record(?Store $store, ?User $actor, string $action, ?Model $subject = null, array $meta = []): AuditLog
    {
        return AuditLog::create([
            'store_id' => $store?->getKey(),
            'actor_id' => $actor?->getKey(),
            'action' => $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'meta' => $meta,
        ]);
    }
}
