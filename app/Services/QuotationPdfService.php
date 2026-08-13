<?php

namespace App\Services;

use App\Models\Quotation;
use Illuminate\Support\Facades\File;
use Spatie\Browsershot\Browsershot;

/**
 * Renders a quotation to PDF bytes via headless Chrome (Browsershot).
 *
 * Deliberately builds one fully self-contained HTML string (CSS inlined,
 * images embedded as base64 data URIs) and hands it to Chrome directly via
 * Browsershot::html(), rather than pointing Chrome at a URL on this same
 * app. Chrome navigating back into our own Laravel server deadlocks a
 * single-worker PHP dev server (the outer download request can't free its
 * only worker slot for the inner render request to even start) — and even
 * on a properly concurrent server it's an unnecessary network hop. A
 * self-contained document has zero outbound HTTP dependency, so it works
 * identically everywhere.
 */
class QuotationPdfService
{
    public function generate(Quotation $quotation): string
    {
        $quotation->loadMissing(['items', 'template']);

        $data = QuotationTemplateData::fromQuotation($quotation, asDataUris: true);
        $isRtl = app()->getLocale() === 'ar';

        $css = $this->compiledCss($isRtl ? 'resources/css/app-rtl.css' : 'resources/css/app.css');

        $html = view('quotations.pdf', [
            'quotation' => $quotation,
            'data' => $data,
            'inlineCss' => $css,
        ])->render();

        $browsershot = Browsershot::html($html)
            ->waitUntilNetworkIdle()
            ->format('A4')
            ->showBackground()
            ->noSandbox()
            ->margins(0, 0, 0, 0);

        if ($nodeBinary = config('browsershot.node_binary')) {
            $browsershot->setNodeBinary($nodeBinary);
        }

        if ($chromePath = config('browsershot.chrome_path')) {
            $browsershot->setChromePath($chromePath);
        }

        return $browsershot->pdf();
    }

    private function compiledCss(string $entry): string
    {
        $manifestPath = public_path('build/manifest.json');

        if (! File::exists($manifestPath)) {
            return '';
        }

        $manifest = json_decode(File::get($manifestPath), true);
        $cssFile = $manifest[$entry]['file'] ?? null;

        if (! $cssFile) {
            return '';
        }

        $cssPath = public_path('build/'.$cssFile);

        return File::exists($cssPath) ? File::get($cssPath) : '';
    }
}
