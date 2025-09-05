<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TranslationStoreRequest;
use App\Http\Requests\TranslationUpdateRequest;
use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use App\Models\TranslationKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TranslationController extends Controller
{
    public function index(Request $request)
    {
        $q = Translation::query()
            ->with(['key:id,key', 'locale:id,code'])
            ->join('translation_keys as tk', 'tk.id', '=', 'translations.translation_key_id')
            ->join('locales as l', 'l.id', '=', 'translations.locale_id');

        if ($s = $request->string('search')->toString()) {
            $q->where(function ($w) use ($s) {
                $w->where('tk.key', 'like', "%{$s}%")
                    ->orWhere('translations.content', 'like', "%{$s}%");
            });
        }

        if ($key = $request->string('key')->toString()) {
            $q->where('tk.key', 'like', "%{$key}%");
        }

        if ($content = $request->string('content')->toString()) {
            $q->where('translations.content', 'like', "%{$content}%");
        }

        if ($locale = $request->string('locale')->toString()) {
            $q->where('l.code', $locale);
        }

        if ($tags = $request->string('tags')->toString()) {
            $slugs = array_filter(array_map('trim', explode(',', $tags)));
            if ($slugs) {
                $q->join('translation_key_tag as tgt', 'tgt.translation_key_id', '=', 'tk.id')
                    ->join('tags as t', 't.id', '=', 'tgt.tag_id')
                    ->whereIn('t.slug', $slugs);
            }
        }

        $perPage = min((int)$request->query('per_page', 50), 200);
        $rows = $q->select('translations.*', 'tk.key as key', 'l.code as locale')
            ->orderBy('tk.key')->orderBy('l.code')
            ->paginate($perPage);

        return $rows;
    }

    public function store(TranslationStoreRequest $request)
    {
        $payload = $request->validated();

        return DB::transaction(function () use ($payload) {
            $key = TranslationKey::firstOrCreate(['key' => $payload['key']]);
            $locale = Locale::firstOrCreate(['code' => $payload['locale']], ['name' => strtoupper($payload['locale'])]);

            $translation = Translation::where('translation_key_id', $key->id)
                ->where('locale_id', $locale->id)
                ->first();

            if ($translation) {
                $translation->content = $payload['content'];
                $translation->increment('version');
                $translation->save();
            } else {
                $translation = Translation::create([
                    'translation_key_id' => $key->id,
                    'locale_id' => $locale->id,
                    'content' => $payload['content'],
                    'version' => 1,
                ]);
            }

            if (!empty($payload['tags'])) {
                $tagIds = collect($payload['tags'])->map(function ($name) {
                    $slug = \Str::slug($name);
                    $tag = Tag::firstOrCreate(['slug' => $slug], ['name' => $name]);
                    return $tag->id;
                });
                $key->tags()->syncWithoutDetaching($tagIds->all());
            }

            return response()->json([
                'id' => $translation->id,
                'key' => $key->key,
                'locale' => $locale->code,
                'content' => $translation->content,
                'version' => $translation->version,
            ], 201);
        });
    }

    public function show(Translation $translation)
    {
        $translation->load(['key:id,key', 'locale:id,code']);
        return [
            'id' => $translation->id,
            'key' => $translation->key->key,
            'locale' => $translation->locale->code,
            'content' => $translation->content,
            'version' => $translation->version,
            'updated_at' => $translation->updated_at,
        ];
    }

    public function update(TranslationUpdateRequest $request, Translation $translation)
    {
        $translation->update([
            'content' => $request->validated()['content'],
            'version' => $translation->version + 1,
        ]);
        return response()->json(['message' => 'Updated']);
    }

    public function destroy(Translation $translation)
    {
        $translation->delete();
        return response()->noContent();
    }
}
