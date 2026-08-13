@php($isRtl = app()->getLocale() === 'ar')

<div class="mb-3">
    <label for="name" class="form-label">{{ $isRtl ? 'الاسم' : 'Name' }}</label>
    <input id="name" type="text" name="name" value="{{ old('name', $customer->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="company_name" class="form-label">{{ $isRtl ? 'اسم الشركة' : 'Company Name' }}</label>
    <input id="company_name" type="text" name="company_name" value="{{ old('company_name', $customer->company_name ?? '') }}" class="form-control @error('company_name') is-invalid @enderror">
    @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="mobile" class="form-label">{{ $isRtl ? 'الهاتف' : 'Mobile' }}</label>
        <input id="mobile" type="text" name="mobile" value="{{ old('mobile', $customer->mobile ?? '') }}" class="form-control @error('mobile') is-invalid @enderror">
        @error('mobile') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="email" class="form-label">{{ __('common.auth.email') }}</label>
        <input id="email" type="email" name="email" value="{{ old('email', $customer->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="address" class="form-label">{{ $isRtl ? 'العنوان' : 'Address' }}</label>
    <input id="address" type="text" name="address" value="{{ old('address', $customer->address ?? '') }}" class="form-control @error('address') is-invalid @enderror">
    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="notes" class="form-label">{{ $isRtl ? 'ملاحظات' : 'Notes' }}</label>
    <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $customer->notes ?? '') }}</textarea>
    @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
