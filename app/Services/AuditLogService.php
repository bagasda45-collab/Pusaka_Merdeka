<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

class AuditLogService
{
    public function record(
        string $action,
        string $description,
        ?User $user = null,
        ?string $entityType = null,
        ?int $entityId = null,
        array $metadata = [],
        ?Request $request = null,
    ): AuditLog {
        $req = $request ?? request();
        $actor = $user ?? auth()->user();

        return AuditLog::create([
            'user_id' => $actor?->id,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => mb_substr($description, 0, 255),
            'ip_address' => $req?->ip(),
            'user_agent' => $req?->userAgent() ? mb_substr($req->userAgent(), 0, 255) : null,
            'metadata' => $metadata ?: null,
            'created_at' => now(),
        ]);
    }
}
