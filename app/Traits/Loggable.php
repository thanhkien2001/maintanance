<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait Loggable
{
    public static function bootLoggable()
    {
        static::created(function ($model) {
            self::logAction('created', $model);
        });

        static::updated(function ($model) {
            self::logAction('updated', $model);
        });

        static::deleted(function ($model) {
            self::logAction('deleted', $model);
        });
    }

    protected static function logAction($action, $model)
    {
        if (Auth::check()) {
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action' => ucfirst($action) . ' ' . class_basename($model),
                'model_type' => get_class($model),
                'model_id' => $model->id,
                'description' => "Đã " . strtolower($action) . " bản ghi trong " . class_basename($model),
                'data' => $action === 'updated' ? [
                    'old' => array_intersect_key($model->getOriginal(), $model->getChanges()),
                    'new' => $model->getChanges(),
                ] : $model->getAttributes(),
                'ip_address' => Request::ip(),
            ]);
        }
    }
}
