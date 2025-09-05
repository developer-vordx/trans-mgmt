<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TranslationExportService
{
    /**
     * Export translations for a given locale into JSON.
     * Stores both in cache and as a file under storage/app/exports/{locale}.json
     */
    public function export(string $locale, array $tags = [], string $format = 'flat'): string
    {
        $cacheKey = 'export:' . $locale . ':' . md5(implode(',', $tags)) . ':' . $format;

        $json = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($locale, $tags, $format) {
            $query = DB::table('translations as tr')
                ->join('translation_keys as tk', 'tk.id', '=', 'tr.translation_key_id')
                ->join('locales as l', 'l.id', '=', 'tr.locale_id')
                ->where('l.code', $locale)
                ->select('tk.key', 'tr.content');

            if ($tags) {
                $query->join('translation_key_tag as tgt', 'tgt.translation_key_id', '=', 'tk.id')
                    ->join('tags as t', 't.id', '=', 'tgt.tag_id')
                    ->whereIn('t.slug', array_map(fn($s) => \Str::slug($s), $tags));
            }

            $map = [];
            $query->orderBy('tk.key')->chunk(5000, function ($rows) use (&$map) {
                foreach ($rows as $r) {
                    $map[$r->key] = $r->content;
                }
            });

            if ($format === 'nested') {
                $nested = [];
                foreach ($map as $key => $val) {
                    data_set($nested, $key, $val);
                }
                return json_encode($nested, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
            }

            return json_encode($map, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        });

        // Save to storage/app/exports/{locale}.json
        $filePath = "exports/{$locale}.json";
        Storage::disk('local')->put($filePath, $json);

        return $filePath; // relative path in storage
    }
}
