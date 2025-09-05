<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExportRequest;
use App\Services\TranslationExportService;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function __construct(private readonly TranslationExportService $service) {}

    public function export(ExportRequest $request)
    {

        set_time_limit(0); // allow long export
        ini_set('max_execution_time', 0);
        $locale = $request->query('locale', 'en');
        $format = $request->query('format', 'nested');
        $tags = $request->query('tags');

        $filePath = $this->service->export($locale, $tags ? explode(',', $tags) : [], $format);

        return response()->download(storage_path("app/{$filePath}"));
    }
}
