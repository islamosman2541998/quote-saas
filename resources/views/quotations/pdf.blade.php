<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ $quotation->quotation_number }}</title>
    <style>
        {!! $inlineCss !!}

        body { background: #ffffff; margin: 0; }
        .document-a4 { box-shadow: none; margin: 0; }
    </style>
</head>
<body>
    @include($quotation->template->viewName(), ['data' => $data])
</body>
</html>
