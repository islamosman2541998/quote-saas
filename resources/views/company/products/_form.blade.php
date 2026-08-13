@php($isRtl = app()->getLocale() === 'ar')

<div class="mb-3">
    <label class="form-label d-block">{{ $isRtl ? 'صورة المنتج' : 'Product Image' }}</label>
    <div class="d-flex align-items-center gap-3">
        <div class="border rounded-3 d-flex align-items-center justify-content-center bg-body-secondary" style="width: 96px; height: 96px;">
            <img id="image-preview" src="{{ isset($product) && $product->image_path ? asset('storage/'.$product->image_path) : '' }}"
                 class="{{ isset($product) && $product->image_path ? '' : 'd-none' }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
            <i id="image-placeholder" class="bi bi-image text-muted-app fs-3 {{ isset($product) && $product->image_path ? 'd-none' : '' }}"></i>
        </div>
        <div>
            <input type="file" name="image" accept="image/png,image/jpeg,image/webp" class="form-control form-control-sm @error('image') is-invalid @enderror"
                   data-image-preview="image-preview" data-image-placeholder="image-placeholder">
            @error('image') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            @if (isset($product) && $product->image_path)
                <div class="form-check mt-2">
                    <input type="checkbox" name="remove_image" value="1" class="form-check-input" id="remove_image">
                    <label for="remove_image" class="form-check-label small">{{ $isRtl ? 'إزالة الصورة' : 'Remove image' }}</label>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="mb-3">
    <label for="name" class="form-label">{{ $isRtl ? 'اسم المنتج' : 'Product Name' }}</label>
    <input id="name" type="text" name="name" value="{{ old('name', $product->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="price" class="form-label">{{ $isRtl ? 'السعر' : 'Price' }}</label>
        <input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price ?? '') }}" class="form-control @error('price') is-invalid @enderror" required>
        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="country_of_origin" class="form-label">{{ $isRtl ? 'بلد المنشأ' : 'Country of Origin' }}</label>
        <input id="country_of_origin" type="text" name="country_of_origin" value="{{ old('country_of_origin', $product->country_of_origin ?? '') }}" class="form-control @error('country_of_origin') is-invalid @enderror">
        @error('country_of_origin') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="description" class="form-label">{{ $isRtl ? 'الوصف' : 'Description' }}</label>
    <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="form-check form-switch mb-3">
    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" role="switch"
           @checked(old('is_active', $product->is_active ?? true))>
    <label for="is_active" class="form-check-label">{{ $isRtl ? 'مفعل' : 'Active' }}</label>
</div>
