<?php

namespace App\Models\Concerns;

use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

/**
 * Enforces tenant isolation at the query layer: every query against a model
 * using this trait is automatically filtered to the authenticated user's
 * company, and every new record is automatically stamped with it. Super
 * Admin (no company_id) is never scoped, since it operates across tenants
 * by design. company_id must never be trusted from request input — this
 * trait is the only place it gets set.
 */
trait BelongsToCompany
{
    protected static function bootBelongsToCompany(): void
    {
        static::addGlobalScope('company', function (Builder $builder) {
            $user = Auth::user();

            if ($user && ! $user->is_super_admin) {
                $builder->where($builder->getModel()->getTable().'.company_id', $user->company_id);
            }
        });

        static::creating(function ($model) {
            if (empty($model->company_id)) {
                $user = Auth::user();

                if ($user && $user->company_id) {
                    $model->company_id = $user->company_id;
                }
            }
        });
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
