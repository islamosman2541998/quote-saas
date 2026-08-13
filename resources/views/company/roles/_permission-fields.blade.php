@php
    $groupLabels = app()->getLocale() === 'ar'
        ? [
            'dashboard' => 'لوحة التحكم', 'customers' => 'العملاء', 'products' => 'المنتجات',
            'quotations' => 'عروض الأسعار', 'templates' => 'القوالب', 'users' => 'المستخدمون',
            'roles' => 'الأدوار والصلاحيات', 'settings' => 'الإعدادات',
        ]
        : [
            'dashboard' => 'Dashboard', 'customers' => 'Customers', 'products' => 'Products',
            'quotations' => 'Quotations', 'templates' => 'Templates', 'users' => 'Users',
            'roles' => 'Roles & Permissions', 'settings' => 'Settings',
        ];
    $assignedPermissions = $assigned ?? [];
@endphp

<div class="row g-3">
    @foreach ($permissions as $group => $groupPermissions)
        <div class="col-md-6">
            <div class="border rounded-3 p-3 h-100">
                <h3 class="h6 fw-bold mb-2">{{ $groupLabels[$group] ?? $group }}</h3>
                @foreach ($groupPermissions as $permission)
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" name="permissions[]" value="{{ $permission->name }}"
                               id="perm-{{ $permission->name }}"
                               @checked(in_array($permission->name, old('permissions', $assignedPermissions)))>
                        <label for="perm-{{ $permission->name }}" class="form-check-label">{{ $permission->name }}</label>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
