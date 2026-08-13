<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\CompanySequence;
use App\Services\QuotationNumberGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuotationNumberTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_number_is_qt_000001(): void
    {
        $company = Company::factory()->create();

        $number = app(QuotationNumberGenerator::class)->next($company->id);

        $this->assertSame('QT-000001', $number);
    }

    public function test_numbers_increment_sequentially(): void
    {
        $company = Company::factory()->create();
        $generator = app(QuotationNumberGenerator::class);

        $this->assertSame('QT-000001', $generator->next($company->id));
        $this->assertSame('QT-000002', $generator->next($company->id));
        $this->assertSame('QT-000003', $generator->next($company->id));
    }

    public function test_numbers_are_independent_per_company(): void
    {
        $companyA = Company::factory()->create();
        $companyB = Company::factory()->create();
        $generator = app(QuotationNumberGenerator::class);

        $generator->next($companyA->id);
        $generator->next($companyA->id);
        $generator->next($companyA->id);

        // Company B starts fresh at 1 despite Company A already being at 3 —
        // sequences must never leak across tenants.
        $this->assertSame('QT-000001', $generator->next($companyB->id));
    }

    public function test_repeated_calls_never_produce_duplicate_numbers(): void
    {
        $company = Company::factory()->create();
        $generator = app(QuotationNumberGenerator::class);

        $numbers = collect(range(1, 25))->map(fn () => $generator->next($company->id));

        $this->assertCount(25, $numbers->unique());
    }

    public function test_creates_sequence_row_on_first_use_if_missing(): void
    {
        $company = Company::factory()->create();
        $this->assertNull(CompanySequence::find($company->id));

        app(QuotationNumberGenerator::class)->next($company->id);

        $sequence = CompanySequence::find($company->id);
        $this->assertNotNull($sequence);
        $this->assertSame(1, $sequence->last_quotation_number);
    }
}
