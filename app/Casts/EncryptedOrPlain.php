<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Throwable;

/**
 * Bank account numbers and PANs are encrypted at rest. Rows written before
 * encryption was introduced are still plaintext, so reads fall back to the
 * stored value until the next save re-encrypts it.
 */
class EncryptedOrPlain implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        try {
            return (string) decrypt($value);
        } catch (Throwable) {
            return (string) $value;
        }
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return encrypt((string) $value);
    }
}
