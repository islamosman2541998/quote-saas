@extends('layouts.super-admin')

@section('title', __('common.nav.templates'))

@section('content')
    @php($isRtl = app()->getLocale() === 'ar')

    <x-page-header :title="__('common.nav.templates')" />

    <div class="row g-3">
        @foreach ($templates as $template)
            <div class="col-md-6 col-lg-4">
                <div class="app-card p-3 h-100 d-flex flex-column">
                    <div class="rounded-3 bg-body-secondary d-flex align-items-center justify-content-center mb-3" style="height: 140px; overflow: hidden;">
                        @if ($template->thumbnail_path)
                            <img src="{{ asset('storage/'.$template->thumbnail_path) }}" style="max-width:100%; max-height:100%; object-fit:cover;">
                        @else
                            <i class="bi bi-file-earmark-ruled text-muted-app" style="font-size: 2.5rem;"></i>
                        @endif
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h2 class="h6 fw-bold mb-0">{{ $template->name }}</h2>
                        <x-status-badge :status="$template->is_active ? 'active' : 'inactive'" />
                    </div>
                    <p class="text-muted-app small flex-grow-1">{{ $template->description }}</p>

                    <form method="POST" action="{{ route('super-admin.templates.update', $template) }}" enctype="multipart/form-data" class="mb-2">
                        @csrf
                        @method('PUT')
                        <input type="text" name="name" value="{{ $template->name }}" class="form-control form-control-sm mb-2">
                        <input type="file" name="thumbnail" accept="image/png,image/jpeg,image/webp" class="form-control form-control-sm mb-2">
                        <button type="submit" class="btn btn-outline-secondary btn-sm w-100">{{ __('common.actions.save') }}</button>
                    </form>

                    <div class="d-flex gap-2">
                        @if ($template->is_active)
                            <form action="{{ route('super-admin.templates.deactivate', $template) }}" method="POST" class="flex-grow-1">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-outline-warning btn-sm w-100">{{ __('common.actions.deactivate') }}</button>
                            </form>
                        @else
                            <form action="{{ route('super-admin.templates.activate', $template) }}" method="POST" class="flex-grow-1">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-outline-success btn-sm w-100">{{ __('common.actions.activate') }}</button>
                            </form>
                        @endif

                        <form action="{{ route('super-admin.templates.move-up', $template) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-up"></i></button>
                        </form>
                        <form action="{{ route('super-admin.templates.move-down', $template) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-down"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
