<?php

namespace App\Observers;

use App\Models\Translation;
use Illuminate\Support\Facades\Cache;

class TranslationObserver
{
    public function saved(Translation $t): void
    {
        Cache::tags(['exports'])->flush();
    }

    public function deleted(Translation $t): void
    {
        Cache::tags(['exports'])->flush();
    }
}
