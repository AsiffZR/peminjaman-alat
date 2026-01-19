<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    /**
     * Log aktivitas pengguna
     */
    public function logActivity($aksi, $model = null, $model_id = null, $deskripsi = null)
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'aksi' => $aksi,
                'model' => $model,
                'model_id' => $model_id,
                'deskripsi' => $deskripsi,
            ]);
        }
    }
}
