<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Assigns a UUID primary key on create.
 *
 * Laravel 8 has no HasUuids trait, and the existing MLB 2026 models each repeat
 * the same boot hook. This is that hook, once.
 */
trait HasUuidKey
{
    protected static function bootHasUuidKey(): void
    {
        static::creating(function ($model) {
            $key = $model->getKeyName();

            if (empty($model->{$key})) {
                $model->{$key} = (string) Str::uuid();
            }
        });
    }

    public function initializeHasUuidKey(): void
    {
        $this->keyType = 'string';
        $this->incrementing = false;
    }
}
