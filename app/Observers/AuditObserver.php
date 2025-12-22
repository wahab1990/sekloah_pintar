<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditObserver
{
    protected array $ignore = [
        'password',
        'remember_token',
        'updated_at',
        'email_verified_at',
    ];

    private function removeIgnoredFields(array $data): array
    {
        return array_diff_key($data, array_flip($this->ignore));
    }

    private function shouldSkip(): bool
    {
        $user = Auth::user();
        $wali = Auth::guard('ppdb')->user();

        // Skip jika login PPDB atau tidak ada user (guest)
        return ($wali || !$user);
    }

    public function created(Model $model): void
    {
        if ($this->shouldSkip()) return;

        $user = Auth::user();
        $data = $this->removeIgnoredFields($model->getAttributes());

        AuditLog::create([
            'user_id'    => $user->id,
            'role'       => $user->role,
            'model'      => class_basename($model),
            'model_id'   => $model->id,
            'action'     => 'create',
            'detail'     => ['new' => $data],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'lembaga_id' => $user->lembaga_id,
        ]);
    }

    public function updated(Model $model): void
    {
        if ($this->shouldSkip()) return;

        $user = Auth::user();
        $changes = [];

        foreach ($model->getDirty() as $field => $newValue) {
            if (in_array($field, $this->ignore)) continue;
            $oldValue = $model->getOriginal($field);

            if ($oldValue != $newValue) {
                $changes[$field] = [
                    'old' => $oldValue,
                    'new' => $newValue,
                ];
            }
        }

        if (!empty($changes)) {
            AuditLog::create([
                'user_id'    => $user->id,
                'role'       => $user->role,
                'model'      => class_basename($model),
                'model_id'   => $model->id,
                'action'     => 'update',
                'detail'     => ['changed' => $changes],
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'lembaga_id' => $user->lembaga_id,
            ]);
        }
    }

    public function deleted(Model $model): void
    {
        if ($this->shouldSkip()) return;

        $user = Auth::user();
        $data = $this->removeIgnoredFields($model->getOriginal());

        AuditLog::create([
            'user_id'    => $user->id,
            'role'       => $user->role,
            'model'      => class_basename($model),
            'model_id'   => $model->id,
            'action'     => 'delete',
            'detail'     => ['old' => $data],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'lembaga_id' => $user->lembaga_id,
        ]);
    }
}

