<?php

namespace App\Policies;

use App\Models\Quotation;
use App\Models\User;

class QuotationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('quotations.view');
    }

    public function view(User $user, Quotation $quotation): bool
    {
        return $user->can('quotations.view') && $user->company_id === $quotation->company_id;
    }

    public function create(User $user): bool
    {
        return $user->can('quotations.create');
    }

    public function update(User $user, Quotation $quotation): bool
    {
        return $user->can('quotations.edit') && $user->company_id === $quotation->company_id;
    }

    public function delete(User $user, Quotation $quotation): bool
    {
        return $user->can('quotations.delete') && $user->company_id === $quotation->company_id;
    }

    public function print(User $user, Quotation $quotation): bool
    {
        return $user->can('quotations.print') && $user->company_id === $quotation->company_id;
    }

    public function download(User $user, Quotation $quotation): bool
    {
        return $user->can('quotations.download') && $user->company_id === $quotation->company_id;
    }
}
