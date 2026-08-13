<?php

namespace App\Services;

use App\Models\CompanySequence;
use Illuminate\Support\Facades\DB;

/**
 * Generates a company-scoped, collision-safe quotation number (QT-000001,
 * QT-000002, ...). Uses a row lock on the company's sequence counter inside
 * a transaction rather than MAX(id)+1, so concurrent requests from the same
 * company can never be handed the same number.
 */
class QuotationNumberGenerator
{
    public function next(int $companyId): string
    {
        return DB::transaction(function () use ($companyId) {
            $sequence = CompanySequence::where('company_id', $companyId)->lockForUpdate()->first();

            if (! $sequence) {
                $sequence = CompanySequence::create(['company_id' => $companyId, 'last_quotation_number' => 0]);
                $sequence = CompanySequence::where('company_id', $companyId)->lockForUpdate()->first();
            }

            $next = $sequence->last_quotation_number + 1;
            $sequence->update(['last_quotation_number' => $next]);

            return 'QT-'.str_pad((string) $next, 6, '0', STR_PAD_LEFT);
        });
    }
}
