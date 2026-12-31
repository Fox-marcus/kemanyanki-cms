<?php
namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

trait HasTranslations
{
    public function translations(): HasMany
    {
        return $this->hasMany(static::getTranslationModelClass(), static::getTranslationForeignKey());
    }

    public static function getTranslationModelClass(): string
    {
        return static::class . 'Translation';
    }

    public static function getTranslationForeignKey(): string
    {
        return Str::snake(class_basename(static::class)) . '_id';
    }

    public function translation(?string $locale = null)
    {
        $locale = $locale ?: app()->getLocale();
        $fallback = config('app.fallback_locale', 'en');

        if ($this->relationLoaded('translations')) {
            return $this->translations->firstWhere('language_code', $locale)
                ?? $this->translations->firstWhere('language_code', $fallback);
        }

        return $this->translations()->where('language_code', $locale)->first()
            ?? $this->translations()->where('language_code', $fallback)->first();
    }

    public function translatedAttribute(string $attribute, ?string $locale = null)
    {
        $locale = $locale ?: app()->getLocale();
        $fallback = config('app.fallback_locale', 'en');

        $translation = $this->translation($locale);
        if ($translation && !empty($translation->$attribute)) {
            return $translation->$attribute;
        }

        if ($locale !== $fallback) {
            $fb = $this->translation($fallback);
            if ($fb && !empty($fb->$attribute)) {
                return $fb->$attribute;
            }
        }

        return null;
    }

    public function hasTranslation(?string $locale = null): bool
    {
        $locale = $locale ?: app()->getLocale();
        return $this->translations()->where('language_code', $locale)->exists();
    }
}
