<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Locale;
use Illuminate\Support\Facades\Cache;

class ExportTranslations extends Command
{
    protected $signature = 'translations:export {locale} {--format=flat} {--tags=}';
    protected $description = 'Export translations as JSON for frontend apps';

    public function handle()
    {
        $localeCode = $this->argument('locale');
        $format = $this->option('format');
        $tags = $this->option('tags') ? explode(',', $this->option('tags')) : null;

        $locale = Locale::where('code', $localeCode)->first();
        if (!$locale) {
            $this->error("Locale {$localeCode} not found.");
            return 1;
        }

        $cacheKey = "export_{$localeCode}_{$format}_" . md5(json_encode($tags));
        $data = Cache::remember($cacheKey, 60, function () use ($locale, $format, $tags) {
            $query = \DB::table('translations as tr')
                ->join('translation_keys as tk', 'tk.id', '=', 'tr.translation_key_id')
                ->join('locales as l', 'l.id', '=', 'tr.locale_id')
                ->where('l.id', $locale->id)
                ->select('tk.key', 'tr.content');

            if ($tags) {
                $query->join('translation_key_tag as tgt', 'tgt.translation_key_id', '=', 'tk.id')
                    ->join('tags as t', 't.id', '=', 'tgt.tag_id')
                    ->whereIn('t.slug', $tags);
            }

            $rows = $query->get();
            if ($format === 'nested') {
                $nested = [];
                foreach ($rows as $r) {
                    data_set($nested, $r->key, $r->content);
                }
                return $nested;
            }

            $map = [];
            foreach ($rows as $r) {
                $map[$r->key] = $r->content;
            }
            return $map;
        });

        $this->line(json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        return 0;
    }
}
