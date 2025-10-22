<?php

namespace App\Traits;

use Hidehalo\Nanoid\Client as NanoidClient;

trait HasNanoId
{
    /**
     * Boot the HasNanoId trait for a model.
     */
    protected static function bootHasNanoId(): void
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = static::generateNanoId();
            }
        });
    }

    /**
     * Generate a NanoID.
     */
    public static function generateNanoId(): string
    {
        $client = new NanoidClient();

        // Generate 12-character NanoID (72 bits of entropy)
        // URL-safe alphabet: A-Za-z0-9_-
        return $client->generateId(12);
    }

    /**
     * Get the value indicating whether the IDs are incrementing.
     */
    public function getIncrementing(): bool
    {
        return false;
    }

    /**
     * Get the data type of the primary key ID.
     */
    public function getKeyType(): string
    {
        return 'string';
    }
}
