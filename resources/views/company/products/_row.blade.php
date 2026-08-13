<tr>
    <td style="width: 56px;">
        <div class="rounded-3 bg-body-secondary d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
            @if ($product->image_path)
                <img src="{{ asset('storage/'.$product->image_path) }}" style="max-width:100%;max-height:100%;object-fit:contain;">
            @else
                <i class="bi bi-box-seam text-muted-app"></i>
            @endif
        </div>
    </td>
    <td class="fw-semibold">{{ $product->name }}</td>
    <td>{{ $product->country_of_origin ?? '—' }}</td>
    <td>{{ number_format($product->price, 2) }}</td>
    <td>
        <x-status-badge :status="$product->is_active ? 'active' : 'inactive'" />
    </td>
    <td class="text-end">
        <div class="d-inline-flex gap-1">
            @can('update', $product)
                <a href="{{ route('company.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary" title="{{ __('common.actions.edit') }}">
                    <i class="bi bi-pencil"></i>
                </a>
            @endcan
            @can('delete', $product)
                <button type="button" class="btn btn-sm btn-outline-danger" data-delete-form="delete-product-{{ $product->id }}" data-item-name="{{ $product->name }}">
                    <i class="bi bi-trash"></i>
                </button>
                <form id="delete-product-{{ $product->id }}" action="{{ route('company.products.destroy', $product) }}" method="POST" class="d-none">
                    @csrf @method('DELETE')
                </form>
            @endcan
        </div>
    </td>
</tr>
