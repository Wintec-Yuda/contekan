<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait LogsActivity
{
    protected static function bootLogsActivity(): void // dijalankan otomatis oleh Laravel
    {
        static::created(fn ($model) => $model->logActivity('created'));
        static::deleted(fn ($model) => $model->logActivity('deleted'));
        static::updated(function ($model) {
            $changes = [];
            foreach ($model->getChanges() as $column => $new) {
                if (! in_array($column, ['updated_at', 'password', 'remember_token'])) {
                    $changes[$column] = ['old' => $model->getOriginal($column), 'new' => $new];
                }
            }

            if ($changes) {
                $model->logActivity('updated', $changes);
            }
        });
    }

    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }

    public function logActivity(string $action, ?array $changes = null): void
    {
        $this->activityLogs()->create(['user_id' => auth()->id(), 'action' => $action, 'changes' => $changes]);
    }
}
