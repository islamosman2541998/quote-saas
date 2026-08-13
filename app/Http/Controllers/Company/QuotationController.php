<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Services\QuotationNumberGenerator;
use App\Services\QuotationPdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuotationController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Quotation::class);

        $quotations = Quotation::query()
            ->with(['customer', 'template', 'creator'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(function ($q) use ($search) {
                    $q->where('quotation_number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhereHas('items', fn ($itemQuery) => $itemQuery->where('product_name', 'like', "%{$search}%"));
                });
            })
            ->when($request->filled('customer_id'), fn ($query) => $query->where('customer_id', $request->integer('customer_id')))
            ->when($request->filled('currency'), fn ($query) => $query->where('currency', $request->string('currency')->toString()))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('quotation_date', '>=', $request->date('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('quotation_date', '<=', $request->date('date_to')))
            ->latest('quotation_date')
            ->paginate(15)
            ->withQueryString();

        $customers = Customer::orderBy('name')->get(['id', 'name']);
        $currencies = SettingsController::CURRENCIES;

        return view('company.quotations.index', compact('quotations', 'customers', 'currencies'));
    }

    public function create(): View
    {
        $this->authorize('create', Quotation::class);

        return view('company.quotations.create');
    }

    public function show(Quotation $quotation): View
    {
        $this->authorize('view', $quotation);

        $quotation->load(['items', 'template', 'customer', 'creator']);

        return view('company.quotations.show', compact('quotation'));
    }

    public function edit(Quotation $quotation): View
    {
        $this->authorize('update', $quotation);

        return view('company.quotations.edit', compact('quotation'));
    }

    public function duplicate(Quotation $quotation): RedirectResponse
    {
        $this->authorize('view', $quotation);
        $this->authorize('create', Quotation::class);

        $quotation->load('items');

        $copy = DB::transaction(function () use ($quotation) {
            $newNumber = app(QuotationNumberGenerator::class)->next($quotation->company_id);
            $today = now();

            $new = Quotation::create([
                'quotation_number' => $newNumber,
                'customer_id' => $quotation->customer_id,
                'customer_name' => $quotation->customer_name,
                'quotation_date' => $today->format('Y-m-d'),
                'valid_until' => $today->copy()->addDays(15)->format('Y-m-d'),
                'currency' => $quotation->currency,
                'quotation_template_id' => $quotation->quotation_template_id,
                'subtotal' => $quotation->subtotal,
                'tax_enabled' => $quotation->tax_enabled,
                'tax_rate' => $quotation->tax_rate,
                'tax_amount' => $quotation->tax_amount,
                'grand_total' => $quotation->grand_total,
                'terms_and_conditions' => $quotation->terms_and_conditions,
                'company_snapshot' => $quotation->company_snapshot,
                'contact_snapshot' => $quotation->contact_snapshot,
                'created_by' => auth()->id(),
            ]);

            foreach ($quotation->items as $item) {
                QuotationItem::create([
                    'quotation_id' => $new->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product_name,
                    'country_of_origin' => $item->country_of_origin,
                    'product_image' => $item->product_image,
                    'unit_price' => $item->unit_price,
                    'quantity' => $item->quantity,
                    'line_total' => $item->line_total,
                    'sort_order' => $item->sort_order,
                ]);
            }

            return $new;
        });

        return redirect()->route('company.quotations.show', $copy)
            ->with('success', app()->getLocale() === 'ar' ? 'تم نسخ عرض السعر بنجاح.' : 'Quotation duplicated successfully.');
    }

    public function destroy(Quotation $quotation): RedirectResponse
    {
        $this->authorize('delete', $quotation);

        $quotation->delete();

        return redirect()->route('company.quotations.index')
            ->with('success', app()->getLocale() === 'ar' ? 'تم حذف عرض السعر.' : 'Quotation deleted.');
    }

    public function download(Quotation $quotation, QuotationPdfService $pdfService): Response
    {
        $this->authorize('download', $quotation);

        set_time_limit(120);

        $pdf = $pdfService->generate($quotation);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$quotation->quotation_number.'.pdf"',
        ]);
    }
}
