<?php

namespace App\Livewire\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait GeneratesUniqueSlug
{
    /**
     * Generate a unique, non-empty URL slug for a model, preserving the existing
     * slug when updating a record whose title/name has not changed.
     *
     * @param  class-string<Model>  $modelClass
     */
    protected function generateUniqueSlug(
        string $modelClass,
        string $source,
        ?int $ignoreId = null,
        string $fallbackPrefix = 'item',
        string $sourceAttribute = 'title'
    ): string {
        if ($ignoreId) {
            $existing = $modelClass::find($ignoreId);
            if ($existing && $existing->{$sourceAttribute} === $source && filled($existing->slug)) {
                return $existing->slug;
            }
        }

        $baseSlug = Str::limit(Str::slug($source), 240, '');
        if ($baseSlug === '') {
            $baseSlug = $fallbackPrefix.'-'.Str::lower(Str::random(6));
        }

        $slug = $baseSlug;
        while ($modelClass::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $baseSlug.'-'.Str::lower(Str::random(4));
        }

        return $slug;
    }
}
