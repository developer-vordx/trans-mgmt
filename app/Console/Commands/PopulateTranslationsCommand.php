<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\{Locale, Tag, TranslationKey, Translation};

class PopulateTranslationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Example:
     * php artisan translations:populate --locales=en,fr,es --tags=web,mobile,desktop --count=100000
     */
    protected $signature = 'translations:populate
        {--locales= : Comma-separated locale codes (e.g. en,fr,es)}
        {--tags= : Comma-separated tag slugs (e.g. web,mobile,desktop)}
        {--count=100000 : Number of translation keys to create}';

    /**
     * The console command description.
     */
    protected $description = 'Populate the database with many translations for scalability testing.';

    public function handle()
    {
        $count = (int) $this->option('count');
        $locales = explode(',', $this->option('locales') ?: 'en');
        $tags = explode(',', $this->option('tags') ?: 'default');

        $this->info("Creating {$count} keys and translations for locales [" . implode(',', $locales) . "] with tags [" . implode(',', $tags) . "]...");

        // Ensure locales exist
        $localeIds = [];
        foreach ($locales as $code) {
            $locale = Locale::firstOrCreate(
                ['code' => trim($code)],
                ['name' => strtoupper(trim($code))]
            );
            $localeIds[$locale->code] = $locale->id;
        }

        // Ensure tags exist
        $tagIds = [];
        foreach ($tags as $slug) {
            $tag = Tag::firstOrCreate(
                ['slug' => trim($slug)],
                ['name' => ucfirst(trim($slug))]
            );
            $tagIds[$tag->slug] = $tag->id;
        }

        // Flatten to numeric array for array_rand
        $tagIdList = array_values($tagIds);

        DB::disableQueryLog();
        $chunk = 1000;
        $bar = $this->output->createProgressBar($count);
        $bar->start();

        for ($i = 0; $i < $count; $i += $chunk) {
            $keys = [];
            $now = now();

            for ($j = 0; $j < $chunk; $j++) {
                $keys[] = [
                    'key' => 'msg.' . Str::slug(Str::random(12)),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            // Insert translation keys
            TranslationKey::insert($keys);
            $inserted = TranslationKey::latest('id')->take($chunk)->pluck('id', 'key')->toArray();

            $trs = [];
            $pivots = [];

            foreach ($inserted as $keyStr => $id) {
                // assign 1–2 random tags
                $sampleCount = min(2, count($tagIdList));
                $randIndexes = (array) array_rand($tagIdList, $sampleCount);

                foreach ($randIndexes as $randIdx) {
                    $pivots[] = [
                        'translation_key_id' => $id,
                        'tag_id' => $tagIdList[$randIdx],
                    ];
                }

                // insert translations for each locale
                foreach ($localeIds as $code => $lid) {
                    $trs[] = [
                        'translation_key_id' => $id,
                        'locale_id' => $lid,
                        'content' => ucfirst(str_replace('.', ' ', $keyStr)) . " ({$code})",
                        'version' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            // bulk insert
            Translation::insert($trs);
            DB::table('translation_key_tag')->insert($pivots);

            $bar->advance($chunk);
        }

        $bar->finish();
        $this->newLine();
        $this->info("✅ Done populating {$count} translations.");
    }
}
