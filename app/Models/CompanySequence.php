<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['company_id', 'last_quotation_number'])]
class CompanySequence extends Model
{
    protected $primaryKey = 'company_id';

    public $incrementing = false;

    protected function casts(): array
    {
        return [
            'last_quotation_number' => 'integer',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
