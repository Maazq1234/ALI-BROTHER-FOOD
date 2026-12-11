<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['changes' => 'array'];

    public static function record(string $action, ?Model $subject = null, array $changes = []): void
    {
        static::create(['user_id' => auth()->id(), 'action' => $action, 'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(), 'changes' => $changes, 'ip' => request()->ip()]);
    }
}
