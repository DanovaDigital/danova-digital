<?php

namespace App\Support;

/** Normalizes visitor-controlled values before they are written to the analytics tables. */
final class AnalyticsInput
{
    /** A non-empty string cut to the column size, or null for anything else (arrays, empty values). */
    public static function text(mixed $value, int $max): ?string
    {
        if (!is_string($value) || $value === '') {
            return null;
        }

        return mb_substr(mb_scrub($value, 'UTF-8'), 0, $max, 'UTF-8');
    }

    /**
     * The id if a matching row exists, otherwise null, so a made-up id cannot break a foreign key.
     *
     * @param class-string<\Illuminate\Database\Eloquent\Model> $model
     */
    public static function existingId(string $model, mixed $value): ?int
    {
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        return $id !== false && $model::query()->whereKey($id)->exists() ? $id : null;
    }
}
