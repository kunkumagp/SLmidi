<?php

namespace App\\Support;

use Illuminate\\Database\\Eloquent\\Model;
use Illuminate\\Support\\Str;
use InvalidArgumentException;

class UniqueSlug
{
    /**
     * Generate a unique slug for an Eloquent model class.
     *
     * @param class-string<Model> $modelClass
     */
    public static function generate(string $value, string $modelClass, ?int $ignoreId = null, int $maxLength = 220): string
    {
        if (! is_subclass_of($modelClass, Model::class)) {
            throw new InvalidArgumentException('The slug target must be an Eloquent model.');
        }

        $base = Str::slug($value);
        if ($base === '') {
            $base = 'item';
        }

        $candidate = Str::limit($base, $maxLength, '');
        $suffix = 1;

        while (true) {
            $query = $modelClass::query()->where('slug', $candidate);
            if ($ignoreId !== null) {
                $query->whereKeyNot($ignoreId);
            }

            if (! $query->exists()) {
                return $candidate;
            }

            $tail = '-'.$suffix++;
            $candidate = Str::limit($base, $maxLength - strlen($tail), '').$tail;
        }
    }
}
