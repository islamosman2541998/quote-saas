<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\QuotationTemplate;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function __construct(private readonly ImageUploadService $images)
    {
    }

    public function index(): View
    {
        $templates = QuotationTemplate::ordered()->get();

        return view('super-admin.templates.index', compact('templates'));
    }

    public function update(Request $request, QuotationTemplate $template): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $thumbnailPath = $template->thumbnail_path;

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $this->images->replace($thumbnailPath, $request->file('thumbnail'), 'quotation-templates');
        }

        $template->update([
            'name' => $validated['name'],
            'thumbnail_path' => $thumbnailPath,
        ]);

        return back()->with('success', app()->getLocale() === 'ar' ? 'تم تحديث القالب.' : 'Template updated.');
    }

    public function activate(QuotationTemplate $template): RedirectResponse
    {
        $template->update(['is_active' => true]);

        return back()->with('success', app()->getLocale() === 'ar' ? 'تم تفعيل القالب.' : 'Template activated.');
    }

    public function deactivate(QuotationTemplate $template): RedirectResponse
    {
        $template->update(['is_active' => false]);

        return back()->with('success', app()->getLocale() === 'ar' ? 'تم تعطيل القالب.' : 'Template deactivated.');
    }

    public function moveUp(QuotationTemplate $template): RedirectResponse
    {
        $this->swapOrder($template, 'previous');

        return back();
    }

    public function moveDown(QuotationTemplate $template): RedirectResponse
    {
        $this->swapOrder($template, 'next');

        return back();
    }

    private function swapOrder(QuotationTemplate $template, string $direction): void
    {
        $neighbor = $direction === 'previous'
            ? QuotationTemplate::where('sort_order', '<', $template->sort_order)->orderByDesc('sort_order')->first()
            : QuotationTemplate::where('sort_order', '>', $template->sort_order)->orderBy('sort_order')->first();

        if (! $neighbor) {
            return;
        }

        [$a, $b] = [$template->sort_order, $neighbor->sort_order];
        $template->update(['sort_order' => $b]);
        $neighbor->update(['sort_order' => $a]);
    }
}
