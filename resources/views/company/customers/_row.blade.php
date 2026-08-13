<tr>
    <td class="fw-semibold">{{ $customer->name }}</td>
    <td>{{ $customer->company_name ?? '—' }}</td>
    <td>{{ $customer->mobile ?? '—' }}</td>
    <td>{{ $customer->email ?? '—' }}</td>
    <td>{{ $customer->quotations_count }}</td>
    <td>{{ $customer->created_at->format('Y-m-d') }}</td>
    <td class="text-end">
        <div class="d-inline-flex gap-1">
            @can('view', $customer)
                <a href="{{ route('company.customers.show', $customer) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('common.actions.view') }}">
                    <i class="bi bi-eye"></i>
                </a>
            @endcan
            @can('update', $customer)
                <a href="{{ route('company.customers.edit', $customer) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('common.actions.edit') }}">
                    <i class="bi bi-pencil"></i>
                </a>
            @endcan
            @can('delete', $customer)
                <button type="button" class="btn btn-sm btn-outline-danger" data-delete-form="delete-customer-{{ $customer->id }}" data-item-name="{{ $customer->name }}">
                    <i class="bi bi-trash"></i>
                </button>
                <form id="delete-customer-{{ $customer->id }}" action="{{ route('company.customers.destroy', $customer) }}" method="POST" class="d-none">
                    @csrf @method('DELETE')
                </form>
            @endcan
        </div>
    </td>
</tr>
